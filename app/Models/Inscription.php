<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    //
     protected $fillable = ['id_etudiant', 'id_classe', 'date_inscription', 'id_year', 'statut'];

    public function student() {
        return $this->belongsTo(Student::class, 'id_etudiant');
    }

    public function classe() {
        return $this->belongsTo(Classe::class, 'id_classe');
    }

    public function academicYear() {
        return $this->belongsTo(AcademicYear::class, 'id_year');
    }
}
