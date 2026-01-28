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
         Schema::create('membres', function (Blueprint $table) {
    $table->id();
    $table->foreignId('id_tontine')->constrained('tontines')->onDelete('cascade');
    $table->foreignId('id_utilisateur')->constrained('users');
    $table->date('date_adhesion');
    $table->integer('position')->nullable(); // ordre de passage
    $table->enum('role', ['admin','tresorier','membre'])->default('membre'); // rôle dans la tontine

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};
