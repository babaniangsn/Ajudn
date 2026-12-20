<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Activité organisée ou portée par l’association.
 *
 * @property int $id
 * @property string $titre
 * @property Carbon $date_activite
 * @property string|null $heure
 * @property string|null $lieu
 * @property string|null $description
 * @property string $statut
 */
class Activite extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'date_activite',
        'heure',
        'lieu',
        'description',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_activite' => 'date',
        ];
    }
}
