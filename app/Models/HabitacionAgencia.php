<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HabitacionAgencia extends Model
{
    use HasFactory;

    public function habitacion(){
        return $this->belongsTo(Habitacion::class);
    }

    public function agencia(){
        return $this->belongsTo(Agencia::class);
    }
}
