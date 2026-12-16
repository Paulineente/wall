<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employes', function (Blueprint $table) {
            $table->integer('id_employe')->autoIncrement();
            $table->primary('id_employe');
            $table->integer('id_personne')->index();
            $table->integer('id_fonction')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};
