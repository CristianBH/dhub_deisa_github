<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmpresaAsociada extends Model
{
    protected $table = 'empresa_asociada';
    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
