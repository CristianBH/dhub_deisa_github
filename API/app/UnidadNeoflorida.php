<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UnidadNeoflorida extends Model
{
    protected $table = 'unidad_neoflorida';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
