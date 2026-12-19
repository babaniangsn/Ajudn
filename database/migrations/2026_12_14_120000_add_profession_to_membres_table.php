<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('membres', 'profession')) {
            Schema::table('membres', function (Blueprint $table) {
                $table->string('profession', 100)->nullable()->after('telephone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('membres', 'profession')) {
            Schema::table('membres', function (Blueprint $table) {
                $table->dropColumn('profession');
            });
        }
    }
};