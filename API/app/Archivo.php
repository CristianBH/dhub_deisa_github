<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Archivo extends Model
{
    protected $table = 'archivo';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function unidad(){
        return $this->hasOne('App\unidad','id','id');
    }
}
