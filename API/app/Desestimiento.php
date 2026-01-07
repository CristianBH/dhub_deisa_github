<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Desestimiento extends Model
{
    protected $table = 'desestimiento';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';


    /**
     * manejar proyecto asociado con usuario.
     */
    public function proyecto()
    {
        return $this->hasOne('App\Proyecto', 'id', 'id_proyecto');
    }
    /**
     * manejar esatdo_unidad asociado con usuario.
     */
    public function empresa()
    {
        return $this->hasOne('App\Empresa', 'id', 'id_empresa');
    }
}
