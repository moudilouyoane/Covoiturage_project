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
    Schema::create('reservations', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->foreignUuid('voyage_id')->constrained('voyages');
        $table->foreignUuid('voyageur_id')->constrained('users');
        $table->unsignedTinyInteger('nb_places')->default(1);
        $table->decimal('montant_total', 12, 2);
        $table->decimal('montant_bloque', 12, 2)->default(0);
        $table->enum('statut', ['envoyee', 'confirmee', 'rejetee', 'annulee'])->default('envoyee');
        $table->text('motif_annulation')->nullable();
        $table->timestamps();

        $table->index(['voyage_id', 'statut']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
