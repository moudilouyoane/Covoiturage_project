<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComptesTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_convoyeur_a_un_profil_un_vehicule_et_un_wallet_vide(): void
    {
        $user = User::factory()->convoyeur()->create()->fresh();

        $this->assertSame('convoyeur', $user->role);
        $this->assertSame('Thiès', $user->profilConvoyeur->lieu_depart);
        $this->assertTrue($user->vehicules->first()->climatisation);
        $this->assertSame('0.00', $user->wallet->solde_disponible);
    }

    public function test_un_nouveau_compte_est_actif_avec_une_note_de_100(): void
    {
        $user = User::factory()->voyageur()->create()->fresh();

        $this->assertSame('actif', $user->statut);
        $this->assertSame(100, $user->note);
    }

    public function test_un_telephone_ne_sert_qu_a_un_seul_compte(): void
    {
        User::factory()->create(['telephone' => '+221771234567']);

        $this->expectException(UniqueConstraintViolationException::class);
        User::factory()->create(['telephone' => '+221771234567']);
    }

    public function test_un_compte_n_a_qu_un_seul_wallet(): void
    {
        $user = User::factory()->voyageur()->create();

        $this->expectException(UniqueConstraintViolationException::class);
        $user->wallet()->create();
    }

    public function test_un_formulaire_ne_peut_pas_choisir_le_role(): void
    {
        $user = new User(['nom' => 'Diop', 'role' => 'admin']);

        $this->assertNull($user->role);
    }
}
