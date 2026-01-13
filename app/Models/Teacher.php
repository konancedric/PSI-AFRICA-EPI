<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    //
       protected $fillable = ['nom', 'prenoms', 'taux_horaire', 'user_id'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function affectations() {
        return $this->hasMany(AffectationCours::class, 'id_teacher');
    }

    public function presences() {
        return $this->hasMany(PresenceProf::class, 'id_teacher');
    }

    public function fichesPaie() {
        return $this->hasMany(FichePaie::class, 'id_teacher');
    }
}
