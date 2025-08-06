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

    <h1>Equipos</h1>

    <br>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary animate__animated animate__bounce animate__delay-1s" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Nuevo Equipo
        </button>

        <a href="<?php echo base_url();?>" class="btn btn-primary">INICIO</a>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Nuevo Equipo</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="agregarEquipo" method="post">
                            <label for="txt_id" class="form-label">ID equipo</label>
                            <input type="number" name="txt_id" id="txt_id" class="form-control">
                            <br>
                            <label for="txt_serial" class="form-label">No. serie</label>
                            <input type="number" name="txt_serial" id="txt_serial" class="form-control">
                            <br>
                            <label for="txt_marca" class="form-label">ID Marca</label>
                            <input type="number" name="txt_marca" id="txt_marca" class="form-control">
                            <br> 
                            <label for="txt_descripcion" class="form-label">Descripcion</label>
                            <input type="text" name="txt_descripcion" id="txt_descripcion" class="form-control">
                            <br>
                            <label for="txt_fecha" class="form-label">Fecha de compra</label>
                            <input type="date" name="txt_fecha" id="txt_fecha" class="form-control">
                            <br> 
                            <label for="txt_precio" class="form-label">Precio del equipo</label>
                            <input type="number" name="txt_precio" id="txt_precio" step="0.01" class="form-control">
                            <br>
                            <label for="txt_tipo" class="form-label">ID del tipo de equipo</label>
                            <input type="number" name="txt_tipo" id="txt_tipo" class="form-control">
                            <br>    
                            <label for="txt_empleado" class="form-label">ID del empleado encargado</label>
                            <input type="number" name="txt_empleado" id="txt_empleado" class="form-control">
                            <br>  
                            <button type="submit" name="btn_insert" id="btn_insert" class="btn btn-primary">
                                Guardars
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
                <th>ID equipo</th>
                <th>No. serie</th>
                <th>ID Marca</th>
                <th>Descripcion</th>
                <th>Fecha de compra</th>
                <th>Precio del equipo</th>
                <th>ID del tipo de equipo</th>
                <th>ID del empleado encargado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach ($datos as $equipo) {
            ?>
            <tr>
                <td>
                    <?php
                        echo $equipo['equipo_id'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $equipo['no_serie'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $equipo['marca_id'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $equipo['descripcion'];
                    ?>
                </td>
                <td>
                    <?php
                       echo $equipo['fecha_compra'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $equipo['precio'];
                    ?>
                </td>
                <td>
                    <?php
                       echo $equipo['tipo_equipo'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $equipo['empleado_id'];
                    ?>
                </td>
                <td>
                    <a href="eliminarEquipo\<?php echo $equipo['equipo_id']; ?>" class="btn btn-danger"><i class="bi bi-trash-fill"></i></a>
                    <a href="<?php echo base_url('buscarEquipo/').$equipo['equipo_id'];?>" class="btn btn-info"><i class="bi bi-pencil-square"></i></a>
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