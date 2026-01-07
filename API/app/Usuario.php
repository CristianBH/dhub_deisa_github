<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';

    protected $primaryKey = 'id';

    protected $hidden = ['password','token','token_reset'];

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';


    /**
     * manejar id_tipo_usuario asociado con usuario.
     */
    public function tipo_usuario()
    {
        return $this->hasOne('App\TipoUsuario', 'id', 'id_tipo_usuario');
    }

}
