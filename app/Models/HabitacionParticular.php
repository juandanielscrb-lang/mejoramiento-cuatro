<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HabitacionParticular extends Model
{
    use HasFactory;

    public function habitacion(){
        return $this->belongsTo(Habitacion::class);
    }

    public function particular(){
        return $this->belongsTo(Particular::class);
    }
}
