<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reductions', function (Blueprint $table) {
            $table->integer('id_reduction')->autoIncrement();
            $table->primary('id_reduction');
            $table->string('nom');
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->integer('pourcentage_reduction');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reductions');
    }
};
