<?php

class UsuarioController
{
    private $model;

    public function __construct(Usuario $model)
    {
        $this->model = $model;;
    }
    public function index()
    {
        $usuarios = $this->model->listar();
        

        require __DIR__ . '/../views/usuario/index.php';
    }

    public function crear()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id_usuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);
            $nombre_usuario = trim($_POST['nombre_usuario']??'');
            $correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
            $contra = $_POST['contrasena']??'';

            if (
                $id_usuario === false || $id_usuario === null || $id_usuario <= 0 ||
                $correo === false || $correo === null ||
                $nombre_usuario === '' || $contra === '' || strlen($contra) < 8
            ){
                $error = 'Todos los campos son obligatorios. Documento y edad deben ser numeros positivos, el correo debe ser valido y la contraseña debe tener al menos 6 caracteres.';
                require __DIR__ . '/../views/usuario/crear.php';
                return;
            }
            try {
                $this->model->id_usuario = (int) $id_usuario;
                $this->model->nombre_usuario = $nombre_usuario;
                $this->model->correo =$correo;
                $this->model->contrasena = password_hash($contra, PASSWORD_DEFAULT);

                if ($this->model->crear()){
                    header('Location: index.php?modulo=usuario&ok=1');
                    exit;
                }
                $error ='No se pudo crear el usuario.';
                require __DIR__ . '/../views/usuario/crear.php';
            } catch (PDOException $e){
                $error = 'Error al guardar. Verifique que el documento y el correo no esten repetidos.';
                require __DIR__ . '/../views/usuario/crear.php';
            }
            return;
        }
        require __DIR__ . '/../views/usuario/crear.php';
    }

    public function editar(){
        $id_usuario = filter_input(INPUT_GET,'id_usuario',FILTER_VALIDATE_INT);

        if ($id_usuario === false || $id_usuario === null) {
            $id_usuario = filter_input(INPUT_POST,'id_usuario',FILTER_VALIDATE_INT);
        }

        if ($id_usuario===false || $id_usuario === null) {
            header('Location: index.php?modulo=usuario&error=1');
            exit;
        }

        $id_usuario = (int) $id_usuario;

        $usuario = $this->model->buscarporid($id_usuario);

        if (!$usuario){
            header('Location: index.php?modulo=usuario&error=1');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD']=== 'POST') {

            $nombre_usuario = trim($_POST['nombre_usuario']??'');
            $correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
            $contraNueva = $_POST['contrasena']??'';

            if(
                $correo === false || $correo === null ||
                $nombre_usuario === ''||
                ($contraNueva !== '' && strlen($contraNueva) <8)
            ) {
                $error = 'Los datos deben ser validos. La contraseña, si se actualiza debe tener al menos 8 caracteres.';

                require __DIR__. '/../views/usuario/editar.php';
                return;
            }
            try {
                $this->model->id_usuario = $id_usuario;
                $this->model->nombre_usuario =$nombre_usuario;
                $this->model->correo=$correo;

                if ($claveNueva==='') {
                    $this->model->contrasena = $usuario['contrasena'];
                } else {
                    $this->model->contrasena = password_hash($contraNueva,PASSWORD_DEFAULT);
                }
                if ($this->model->editar()) {
                    header('Location: index.php?modulo=usuario&ok=1');
                    exit;
                }
                $error = 'No se pudo actualizar el usuario.';
                require __DIR__. '/../views/usuario/editar.php';
            }
            catch (PDOException) {
                $error = 'Error al actualizar- Verifique que el correo no este repetido.';
                require __DIR__. '/../views/usuario/editar.php';
            }
            return;
        }
        require __DIR__.'/../views/usuario/editar.php';
    }

    public function eliminar(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header('Location: index.php');
            exit;
        }
        $id_usuario = filter_input (INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);
        if ($id_usuario === false || $id_usuario === null) {
            header ('Location: index.php?modulo=usuario&error=1');
            exit;
        }
        try {
            $this->model->id_usuario = (int) $id_usuario;
            if ($this->model-> eliminar()) {
                header('Location: index.php?modulo=usuario&ok=1');
            } else {
                header('Location: index.php?modulo=usuario&error=1');
            }
            exit;
        } catch (PDOException $e) {
            header('Location: index.php?modulo=usuario&error=1');
            exit;
        }
    }

}

?>
