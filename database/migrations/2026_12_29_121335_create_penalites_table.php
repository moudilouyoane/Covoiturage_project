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
    Schema::create('penalites', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->foreignUuid('reservation_id')->nullable()->constrained('reservations');
        $table->foreignUuid('voyage_id')->nullable()->constrained('voyages');
        $table->unsignedTinyInteger('wallet_plateforme_id')->default(1);
        $table->foreign('wallet_plateforme_id')->references('id')->on('wallet_plateforme');
        $table->decimal('montant_penalite', 12, 2);
        $table->decimal('taux_applique', 5, 4)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penalites');
    }
};
