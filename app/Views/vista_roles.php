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

    <h1>Roles</h1>
    <br>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary animate__animated animate__bounce animate__delay-1s" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Nuevo Rol
        </button>

        <a href="<?php echo base_url();?>" class="btn btn-primary">INICIO</a>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Nuevo Rol</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="agregarRol" method="post">
                            <label for="txt_id" class="form-label">ID Rol</label>
                            <input type="number" name="txt_id" id="txt_id" class="form-control">
                            <br>
                            <label for="txt_nombres" class="form-label">Nombre del Rol</label>
                            <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">
                            <br>
                            <label for="txt_descripcion" class="form-label">Descripcion del Rol</label>
                            <input type="text" name="txt_descripcion" id="txt_descripcion" class="form-control">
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
                <th>Nombre del Rol</th>
                <th>Descripcion del Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach ($datos as $rol) {
            ?>
            <tr>
                <td>
                    <?php
                        echo $rol['rol_id'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $rol['nombre'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $rol['descripcion'];
                    ?>
                </td>
                <td>
                    <a href="eliminarRol\<?php echo $rol['rol_id']; ?>" class="btn btn-danger"><i class="bi bi-trash-fill"></i></a>
                    <a href="<?php echo base_url('buscarRol/').$rol['rol_id'];?>" class="btn btn-info"><i class="bi bi-pencil-square"></i></a>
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