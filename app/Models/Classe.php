<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    //
     protected $fillable = ['name', 'id_filiere', 'id_niveau', 'id_year'];

    public function filiere() {
        return $this->belongsTo(Filiere::class, 'id_filiere');
    }

    public function level() {
        return $this->belongsTo(Level::class, 'id_niveau');
    }

    public function academicYear() {
        return $this->belongsTo(AcademicYear::class, 'id_year');
    }

    public function inscriptions() {
        return $this->hasMany(Inscription::class, 'id_classe');
    }

    public function affectations() {
        return $this->hasMany(AffectationCours::class, 'id_classe');
    }
}
