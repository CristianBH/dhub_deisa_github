<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    protected $table = 'unidad';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';


    /**
     * manejar proyecto asociado con usuario.
     */
    public function proyecto()
    {
        return $this->hasOne('App\Proyecto', 'id', 'id_proyecto');
    }
    /**
     * manejar esatdo_unidad asociado con usuario.
     */
    public function estado_unidad()
    {
        return $this->hasOne('App\EstadoUnidad', 'id', 'estado_unidad');
    }
    public function broker()
    {
        return $this->hasOne('App\Usuario', 'id', 'id_usuario');
    }
    public function usuarios_asignados()
    {
        return $this->hasOne('App\UnidadAsignada', 'id_unidad', 'id');
    }
    public function detalle_reserva()
    {
        return $this->hasOne('App\DetalleReserva', 'id_unidad', 'id');
    }
}
