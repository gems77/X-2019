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
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id('id_etu');
            $table->string('Nom');
            $table->string('Prenom');
            $table->string('Ville');
            $table->string('Sexe');
            $table->String('codopt'); 
            $table->date('Datnais');
            $table->foreign('codopt')->references('CodeOpt')->on('options');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
