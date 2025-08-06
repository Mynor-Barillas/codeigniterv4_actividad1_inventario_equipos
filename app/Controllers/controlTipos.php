<?php

namespace App\Controllers;

use App\Models\ModeloTipos;

class controlTipos extends BaseController
{

    public function vistaTipos()
    {
        //crear un objeto de tipo ModeloEmpleados

        $tipo = new ModeloTipos();

        //BUSCAR DATOS

        $datos['datos']=$tipo->findAll();//select * from emplseados

        return view('vista_tipos', $datos);
    }

    public function agregarTipos()
    {
        //crear un objeto de tipo ModeloEmpleados
        $tipo = new ModeloTipos();
        $datos=[
            'tipo_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre'),
        ];
        $tipo->insert($datos);
        return redirect()->route('tipos') ;
    }

    public function eliminarTipos($id){

        $tipo = new ModeloTipos();
        $tipo->delete($id);

        return redirect()->route('tipos') ;
    }

    public function buscarTipo($id){

        $tipo = new ModeloTipos();
        $datos['datos']=$tipo->where(['tipo_id'=>$id])->first();//select from tipoes where tipo_id=$id

        return view('form_tipos',$datos);
    }


    public function actualizarTipos()
    {
        //crear un objeto de tipo Modelo
        $tipo = new ModeloTipos();
        $datos=[
            'tipo_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre')
        ];
        $tipo->update($datos['tipo_id'],$datos);
        return redirect()->route('tipos') ;
    }

}
