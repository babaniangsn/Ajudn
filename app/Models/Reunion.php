<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Réunion planifiée par l’association.
 *
 * @property int $id
 * @property Carbon $date_reunion
 * @property string $heure_reunion
 * @property string $motif
 * @property string $points_a_parler
 * @property string|null $lieu
 */
class Reunion extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_reunion',
        'heure_reunion',
        'motif',
        'points_a_parler',
        'lieu',
    ];

    protected function casts(): array
    {
        return [
            'date_reunion' => 'date',
        ];
    }
}
