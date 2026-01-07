<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EstadoUnidad extends Model
{
    protected $table = 'estado_unidad';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
