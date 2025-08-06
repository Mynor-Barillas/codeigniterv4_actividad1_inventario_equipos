<?php

namespace App\Controllers;

use App\Models\ModeloPuestos;

class Home extends BaseController
{
    public function index(): string
    {
        return view('inicio');
    }

    public function vista_inicio(): string
    {
        return view('inicio');
    }
}
