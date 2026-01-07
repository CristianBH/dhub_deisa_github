<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReservaDocumento extends Model{
    protected $table = 'reserva_documento';

    protected $primaryKey = 'id_reserva_documento';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';



    // public function proyecto(){
    //     return $this->hasOne('App\Proyecto', 'id', 'id_proyecto');
    // }
    // public function usuario(){
    //     return $this->hasOne('App\Usuario', 'id', 'id_usuario');
    // }

    // public function estado_unidad(){
    //     return $this->hasOne('App\EstadoUnidad', 'id_broker', 'estado_unidad');
    // }
}
