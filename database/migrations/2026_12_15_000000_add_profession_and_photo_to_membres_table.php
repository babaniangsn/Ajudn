<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            if (! Schema::hasColumn('membres', 'profession')) {
                $table->string('profession')->nullable()->after('telephone');
            }

            if (! Schema::hasColumn('membres', 'photo')) {
                $table->string('photo')->nullable()->after('profession');
            }
        });
    }

    public function down(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            $colonnes = array_filter([
                Schema::hasColumn('membres', 'photo') ? 'photo' : null,
                Schema::hasColumn('membres', 'profession') ? 'profession' : null,
            ]);

            if ($colonnes) {
                $table->dropColumn($colonnes);
            }
        });
    }
};
