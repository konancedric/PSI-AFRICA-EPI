<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
      protected $fillable = [
        'matricule', 'nom', 'prenoms', 'number',
        'lieu_naissance', 'adresse', 'email',
        'date_naissance', 'sexe', 'photo', 'user_id'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function inscriptions() {
        return $this->hasMany(Inscription::class, 'id_etudiant');
    }

    public function notes() {
        return $this->hasMany(Note::class, 'id_etudiant');
    }
}
