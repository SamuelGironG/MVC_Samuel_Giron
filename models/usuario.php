<?php

class Usuario
{
    private $pdo;
    public $id_usuario;
    public $nombre_usuario;
    public $correo;
    public $contrasena;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    public function listar()
    {
        $sql = "SELECT id_usuario, nombre_usuario, correo
        FROM usuario
        ORDER BY id_usuario";

        return $this->pdo->query($sql)->fetchAll();
    }
    public function crear()
    {
        $sql = 'INSERT INTO usuario (id_usuario, nombre_usuario, correo, contrasena)
        VALUES (:id_usuario, :nombre_usuario, :correo, :contrasena)';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_usuario' => $this->id_usuario,
            ':nombre_usuario' => $this->nombre_usuario,
            ':correo' => $this->correo,
            ':contrasena' =>$this->contrasena
        ]);
    }
    public function buscarporid(int $id_usuario) {
        $sql = "SELECT id_usuario, nombre_usuario, correo, contrasena
        FROM usuario 
        WHERE id_usuario= :id_usuario";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([':id_usuario'=>$id_usuario]);
        return $stmt->fetch();
    }
    public function editar() {
        $sql = "UPDATE usuario
        SET nombre_usuario = :nombre_usuario, 
        correo=:correo, 
        contrasena=:contrasena
        WHERE id_usuario =:id_usuario";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_usuario' => $this->id_usuario,
            ':nombre_usuario' => $this->nombre_usuario,
            ':correo' => $this->correo,
            ':contrasena' =>$this->contrasena
        ]);
    }
    //Esta funcion elimina usuarios segun su documento, cuando se oprime el boton elimar se captura el documento.
    public function eliminar(){
        $sql = "DELETE FROM usuario
        WHERE id_usuario = :id_usuario";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([':id_usuario' =>$this->id_usuario]);

        return $stmt->rowCount() >0;
    }
}
?>