<?php

namespace App\Http\Controllers;

use App\Models\Agencia;
use App\Models\Particular;
use App\Models\Hotel;
use App\Models\Habitacion;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
     // 2.1
     public function verHotel()
     {
         $habitacion = Habitacion::find(1);
         return $habitacion->hotel;
     }


     // 2.2
     public function verAgencias()
     {
         $habitacion = Habitacion::find(1);
         return $habitacion->agencias;
     }


     // 2.3
     public function verParticulares()
     {
         $habitacion = Habitacion::find(1);
         return $habitacion->particulares;
     }
 

     // ver todas las habitaciones
     public function verHabitaciones()
     {
         return Habitacion::all();
     }
 
     
     // Consultaanidada
     public function consultaAnidada()
     {
         $categoria = Categoria::with([
             'hoteles',
             'hoteles.habitaciones'
         ])->get();
 
         return '<pre>' .json_encode($categoria, JSON_PRETTY_PRINT) .'</pre>';
     }
}
