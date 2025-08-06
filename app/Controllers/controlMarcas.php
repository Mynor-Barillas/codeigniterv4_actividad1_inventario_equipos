<?php

namespace App\Controllers;

use App\Models\ModeloMarcas;

class controlMarcas extends BaseController
{

    public function vistaMarcas()
    {
        //crear un objeto de tipo ModeloEmpleados

        $marca = new ModeloMarcas();

        //BUSCAR DATOS

        $datos['datos']=$marca->findAll();//select * from emplseados

        return view('vista_marcas', $datos);
    }

    public function agregarMarcas()
    {
        //crear un objeto de tipo ModeloEmpleados
        $marca = new ModeloMarcas();
        $datos=[
            'marca_id'=>$this->request->getPost('txt_id'),
            'marca'=>$this->request->getPost('txt_nombre'),
        ];
        $marca->insert($datos);
        return redirect()->route('marcas') ;
    }

    public function eliminarMarcas($id){

        $marca = new ModeloMarcas();
        $marca->delete($id);

        return redirect()->route('marcas') ;
    }

    public function buscarMarca($id){

        $marca = new ModeloMarcas();
        $datos['datos']=$marca->where(['marca_id'=>$id])->first();//select from marcas where marca_id=$id

        return view('form_marcas',$datos);
    }


    public function actualizarMarcas()
    {
        //crear un objeto de tipo 
        $marca = new Modelomarcas();
        $datos=[
            'marca_id'=>$this->request->getPost('txt_id'),
            'marca'=>$this->request->getPost('txt_nombre')
        ];
        $marca->update($datos['marca_id'],$datos);
        return redirect()->route('marcas') ;
    }

}
