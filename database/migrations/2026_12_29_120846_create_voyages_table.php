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
    Schema::create('voyages', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->foreignUuid('convoyeur_id')->constrained('users');
        $table->foreignUuid('vehicule_id')->constrained('vehicules');
        $table->foreignUuid('destination_id')->constrained('destinations');
        $table->string('lieu_depart', 100);
        $table->dateTime('date_depart');
        $table->dateTime('date_arrivee_estimee')->nullable();
        $table->enum('type_route', ['peage', 'nationale']);
        $table->unsignedTinyInteger('places_disponibles');
        $table->decimal('prix_calcule', 12, 2);
        $table->enum('statut', ['planifie', 'en_cours', 'termine', 'annule'])->default('planifie');
        $table->timestamps();

        $table->index(['destination_id', 'statut', 'date_depart']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voyages');
    }
};
