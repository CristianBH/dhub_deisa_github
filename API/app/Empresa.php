<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresa';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
