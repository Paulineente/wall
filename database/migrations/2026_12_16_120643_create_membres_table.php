<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membres', function (Blueprint $table) {
            $table->integer('id_membre')->autoIncrement();
            $table->primary('id_membre');
            $table->integer('id_personne')->index();
            $table->integer('id_abonnement')->index();
            $table->dateTime('date_inscription');
            $table->dateTime('debut_abonnement');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};
