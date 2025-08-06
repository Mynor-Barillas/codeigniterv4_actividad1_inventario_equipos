<?php

namespace App\Controllers;

use App\Models\ModeloEmpleados;

class controlEmpleados extends BaseController
{

    public function vistaEmpleados()
    {
        //crear un objeto de tipo ModeloEmpleados

        $empleado = new ModeloEmpleados();

        //BUSCAR DATOS

        $datos['datos']=$empleado->findAll();//select * from empleados

        return view('vista_empleados', $datos);
    }

    public function agregarEmpleado()
    {
        //crear un objeto de tipo ModeloEmpleados
        $empleado = new ModeloEmpleados();
        $datos=[
            'empleado_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre'),
            'apellido'=>$this->request->getPost('txt_apellido'),
            'telefono'=>$this->request->getPost('txt_telefono'),
            'puesto_id'=>$this->request->getPost('txt_puesto_id'),
            'fecha_nacimiento'=>$this->request->getPost('txt_fecha_nacimiento')
        ];
        $empleado->insert($datos);
        return redirect()->route('empleados') ;
    }

    public function eliminarEmpleados($id){

        $empleado = new ModeloEmpleados();
        $empleado->delete($id);

        return redirect()->route('empleados') ;
    }

    public function buscarEmpleado($id){

        $empleado = new ModeloEmpleados();
        $datos['datos']=$empleado->where(['empleado_id'=>$id])->first();//select from empleados where empleado_id=$id

        return view('form_empleados',$datos);
    }

    public function actualizarEmpleados()
    {
        //crear un objeto de tipo ModeloEmpleados
        $empleado = new ModeloEmpleados();
        $datos=[
            'empleado_id'=>$this->request->getPost('txt_id'),
            'nombre'=>$this->request->getPost('txt_nombre'),
            'apellido'=>$this->request->getPost('txt_apellido'),
            'telefono'=>$this->request->getPost('txt_telefono'),
            'puesto_id'=>$this->request->getPost('txt_puesto_id'),
            'fecha_nacimiento'=>$this->request->getPost('txt_fecha_nacimiento')
        ];
        $empleado->update($datos['empleado_id'],$datos);
        return redirect()->route('empleados') ;

        
        
    }

}
