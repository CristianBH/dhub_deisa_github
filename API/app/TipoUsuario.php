<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class TipoUsuario extends Model
{
    protected $table = 'tipo_usuario';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';
}
