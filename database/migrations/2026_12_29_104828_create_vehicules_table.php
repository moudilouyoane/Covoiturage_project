<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('convoyeur_id')->constrained('users')->cascadeOnDelete();
            $table->string('immatriculation', 25)->nullable()->unique();
            $table->string('marque', 60);
            $table->string('modele', 60)->nullable();
            $table->unsignedTinyInteger('nb_places_max');
            $table->boolean('climatisation')->default(false);
            $table->boolean('controle_technique_ok')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicules');
    }
};
