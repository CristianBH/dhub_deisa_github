<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UnidadStitchkin extends Model
{
    protected $table = 'unidad_stitchkin';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
