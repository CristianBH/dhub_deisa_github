<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CondicionComercial extends Model{
    protected $table = 'condicion_comercial';

    protected $primaryKey = 'id_condicion_comercial';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function proyecto(){
        return $this->hasOne('App\Proyecto', 'id', 'id_proyecto');
    }

}
