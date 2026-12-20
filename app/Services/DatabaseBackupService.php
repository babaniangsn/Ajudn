<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DatabaseBackupService
{
    public function create(): string
    {
        $filename = 'backup-'.now()->format('Y-m-d_His').'.sql';
        $saved = Storage::disk('backups')->put($filename, $this->generateDump());

        if (! $saved) {
            throw new RuntimeException('La sauvegarde ne peut pas être enregistrée.');
        }

        return $filename;
    }

    public function restore(string $filename): string
    {
        $this->assertSafeFilename($filename);
        $disk = Storage::disk('backups');

        if (! $disk->exists($filename)) {
            throw new RuntimeException('Le fichier de sauvegarde est introuvable.');
        }

        $dump = $disk->get($filename);
        $statements = $this->splitStatements($dump);
        $premiere = strtoupper(trim($statements[0] ?? ''));
        $derniere = strtoupper(trim($statements[count($statements) - 1] ?? ''));

        if ($premiere !== 'SET FOREIGN_KEY_CHECKS=0' || $derniere !== 'SET FOREIGN_KEY_CHECKS=1') {
            throw new RuntimeException('Ce fichier ne semble pas être une sauvegarde Ajudn valide.');
        }

        $sauvegardeAvantRestauration = $this->create();
        $pdo = DB::connection()->getPdo();

        try {
            foreach ($statements as $statement) {
                if (trim($statement) !== '') {
                    $pdo->exec($statement);
                }
            }
        } finally {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        }

        return $sauvegardeAvantRestauration;
    }

    private function assertSafeFilename(string $filename): void
    {
        if (basename($filename) !== $filename
            || preg_match('/^backup-\d{4}-\d{2}-\d{2}_\d{6}\.sql$/', $filename) !== 1) {
            throw new RuntimeException('Nom de fichier de sauvegarde invalide.');
        }
    }

    /**
     * Split the application's own SQL dump without breaking semicolons in quoted data.
     *
     * @return list<string>
     */
    private function splitStatements(string $sql): array
    {
        $statements = [];
        $statement = '';
        $quote = null;
        $length = strlen($sql);

        for ($index = 0; $index < $length; $index++) {
            $character = $sql[$index];

            if ($quote !== null) {
                $statement .= $character;

                if ($character === '\\' && $quote !== chr(96) && $index + 1 < $length) {
                    $statement .= $sql[++$index];
                    continue;
                }

                if ($character === $quote) {
                    if ($index + 1 < $length && $sql[$index + 1] === $quote) {
                        $statement .= $sql[++$index];
                    } else {
                        $quote = null;
                    }
                }

                continue;
            }

            if ($character === "'" || $character === '"' || $character === chr(96)) {
                $quote = $character;
                $statement .= $character;
                continue;
            }

            if ($character === ';') {
                $statements[] = trim($statement);
                $statement = '';
                continue;
            }

            $statement .= $character;
        }

        if ($quote !== null || trim($statement) !== '') {
            throw new RuntimeException('Le fichier de sauvegarde est incomplet ou mal formé.');
        }

        return array_values(array_filter($statements, fn (string $value) => $value !== ''));
    }

    private function generateDump(): string
    {
        $pdo = DB::connection()->getPdo();
        $tables = DB::select('SHOW TABLES');
        $sql = "SET FOREIGN_KEY_CHECKS=0;\n\n";
        $donnees = [];
        $backtick = chr(96);

        usort($tables, function ($premiereTable, $secondeTable): int {
            $ordre = ['users' => 10, 'membres' => 20, 'cotisations' => 30, 'sessions' => 40];
            $premiere = array_values((array) $premiereTable)[0];
            $seconde = array_values((array) $secondeTable)[0];

            return ($ordre[$premiere] ?? 100) <=> ($ordre[$seconde] ?? 100);
        });

        foreach ($tables as $tableRow) {
            $tableName = array_values((array) $tableRow)[0];
            $quotedTable = $backtick.str_replace($backtick, $backtick.$backtick, $tableName).$backtick;
            $definition = DB::selectOne("SHOW CREATE TABLE {$quotedTable}");
            $createSql = array_values((array) $definition)[1];

            $sql .= "DROP TABLE IF EXISTS {$quotedTable};\n";
            $sql .= $createSql.";\n\n";

            $rows = DB::select("SELECT * FROM {$quotedTable}");
            $donnees[$tableName] = [$quotedTable, $rows];
        }

        foreach ($donnees as [$quotedTable, $rows]) {
            foreach ($rows as $row) {
                $values = [];
                foreach ((array) $row as $value) {
                    $values[] = $value === null ? 'NULL' : $pdo->quote((string) $value);
                }

                $columns = array_map(
                    fn (string $column) => $backtick.str_replace($backtick, $backtick.$backtick, $column).$backtick,
                    array_keys((array) $row)
                );

                $sql .= 'INSERT INTO '.$quotedTable.' ('.implode(', ', $columns).') VALUES ('
                    .implode(', ', $values).');'."\n";
            }

            $sql .= "\n";
        }

        $adminEmail = config('admin.email', 'ajudn@gmail.com');
        $admin = User::where('email', $adminEmail)->first();
        $adminPassword = $admin?->getRawOriginal('password') ?? Hash::make(config('admin.password', 'Ajudn2026'));
        $adminName = $admin?->name ?? config('admin.name', 'Administrateur');
        $adminCreatedAt = $admin?->created_at?->format('Y-m-d H:i:s') ?? now()->format('Y-m-d H:i:s');
        $adminUpdatedAt = $admin?->updated_at?->format('Y-m-d H:i:s') ?? $adminCreatedAt;
        $adminValues = [
            $pdo->quote($adminName),
            $pdo->quote($adminEmail),
            $pdo->quote($adminPassword),
            $pdo->quote($adminCreatedAt),
            $pdo->quote($adminUpdatedAt),
        ];
        $usersTable = $backtick.'users'.$backtick;
        $userColumns = array_map(
            fn (string $column) => $backtick.$column.$backtick,
            ['name', 'email', 'password', 'created_at', 'updated_at']
        );
        $sql .= 'INSERT INTO '.$usersTable.' ('.implode(', ', $userColumns).') VALUES ('
            .implode(', ', $adminValues)
            .') ON DUPLICATE KEY UPDATE '.$backtick.'name'.$backtick.' = VALUES('.$backtick.'name'.$backtick.'), '
            .$backtick.'password'.$backtick.' = VALUES('.$backtick.'password'.$backtick.'), '
            .$backtick.'updated_at'.$backtick.' = VALUES('.$backtick.'updated_at'.$backtick.');'."\n\n";

        return $sql."SET FOREIGN_KEY_CHECKS=1;\n";
    }
}
