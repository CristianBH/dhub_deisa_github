<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model{
    protected $table = 'reserva';

    protected $primaryKey = 'id_reserva';

    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = 'fecha_modificacion';



    public function proyecto(){
        return $this->hasOne('App\Proyecto', 'id', 'id_proyecto');
    }
    public function usuario(){
        return $this->hasOne('App\Usuario', 'id', 'id_usuario');
    }
    public function detalleReserva(){
        return $this->hasMany('App\DetalleReserva', 'id_reserva', 'id_reserva');
    }
    public function reservaPromocion(){
        return $this->hasMany('App\ReservaPromocion', 'id_reserva', 'id_reserva');
    }

    // public function estado_unidad(){
    //     return $this->hasOne('App\EstadoUnidad', 'id_broker', 'estado_unidad');
    // }
}
