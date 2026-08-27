<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionRespiration extends Model
{
    protected $table = 'session_respirations';

    protected $fillable = [
        'id_utilisateur',
        'id_exercice',
        'nb_cycles',
        'duree_secondes',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }

    public function exercice()
    {
        return $this->belongsTo(ExerciceRespiration::class, 'id_exercice');
    }
}
