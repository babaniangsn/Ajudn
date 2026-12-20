<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->string('libelle', 150);
            $table->decimal('montant', 14, 2);
            $table->date('date_depense');
            $table->text('details')->nullable();
            $table->timestamps();

            $table->index('date_depense');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depenses');
    }
};
