<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('reservations', 'ticket_path')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->string('ticket_path')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reservations', 'ticket_path')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->dropColumn('ticket_path');
            });
        }
    }
};