<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AreaCercana extends Model
{
    protected $table = 'area_cercana';
    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
