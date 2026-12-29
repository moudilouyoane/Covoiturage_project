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
    Schema::create('destinations', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('nom_ville', 100)->unique();
        $table->string('region', 100)->nullable();
        $table->decimal('distance_km_thies', 7, 2);
        $table->decimal('tarif_km_base', 10, 2)->default(50);
        $table->boolean('peage_disponible')->default(false);
        $table->enum('etat_route', ['excellent', 'bonne', 'mauvaise', 'impraticable']);
        $table->unsignedSmallInteger('duree_estimee_minutes');
        $table->string('point_arret_principal', 150)->nullable();
        $table->text('infos_pratiques')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
