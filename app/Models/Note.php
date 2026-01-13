<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    //
     protected $fillable = [
        'id_affectation', 'id_etudiant', 'id_type_notes', 'valeur',
     'date_evaluation'
    ];

    public function affectation() {
        return $this->belongsTo(AffectationCours::class, 'id_affectation');
    }

    public function student() {
        return $this->belongsTo(Student::class, 'id_etudiant');
    }

    public function typeNote() {
        return $this->belongsTo(TypeNote::class, 'id_type_notes');
    }
}
