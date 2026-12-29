<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['immatriculation', 'marque', 'modele', 'nb_places_max', 'climatisation'])]
class Vehicule extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'nb_places_max' => 'integer',
            'climatisation' => 'boolean',
            'controle_technique_ok' => 'boolean',
        ];
    }

    public function convoyeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'convoyeur_id');
    }
}