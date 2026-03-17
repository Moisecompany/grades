<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['subject_id', 'activity_type', 'grade', 'activity_date', 'note'];

    // Una actividad pertenece a una materia
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
