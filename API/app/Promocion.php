<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Promocion extends Model{
    protected $table = 'promocion';

    protected $primaryKey = 'id_promocion';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function proyecto(){
        return $this->hasOne('App\Proyecto', 'id', 'id_proyecto');
    }

}
