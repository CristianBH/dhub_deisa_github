<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UnidadManual extends Model
{
    protected $table = 'unidad_manual';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
