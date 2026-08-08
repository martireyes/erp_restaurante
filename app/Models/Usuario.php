<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $primaryKey = 'idu';

    public $timestamps = false;

    protected $fillable = [
        'unombre',
        'ulogin',
        'upassword_hash',
        'uemail',
        'usucursal_id',
        'uactivo'
    ];

    public function sucursal()
    {
        return $this->belongsTo(
            Sucursal::class,
            'usucursal_id',
            'ids'
        );
    }
    public function roles()
    {
    return $this->belongsToMany(
        Rol::class,
        'usuarios_roles',
        'urusuario_id',
        'urrol_id',
        'idu',
        'idr'
    );
}
}