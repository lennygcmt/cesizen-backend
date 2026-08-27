<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageInformation extends Model
{
    protected $table = 'page_informations';

    protected $fillable = [
        'titre',
        'slug',
        'contenu',
        'id_menu',
        'publiee',
        'id_auteur',
    ];

    protected function casts(): array
    {
        return ['publiee' => 'boolean'];
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu');
    }

    public function auteur()
    {
        return $this->belongsTo(User::class, 'id_auteur');
    }
}
