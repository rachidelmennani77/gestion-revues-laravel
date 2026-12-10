<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revue extends Model
{
    protected $fillable = [
        'titre',
        'issn',
        'editeur_id',
    ];

    public function editeur(): BelongsTo
    {
        return $this->belongsTo(Editeur::class);
    }
}