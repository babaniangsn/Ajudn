<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('membres', 'photo')) {
            Schema::table('membres', function (Blueprint $table) {
                $table->string('photo')->nullable()->after('profession');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('membres', 'photo')) {
            Schema::table('membres', function (Blueprint $table) {
                $table->dropColumn('photo');
            });
        }
    }
};