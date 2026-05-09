<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logements', function (Blueprint $table) {
            $table->boolean('water_electricity_included')->default(false)->after('disponible');
             Schema::table('logements', function (Blueprint $table) {
            $table->boolean('wifi')->default(false)->after('water_electricity_included');
            $table->boolean('cuisine')->default(false)->after('wifi');
        });
        });
    }

    public function down(): void
    {
        Schema::table('logements', function (Blueprint $table) {
            $table->dropColumn('water_electricity_included');
             Schema::table('logements', function (Blueprint $table) {
            $table->dropColumn(['wifi', 'cuisine']);
        });
        });
    }
};