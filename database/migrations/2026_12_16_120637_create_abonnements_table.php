<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abonnements', function (Blueprint $table) {
            $table->integer('id_abonnement')->autoIncrement();
            $table->primary('id_abonnement');
            $table->integer('id_forfait')->index();
            $table->dateTime('debut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abonnements');
    }
};
