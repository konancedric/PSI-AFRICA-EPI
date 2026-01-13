<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CahierTexte extends Model
{
    //
     protected $fillable = ['id_seance', 'sujet_Traite', 'contenu'];

    public function seance() {
        return $this->belongsTo(SeanceCours::class, 'id_seance');
    }
}
