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
        Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('nom_utilisateur',50);
    $table->string('telephone',20);
    $table->string('email',100)->unique();
    $table->string('mot_de_passe');
    $table->enum('role',['membre','tresorier','admin']);
    $table->timestamps(); // date_creation
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
