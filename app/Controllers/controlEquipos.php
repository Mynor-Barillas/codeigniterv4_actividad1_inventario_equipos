<?php

namespace App\Controllers;

use App\Models\ModeloEquipos;

class controlEquipos extends BaseController
{

    public function vistaEquipos()
    {
        //crear un objeto de tipo ModeloEmpleados

        $equipo = new ModeloEquipos();

        //BUSCAR DATOS
        $datos['datos']=$equipo->findAll();//select * from empleados

        return view('vista_equipos', $datos);
    }

    public function agregarEquipos()
    {
        //crear un objeto de tipo ModeloEmpleados
        $equipo = new ModeloEquipos();
        $datos=[
            'equipo_id'=>$this->request->getPost('txt_id'),
            'no_serie'=>$this->request->getPost('txt_serial'),
            'marca_id'=>$this->request->getPost('txt_marca'),
            'descripcion'=>$this->request->getPost('txt_descripcion'),
            'fecha_compra'=>$this->request->getPost('txt_fecha'),
            'precio'=>$this->request->getPost('txt_precio'),
            'tipo_equipo'=>$this->request->getPost('txt_tipo'),
            'empleado_id'=>$this->request->getPost('txt_empleado')
        ];
        $equipo->insert($datos);
        return redirect()->route('equipos') ;
    }

    public function eliminarEquipos($id){

        $equipo = new ModeloEquipos();
        $equipo->delete($id);

        return redirect()->route('equipos') ;
    }

    public function buscarEquipo($id){

        $equipo = new ModeloEquipos();
        $datos['datos']=$equipo->where(['equipo_id'=>$id])->first();//select from equipos where empleado_id=$id

        return view('form_equipos',$datos);
    }


    public function actualizarEquipos()
    {
        //crear un objeto de tipo Modeloquiposs
        $equipo = new ModeloEquipos();
        $datos=[
            'equipo_id'=>$this->request->getPost('txt_id'),
            'no_serie'=>$this->request->getPost('txt_serial'),
            'marca_id'=>$this->request->getPost('txt_marca'),
            'descripcion'=>$this->request->getPost('txt_descripcion'),
            'fecha_compra'=>$this->request->getPost('txt_fecha'),
            'precio'=>$this->request->getPost('txt_precio'),
            'tipo_equipo'=>$this->request->getPost('txt_tipo'),
            'empleado_id'=>$this->request->getPost('txt_empleado')
        ];
        $equipo->update($datos['equipo_id'],$datos);
        return redirect()->route('equipos') ;
    }



}
