<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReservaPromocion extends Model{
    protected $table = 'reserva_promocion';

    protected $primaryKey = 'id_reserva_promocion';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';



    public function promocion(){
        return $this->hasMany('App\Promocion', 'id_promocion', 'id_promocion');
    }
    // public function usuario(){
    //     return $this->hasOne('App\Usuario', 'id', 'id_usuario');
    // }

    // public function estado_unidad(){
    //     return $this->hasOne('App\EstadoUnidad', 'id_broker', 'estado_unidad');
    // }
}
