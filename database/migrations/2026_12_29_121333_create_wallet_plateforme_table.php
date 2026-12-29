<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_plateforme', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->decimal('solde_commissions', 14, 2)->default(0);
            $table->decimal('solde_sequestre_total', 14, 2)->default(0);
            $table->decimal('solde_penalites', 14, 2)->default(0);
            $table->decimal('taux_commission', 5, 4)->default(0.20);
            $table->char('devise', 3)->default('XOF');
            $table->timestamps();
        });

        // La plateforme n'a qu'une seule caisse : la ligne 1.
        DB::table('wallet_plateforme')->insert([
            'id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_plateforme');
    }
};