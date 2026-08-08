<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';

    protected $primaryKey = 'idr';

    public $timestamps = false;

    protected $fillable = [
        'rnombre'
    ];
    public function permisos()
    {
    return $this->belongsToMany(
        Permiso::class,
        'rol_permiso',
        'rol_id',
        'permiso_id',
        'idr',
        'idper'
    );
}
}