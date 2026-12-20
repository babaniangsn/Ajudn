<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Dépense payée par l'association.
 *
 * @property int $id
 * @property string $libelle
 * @property float $montant
 * @property Carbon $date_depense
 * @property string|null $details
 */
class Depense extends Model
{
    use HasFactory;

    protected $fillable = [
        'libelle',
        'montant',
        'date_depense',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'date_depense' => 'date',
            'montant' => 'decimal:2',
        ];
    }
}
