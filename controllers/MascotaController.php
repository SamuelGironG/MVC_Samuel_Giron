<?php

class MascotaController
{
    private $model;

    public function __construct(mascota $model)
    {
        $this->model = $model;;
    }
    public function index()
    {
        $mascotas = $this->model->listar();
        

        require __DIR__ . '/../views/mascota/index.php';
    }

    public function crear()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $tipo_mascota = trim($_POST['tipo_mascota']);
            $nombre_mascota = trim($_POST['nombre_mascota']??'');
            $edad_mascota = filter_input(INPUT_POST,'edad_mascota',FILTER_VALIDATE_INT);
            $id_usuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);

            if (       
                $edad_mascota === false || $edad_mascota === null || $edad_mascota <= 0 ||
                $nombre_mascota === '' || $id_usuario === false || $id_usuario === null || 
                $id_usuario <= 0 || $tipo_mascota === '' 
            ){
                $error = 'Todos los campos son obligatorios.';
                require __DIR__ . '/../views/mascota/crear.php';
                return;
            }
            try {
                $this->model->tipo_mascota = $tipo_mascota;
                $this->model->nombre_mascota = $nombre_mascota;
                $this->model->edad_mascota = (int) $edad_mascota;
                $this->model->id_usuario =(int) $id_usuario;
                
                if ($this->model->crear()){
                    header('Location: index.php?ok=1');
                    exit;
                }
                $error ='No se pudo crear la mascota.';
                require __DIR__ . '/../views/mascota/crear.php';
            } catch (PDOException $e){
                $error = 'Error al guardar. Verifique que los datos sean correctos.';
                require __DIR__ . '/../views/mascota/crear.php';
            }
            return;
        }
        require __DIR__ . '/../views/mascota/crear.php';
    }

    public function editar(){
        
        $id_mascota = filter_input(INPUT_GET,'id_mascota',FILTER_VALIDATE_INT);
   
        if ($id_mascota === false || $id_mascota === null) {
            $id_mascota = filter_input(INPUT_POST,'id_mascota',FILTER_VALIDATE_INT);
        }

        
        if ($id_mascota===false || $id_mascota === null) {
            header('Location: index.php?modulo=mascota&error=1');
            exit;
        }

        $id_mascota = (int) $id_mascota;

        $mascota = $this->model->buscarporid($id_mascota);

        if (!$mascota){
            header('Location: index.php?modulo=mascota&error=1');
            exit;
        }
 
        if ($_SERVER['REQUEST_METHOD']=== 'POST') {
            $id_mascota = filter_input(INPUT_POST,'id_mascota',FILTER_VALIDATE_INT);
            $tipo_mascota = trim($_POST['tipo_mascota']??'');
            $nombre_mascota = trim($_POST['nombre_mascota']??'');
            $edad_mascota = filter_input(INPUT_POST,'edad_mascota',FILTER_VALIDATE_INT);
            $id_usuario = filter_input(INPUT_POST,'id_usuario',FILTER_VALIDATE_INT);
            
            if(
                $edad_mascota === false || $edad_mascota === null || $edad_mascota <= 0 ||
                $id_usuario === false || $id_usuario === null || $id_mascota === null || $id_mascota === false ||
                $nombre_mascota === ''|| $tipo_mascota === ''
            ) {
                $error = 'Tipo, nombre y edad deben ser datos validos.';
                require __DIR__. '/../views/mascota/editar.php';
                return;
            }
            try {

                $this->model->tipo_mascota=$tipo_mascota;
                $this->model->nombre_mascota =$nombre_mascota;
                $this->model->edad_mascota=$edad_mascota;
                $this->model->id_usuario = $id_usuario;
                $this->model->id_mascota = $id_mascota;
        
                if ($this->model->editar()) {
                    header('Location: index.php?modulo=mascota&ok=1');
                    exit;
                }
                $error = 'No se pudo editar la mascota.';
                require __DIR__. '/../views/mascota/editar.php';
            }
            catch (PDOException) {
                $error = 'Error al editar.';
                require __DIR__. '/../views/mascota/editar.php';
            }
            return;
        }
        require __DIR__.'/../views/mascota/editar.php';
    }

    public function eliminar(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header('Location: index.php?modulo=mascota');
            exit;
        }
        $id_mascota = filter_input (INPUT_POST, 'id_mascota', FILTER_VALIDATE_INT);
        if ($id_mascota === false || $id_mascota === null) {
            header ('Location: index.php?modulo=mascota&error=1');
            exit;
        }
        try {

            $this->model->id_mascota = (int) $id_mascota;

            if ($this->model-> eliminar()) {
                header('Location: index.php?modulo=mascota&ok=1');
            } else {
                header('Location: index.php?modulo=mascota&error=1');
            }
            exit;
        } catch (PDOException $e) {
            header('Location: index.php?modulo=mascota&error=1');
            exit;
        }
    }
    public function mascota(){
        $mascota = $this->model->listar();
    }

}

?>
