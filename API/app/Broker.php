<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Broker extends Model{
    protected $table = 'usuario';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function tipo_usuario(){
        return $this->hasOne('App\TipoUsuario', 'id', 'id_tipo_usuario');
    }

}
