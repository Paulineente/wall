<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fonctions', function (Blueprint $table) {
            $table->integer('id_fonction')->autoIncrement();
            $table->primary('id_fonction');
            $table->string('nom');
            $table->string('salaire');
            $table->boolean('cadre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fonctions');
    }
};
