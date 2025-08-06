<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>


<body>

    <h1>EMPLEADOS</h1>

    <br>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary animate__animated animate__bounce animate__delay-1s" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Nuevo Empleado
        </button>

        <a href="<?php echo base_url();?>" class="btn btn-primary">INICIO</a>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Nuevo Empleado</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="agregarEmpleado" method="post">
                            <label for="txt_id" class="form-label">ID empleado</label>
                            <input type="number" name="txt_id" id="txt_id" class="form-control">
                            <br>
                            <label for="txt_nombre" class="form-label">Nombre</label>
                            <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">
                            <br>
                            <label for="txt_apellido" class="form-label">Apellido</label>
                            <input type="text" name="txt_apellido" id="txt_apellido" class="form-control">
                            <br>
                            <label for="txt_telefono" class="form-label">Telefono</label>
                            <input type="number" name="txt_telefono" id="txt_telefono" class="form-control">
                            <br>
                            <label for="txt_puesto_id" class="form-label">Puesto ID</label>
                            <input type="number" name="txt_puesto_id" id="txt_puesto_id" class="form-control">
                            <br>   
                            <label for="txt_fecha_nacimiento" class="form-label">Fecha de Nacimeinto</label>
                            <input type="date" name="txt_fecha_nacimiento" id="txt_fecha_nacimiento" class="form-control">
                            <br> 
                            <button type="submit" name="btn_insert" id="btn_insert" class="btn btn-primary">
                                Guardar
                            </button>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <br>
    <table class="table table-bordered border-dark">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Telefono</th>
                <th>Puesto</th>
                <th>Fecha de nacimiento</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach ($datos as $empleado) {
            ?>
            <tr>
                <td>
                    <?php
                        echo $empleado['empleado_id'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $empleado['nombre'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $empleado['apellido'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $empleado['telefono'];
                    ?>
                </td>
                <td>
                    <?php
                       echo $empleado['puesto_id'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $empleado['fecha_nacimiento'];
                    ?>
                </td>
                <td>
                    <a href="eliminarEmpleado\<?php echo $empleado['empleado_id']; ?>" class="btn btn-danger"><i class="bi bi-trash-fill"></i></a>
                    <a href="<?php echo base_url('buscarEmpleado/').$empleado['empleado_id'];?>" class="btn btn-info"><i class="bi bi-pencil-square"></i></a>
                </td>
            </tr>
            <?php
                }
            ?>
        </tbody>

    </table>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>


</html>