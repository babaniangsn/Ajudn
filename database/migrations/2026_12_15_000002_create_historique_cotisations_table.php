<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_cotisations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cotisation_id')->nullable()->constrained('cotisations')->nullOnDelete();
            $table->foreignId('membre_id')->nullable()->constrained('membres')->nullOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 20);
            $table->string('motif', 500)->nullable();
            $table->json('donnees_avant')->nullable();
            $table->json('donnees_apres')->nullable();
            $table->timestamps();

            $table->index(['membre_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_cotisations');
    }
};
