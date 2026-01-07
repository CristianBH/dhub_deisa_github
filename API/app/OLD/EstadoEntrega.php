<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EstadoEntrega extends Model
{
    protected $table = 'estado_entrega';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
