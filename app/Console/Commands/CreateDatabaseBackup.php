<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;

class CreateDatabaseBackup extends Command
{
    protected $signature = 'backup:database';

    protected $description = 'Créer une sauvegarde SQL de la base de données AJUDN';

    public function handle(DatabaseBackupService $backups): int
    {
        $filename = $backups->create();
        $this->info("Sauvegarde créée : {$filename}");

        return self::SUCCESS;
    }
}
