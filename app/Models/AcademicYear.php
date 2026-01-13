<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    //

    protected $fillable = ['name', 'is_current', 'date_debut', 'date_fin'];

    public function semesters() {
        return $this->hasMany(Semester::class, 'id_year');
    }

    public function classes() {
        return $this->hasMany(Classe::class, 'id_year');
    }

    public function inscriptions() {
        return $this->hasMany(Inscription::class, 'id_year');
    }
}
