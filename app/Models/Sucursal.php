<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $table = 'sucursales';

    protected $primaryKey = 'ids';

    public $timestamps = false;

    protected $fillable = [
        'snombre',
        'sdireccion',
        'stelefono',
        'sestado'
    ];

    public function usuarios()
    {
        return $this->hasMany(
            Usuario::class,
            'usucursal_id',
            'ids'
        );
    }
}