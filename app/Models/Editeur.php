<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Editeur extends Model
{
    protected $fillable = [
        'nom',
        'description',
    ];

    public function revues(): HasMany
    {
        return $this->hasMany(Revue::class);
    }
}