<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    //
      protected $fillable = ['name','is_current', 'date_debut', 'date_fin', 'id_year'];

    public function academicYear() {
        return $this->belongsTo(AcademicYear::class, 'id_year');
    }

    public function affectations() {
        return $this->hasMany(AffectationCours::class, 'id_semestre');
    }
}
