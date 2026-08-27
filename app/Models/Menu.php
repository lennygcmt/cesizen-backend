<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = ['libelle', 'ordre', 'visible'];

    protected function casts(): array
    {
        return ['visible' => 'boolean'];
    }

    public function pages()
    {
        return $this->hasMany(PageInformation::class, 'id_menu');
    }
}
