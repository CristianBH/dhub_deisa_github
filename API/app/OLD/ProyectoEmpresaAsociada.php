<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProyectoEmpresaAsociada extends Model
{
    protected $table = 'proyecto_empresa_asociada';
    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function proyecto(){
        return $this->hasOne('App\Proyecto','id','id_proyecto');
    }

    public function empresa_asociada(){
        return $this->hasOne('App\EmpresaAsociada','id','id_empresa_asociada');
    }
}
