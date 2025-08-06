<?php

namespace App\Models;

use CodeIgniter\Model;

class ModeloUsuariosRoles extends Model
{
    protected $table = 'usuarios_roles';
    protected $primaryKey = 'usuario_id';
    protected $allowedFields = [
        'usuario_id', 'usuario', 'email', 'password', 'estado', 'rol_id','nombre_rol'
    ];
    //protected $returnType    = \App\Entities\User::class;
    //protected $useTimestamps = true;
}
?>