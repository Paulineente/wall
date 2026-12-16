<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('seance_id');
            $table->unsignedInteger('nombre_places');
            $table->string('statut')->default('en_attente');
            $table->timestamps();

            $table->index('seance_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};