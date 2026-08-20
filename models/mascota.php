<?php

class mascota
{
    private $pdo;
    public $id_mascota;
    public $tipo_mascota;
    public $nombre_mascota;
    public $edad_mascota;
    public $id_usuario;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    public function listar()
    {
        $sql = "SELECT m.id_mascota, m.tipo_mascota, m.nombre_mascota, m.edad_mascota, m.id_usuario, u.id_usuario, u.nombre_usuario
        FROM mascota m
        JOIN usuario u ON m.id_usuario = u.id_usuario
        ORDER BY id_mascota";

        return $this->pdo->query($sql)->fetchAll();
    }
    public function crear()
    {
        $sql = 'INSERT INTO mascota ( tipo_mascota, nombre_mascota, edad_mascota, id_usuario)
        VALUES (:tipo_mascota, :nombre_mascota, :edad_mascota, :id_usuario)';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            
            ':tipo_mascota' => $this->tipo_mascota,
            ':nombre_mascota' => $this->nombre_mascota,
            ':edad_mascota' =>$this->edad_mascota,
            ':id_usuario' => $this->id_usuario
        ]);
    }
    public function buscarporid(int $id_mascota) {
        $sql = "SELECT id_mascota, tipo_mascota, nombre_mascota, edad_mascota, id_usuario
        FROM mascota 
        WHERE id_mascota= :id_mascota";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([':id_mascota'=>$id_mascota]);
        return $stmt->fetch();
    }
    public function editar() {
        $sql = "UPDATE mascota
        SET tipo_mascota = :tipo_mascota, 
        nombre_mascota = :nombre_mascota, 
        edad_mascota = :edad_mascota, 
        id_usuario = :id_usuario
        WHERE id_mascota = :id_mascota";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            
            ':tipo_mascota' => $this->tipo_mascota,
            ':nombre_mascota' => $this->nombre_mascota,
            ':edad_mascota' => $this->edad_mascota,
            ':id_usuario' =>$this->id_usuario,
            ':id_mascota' => $this->id_mascota
        ]);
    }
    public function eliminar(){
        $sql = "DELETE FROM mascota
        WHERE id_mascota = :id_mascota";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([':id_mascota' =>$this->id_mascota]);

        return $stmt->rowCount() >0;
    }
}
?>