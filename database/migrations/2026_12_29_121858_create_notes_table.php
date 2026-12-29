<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('compte_cible_id')->constrained('users');
            $table->foreignUuid('signalement_id')->nullable()->constrained('signalements');
            $table->tinyInteger('variation');
            $table->unsignedTinyInteger('valeur_apres');
            $table->string('source', 40)->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();

            $table->index(['compte_cible_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
