<?php

namespace App\Controllers;

use App\Models\ModeloUsuarios;

class controlUsuarios extends BaseController
{

    public function vistaUsuarios()
    {
        //crear un objeto de usuario 

        $usuario = new ModeloUsuarios();
        $usuario->orderBy('usuario_id','ASC');

        //BUSCAR DATOS
        $datos['datos']=$usuario->findAll();//select * from empleados
        return view('vista_usuarios', $datos);
    }

    public function agregarUsuarios()
    {
        //crear un objeto de usuario 
        $usuario = new ModeloUsuarios();
        $datos=[
            'usuario_id'=>$this->request->getPost('txt_id'),
            'usuario'=>$this->request->getPost('txt_nombre'),
            'email'=>$this->request->getPost('txt_email'),
            'password'=>$this->request->getPost('txt_password'),
            'estado'=>$this->request->getPost('txt_estado'),
            'rol_id'=>$this->request->getPost('txt_rol')
        ];
        $usuario->insert($datos);
        return redirect()->route('usuarios') ;
    }

    public function eliminarUsuarios($id){

        $usuario = new ModeloUsuarios();
        $usuario->delete($id);

        return redirect()->route('usuarios') ;
    }

    public function buscarUsuario($id){

        $usuario = new ModeloUsuarios();
        $datos['datos']=$usuario->where(['usuario_id'=>$id])->first();//select from usuarioes where usuario_id=$id

        return view('form_usuarios',$datos);
    }


    public function actualizarUsuarios()
    {
        //crear un objeto de usuario Modelo
        $usuario = new ModeloUsuarios();
        $datos=[
            'usuario_id'=>$this->request->getPost('txt_id'),
            'usuario'=>$this->request->getPost('txt_nombre'),
            'email'=>$this->request->getPost('txt_email'),
            'password'=>$this->request->getPost('txt_password'),
            'estado'=>$this->request->getPost('txt_estado'),
            'rol_id'=>$this->request->getPost('txt_rol')
        ];
        $usuario->update($datos['usuario_id'],$datos);
        return redirect()->route('usuarios') ;
    }


}  
