<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresenceProf extends Model
{
    //
     protected $fillable = ['id_teacher', 'id_seance', 'is_present', 'is_valid'];

    public function teacher() {
        return $this->belongsTo(Teacher::class, 'id_teacher');
    }

    public function seance() {
        return $this->belongsTo(SeanceCours::class, 'id_seance');
    }
}
