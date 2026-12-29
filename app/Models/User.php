<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nom', 'prenom', 'date_naissance', 'sexe', 'telephone', 'adresse', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable;

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'note' => 'integer',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profilConvoyeur(): HasOne
    {
        return $this->hasOne(ProfilConvoyeur::class);
    }

    public function profilVoyageur(): HasOne
    {
        return $this->hasOne(ProfilVoyageur::class);
    }

    public function profilAdministrateur(): HasOne
    {
        return $this->hasOne(ProfilAdministrateur::class);
    }

    public function vehicules(): HasMany
    {
        return $this->hasMany(Vehicule::class, 'convoyeur_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }
}
