<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_membre', function (Blueprint $table) {
            $table->integer('id_historique')->autoIncrement();
            $table->primary('id_historique');
            $table->integer('id_membre')->index();
            $table->integer('id_seance')->index();
            $table->dateTime('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_membre');
    }
};
