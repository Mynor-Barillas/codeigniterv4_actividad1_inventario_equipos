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
                <h1>Editar Equipo</h1>
                <form action="<?php echo base_url('actualizarEquipo')?>" method="post">
                    <label for="txt_id" class="form-label">ID equipo</label>
                    <input type="number" name="txt_id" id="txt_id" class="form-control" value="<?php echo $datos['equipo_id'];?>" readonly>
                    <br>
                    <label for="txt_serial" class="form-label">No. serie</label>
                    <input type="number" name="txt_serial" id="txt_serial" class="form-control" value="<?php echo $datos['no_serie'];?>">
                    <br>
                    <label for="txt_marca" class="form-label">ID Marca</label>
                    <input type="number" name="txt_marca" id="txt_marca" class="form-control" value="<?php echo $datos['marca_id'];?>">
                    <br> 
                    <label for="txt_descripcion" class="form-label">Descripcion</label>
                    <input type="text" name="txt_descripcion" id="txt_descripcion" class="form-control" value="<?php echo $datos['descripcion'];?>">
                    <br>
                    <label for="txt_fecha" class="form-label">Fecha de compra</label>
                    <input type="date" name="txt_fecha" id="txt_fecha" class="form-control" value="<?php echo $datos['fecha_compra'];?>">
                    <br> 
                    <label for="txt_precio" class="form-label">Precio del equipo</label>
                    <input type="number" name="txt_precio" id="txt_precio" step="0.01" class="form-control" value="<?php echo $datos['precio'];?>">
                    <br>
                    <label for="txt_tipo" class="form-label">ID del tipo de equipo</label>
                    <input type="number" name="txt_tipo" id="txt_tipo" class="form-control" value="<?php echo $datos['tipo_equipo'];?>">
                    <br>    
                    <label for="txt_empleado" class="form-label">ID del empleado encargado</label>
                    <input type="number" name="txt_empleado" id="txt_empleado" class="form-control" value="<?php echo $datos['empleado_id'];?>">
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