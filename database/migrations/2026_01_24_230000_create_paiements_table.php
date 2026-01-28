<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
    $table->id();
    $table->foreignId('id_tontine')->constrained('tontines');
    $table->foreignId('id_utilisateur')->constrained('users');
    $table->integer('montant');
    $table->integer('periode');
    $table->timestamp('date_versement')->nullable();
    $table->timestamps();
});

         
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
