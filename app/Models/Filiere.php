<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    //
    protected $fillable = ['code', 'name'];

    public function classes() {
        return $this->hasMany(Classe::class, 'id_filiere');
    }
}
