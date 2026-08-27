<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciceRespiration extends Model
{
    protected $table = 'exercice_respirations';

    protected $fillable = [
        'nom',
        'duree_inspiration',
        'duree_apnee',
        'duree_expiration',
        'actif',
        'description',
    ];

    protected function casts(): array
    {
        return ['actif' => 'boolean'];
    }

    public function getDureeCycleAttribute(): int
    {
        return $this->duree_inspiration + $this->duree_apnee + $this->duree_expiration;
    }
}
