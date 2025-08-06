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

    <h1>USUARIOS</h1>

    <br>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary animate__animated animate__bounce animate__delay-1s" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Nuevo Usuario
        </button>

        <a href="<?php echo base_url();?>" class="btn btn-primary">INICIO</a>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Nuevo Usuario</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="agregarUsuario" method="post">
                            <label for="txt_id" class="form-label">ID usuario</label>
                            <input type="number" name="txt_id" id="txt_id" class="form-control">
                            <br>
                            <label for="txt_nombre" class="form-label">Nombre de usuario</label>
                            <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">
                            <br>
                            <label for="txt_email" class="form-label">Correo Electronico</label>
                            <input type="email" name="txt_email" id="txt_email" class="form-control">
                            <br>
                            <label for="txt_password" class="form-label">Contraseña</label>
                            <input type="password" name="txt_password" id="txt_password" class="form-control">
                            <br>
                            <label for="txt_estado" class="form-label">Estado del usuario</label>
                            <input type="text" name="txt_estado" id="txt_estado" class="form-control">
                            <br>
                            <label for="txt_rol" class="form-label">ID Rol</label>
                            <input type="number" name="txt_rol" id="txt_rol" class="form-control">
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
                <th>ID usuario</th>
                <th>Nombre  de usuario</th>
                <th>Correo Electronico</th>
                <th>Contraseña</th>
                <th>Estado del usuario</th>
                <th>ID Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach ($datos as $usuario) {
            ?>
            <tr>
                <td>
                    <?php
                        echo $usuario['usuario_id'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $usuario['usuario'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $usuario['email'];
                    ?>
                </td>
                <td>
                    <?php
                        echo MD5($usuario['password']);
                    ?>
                </td>
                <td>
                    <?php
                       echo $usuario['estado'];
                    ?>
                </td>
                <td>
                    <?php
                        echo $usuario['rol_id'];
                    ?>
                </td>
                <td>
                    <a href="eliminarUsuario\<?php echo $usuario['usuario_id']; ?>" class="btn btn-danger"><i class="bi bi-trash-fill"></i></a>
                    <a href="<?php echo base_url('buscarUsuario/').$usuario['usuario_id'];?>" class="btn btn-info"><i class="bi bi-pencil-square"></i></a>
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