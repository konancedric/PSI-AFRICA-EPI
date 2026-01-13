<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffectationCours extends Model
{
    //

    protected $fillable = [
        'id_matiere', 'id_classe', 'id_teacher', 'id_semestre',
        'coefficient', 'volume_horaire'
    ];

    public function matiere() {
        return $this->belongsTo(Matiere::class, 'id_matiere');
    }

    public function classe() {
        return $this->belongsTo(Classe::class, 'id_classe');
    }

    public function teacher() {
        return $this->belongsTo(Teacher::class, 'id_teacher');
    }

    public function semester() {
        return $this->belongsTo(Semester::class, 'id_semestre');
    }

    public function seances() {
        return $this->hasMany(SeanceCours::class, 'id_affectation');
    }

    public function notes() {
        return $this->hasMany(Note::class, 'id_affectation');
    }
}
