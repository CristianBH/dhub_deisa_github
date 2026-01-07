<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProyectoMeta extends Model
{
    protected $table = 'proyecto_meta';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function proyecto(){
        return $this->hasOne('App\Proyecto', 'id', 'id_proyecto');
    }
}
