<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signalements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('voyage_id')->constrained('voyages');
            $table->foreignUuid('auteur_id')->constrained('users');
            $table->foreignUuid('cible_id')->constrained('users');
            $table->string('type_incident', 60);
            $table->text('description')->nullable();
            $table->enum('statut', ['ouvert', 'traite', 'rejete'])->default('ouvert');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signalements');
    }
};
