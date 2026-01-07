<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DetalleReserva extends Model{
    protected $table = 'detalle_reserva';

    protected $primaryKey = 'id_detalle_reserva';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';



    public function unidad(){
        return $this->hasOne('App\Unidad', 'id', 'id_unidad');
    }
    public function reserva(){
        return $this->hasOne('App\Reserva', 'id_reserva', 'id_reserva');
    }

}
