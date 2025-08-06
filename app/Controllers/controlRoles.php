<?php

namespace App\Controllers;

use App\Models\ModeloRoles;

class controlRoles extends BaseController
{

    public function vistaRoles()
    {
        //crear un objeto de tipo ModeloEmpleados

        $rol = new ModeloRoles();

        //BUSCAR DATOS

        $datos['datos']=$rol->findAll();//select * from emplseados

        return view('vista_roles', $datos);
    }

    public function agregarRoles()
    {
        //crear un objeto de tipo ModeloEmpleados
        $rol = new ModeloRoles();
        $datos=[
            'rol_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre'),
            'descripcion'=>$this->request->getPost('txt_descripcion'),
        ];
        $rol->insert($datos);
        return redirect()->route('roles') ;
    }

    public function eliminarRoles($id){

        $rol = new ModeloRoles();
        $rol->delete($id);

        return redirect()->route('roles') ;
    }

    public function buscarRol($id){

        $rol = new ModeloRoles();
        $datos['datos']=$rol->where(['rol_id'=>$id])->first();//select from roles where rol_id=$id

        return view('form_roles',$datos);
    }


    public function actualizarRoles()
    {
        //crear un objeto de tipo Modelo
        $rol = new ModeloRoles();
        $datos=[
            'rol_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre'),
            'descripcion'=>$this->request->getPost('txt_descripcion')
        ];
        $rol->update($datos['rol_id'],$datos);
        return redirect()->route('roles') ;
    }


}
