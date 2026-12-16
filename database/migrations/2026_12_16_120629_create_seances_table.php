<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seances', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->primary('id');
            $table->integer('id_film')->index();
            $table->integer('id_salle')->index();
            $table->integer('id_personne_ouvreur')->index();
            $table->integer('id_personne_technicien')->index();
            $table->integer('id_personne_menage')->index();
            $table->dateTime('debut_seance');
            $table->dateTime('fin_seance');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};
