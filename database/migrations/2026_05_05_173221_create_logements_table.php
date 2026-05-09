<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('ville_id')->nullable()->constrained()->onDelete('set null');
            $table->string('titre');
            $table->text('description');
            $table->string('adresse');
            $table->decimal('prix', 8, 2);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('distance_universite', 8, 2)->nullable();
            $table->string('genre_autorise')->default('mixte');
            $table->boolean('chambre_privee')->default(false);
            $table->integer('capacite_personnes')->default(1);
            $table->boolean('disponible')->default(true);
            $table->string('user_phone')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logements');
    }
};