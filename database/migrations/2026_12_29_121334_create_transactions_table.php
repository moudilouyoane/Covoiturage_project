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
    Schema::create('transactions', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('reference', 64)->unique();
        $table->foreignUuid('wallet_id')->nullable()->constrained('wallets');
        $table->unsignedTinyInteger('wallet_plateforme_id')->nullable();
        $table->foreign('wallet_plateforme_id')->references('id')->on('wallet_plateforme');
        $table->foreignUuid('reservation_id')->nullable()->constrained('reservations');
        $table->enum('type', [
            'credit_initial', 'recharge', 'sequestre', 'remboursement',
            'versement', 'commission', 'penalite',
        ]);
        $table->decimal('montant', 14, 2);
        $table->string('operateur_paiement', 50)->nullable();
        $table->enum('statut', ['en_attente', 'reussie', 'echouee'])->default('reussie');
        $table->timestamps();

        $table->index(['wallet_id', 'created_at']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
