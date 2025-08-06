<?php

namespace App\Controllers;

use App\Models\ModeloPuestos;

class controlPuestos extends BaseController
{

    public function vistaPuestos()
    {
        //crear un objeto de tipo ModeloEmpleados

        $puesto = new ModeloPuestos();

        //BUSCAR DATOS

        $datos['datos']=$puesto->findAll();//select * from emplseados

        return view('vista_puestos', $datos);
    }

    public function agregarPuestos()
    {
        //crear un objeto de tipo ModeloEmpleados
        $puesto = new ModeloPuestos();
        $datos=[
            'puesto_id'=>$this->request->getPost('txt_id'),
            'puesto'=>$this->request->getPost('txt_nombre'),
        ];
        $puesto->insert($datos);
        return redirect()->route('puestos') ;
    }

    public function eliminarPuestos($id){

        $puesto = new ModeloPuestos();
        $puesto->delete($id);

        return redirect()->route('puestos') ;
    }

    public function buscarPuesto($id){

        $puesto = new ModeloPuestos();
        $datos['datos']=$puesto->where(['puesto_id'=>$id])->first();//select from puestos where puesto_id=$id

        return view('form_puestos',$datos);
    }


    public function actualizarPuestos()
    {
        //crear un objeto de tipo Modelo
        $puesto = new ModeloPuestos();
        $datos=[
            'puesto_id'=>$this->request->getPost('txt_id'),
            'puesto'=>$this->request->getPost('txt_nombre')
        ];
        $puesto->update($datos['puesto_id'],$datos);
        return redirect()->route('puestos') ;
    }


}
