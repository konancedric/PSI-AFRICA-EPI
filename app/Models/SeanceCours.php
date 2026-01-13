<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeanceCours extends Model
{
    //
      protected $fillable = [
        'id_affectation', 'date_seance', 'Heure_Debut_Prevue',
        'Heure_Fin_Prevue', 'Salle_Prevue', 'Statut'
    ];

    public function affectation() {
        return $this->belongsTo(AffectationCours::class, 'id_affectation');
    }

    public function presences() {
        return $this->hasMany(PresenceProf::class, 'id_seance');
    }

    public function cahierTexte() {
        return $this->hasOne(CahierTexte::class, 'id_seance');
    }
}
