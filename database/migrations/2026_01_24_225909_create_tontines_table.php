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
        Schema::create('tontines', function (Blueprint $table) {
    $table->id();
    $table->string('nom',100);
    $table->text('description')->nullable();
    $table->integer('montant_cotisation');
    $table->enum('frequence',['journalier','hebdomadaire','mensuel']);
    $table->enum('mode_rotation',['ordre','aleatoire','priorite']);
    $table->foreignId('id_tresorier')->constrained('users');
    $table->integer('nombre_max_membres');
    $table->date('date_demarrage');
    $table->enum('status', ['ouverte', 'en_cours', 'fermee']);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tontines');
    }
};
