<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UnidadAsignada extends Model
{
    protected $table = 'unidad_asignada';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function usuario()
    {
        return $this->hasOne('App\Usuario', 'id', 'id_usuario');
    }

    public function unidad()
    {
        return $this->hasOne('App\Unidad', 'id', 'id_unidad');
    }

}
