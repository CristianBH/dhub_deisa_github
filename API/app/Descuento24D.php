<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Descuento24D extends Model
{
    protected $table = '24D_sincro';

    protected $primaryKey = 'id_24D_sincro';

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
}
