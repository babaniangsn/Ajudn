<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueImpressionCarte extends Model
{
    protected $table = 'historique_impressions_cartes';

    protected $fillable = [
        'admin_id',
        'nombre_cartes',
        'membres',
    ];

    protected function casts(): array
    {
        return [
            'membres' => 'array',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
