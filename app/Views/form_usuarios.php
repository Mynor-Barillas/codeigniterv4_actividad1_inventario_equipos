<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"> 
</head>
<body>
    
    
    <div class="container">
        <div class="row">
            <div class="col-4 offset-4">
                <h1>Editar Usuario</h1>
               <form action="<?php echo base_url('actualizarUsuario')?>" method="post">
                    <label for="txt_id" class="form-label">ID usuario</label>
                    <input type="number" name="txt_id" id="txt_id" class="form-control" value="<?php echo $datos['usuario_id'];?>" readonly>
                    <br>
                    <label for="txt_nombre" class="form-label">Nombre de usuario</label>
                    <input type="text" name="txt_nombre" id="txt_nombre" class="form-control" value="<?php echo $datos['usuario'];?>">
                    <br>
                    <label for="txt_email" class="form-label">Correo Electronico</label>
                    <input type="email" name="txt_email" id="txt_email" class="form-control" value="<?php echo $datos['email'];?>">
                    <br>
                    <label for="txt_password" class="form-label">Contraseña</label>
                    <input type="password" name="txt_password" id="txt_password" class="form-control" value="<?php echo $datos['password'];?>">
                    <br>
                    <label for="txt_estado" class="form-label">Estado del usuario</label>
                    <input type="text" name="txt_estado" id="txt_estado" class="form-control" value="<?php echo $datos['estado'];?>">
                    <br>
                    <label for="txt_rol" class="form-label">ID Rol</label>
                    <input type="number" name="txt_rol" id="txt_rol" class="form-control" value="<?php echo $datos['rol_id'];?>">
                    <br>    
                    <button type="submit" name="btn_insert" id="btn_insert" class="btn btn-primary">
                        Guardar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>