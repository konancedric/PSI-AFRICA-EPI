<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    //
    protected $fillable = ['name','code'];

    public function classes() {
        return $this->hasMany(Classe::class, 'id_niveau');
    }
}
