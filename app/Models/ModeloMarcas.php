<?php

namespace App\Models;

use CodeIgniter\Model;

class ModeloMarcas extends Model
{
    protected $table = 'marcas';
    protected $primaryKey = 'marca_id';
    protected $allowedFields = [
        'marca_id', 'marca'
    ];
    //protected $returnType    = \App\Entities\User::class;
    //protected $useTimestamps = true;
}

?>