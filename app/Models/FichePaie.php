<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FichePaie extends Model
{
    //
    protected $fillable = ['id_teacher', 'mois', 'date_paiement', 'montant_paye'];

    public function teacher() {
        return $this->belongsTo(Teacher::class, 'id_teacher');
    }
}
