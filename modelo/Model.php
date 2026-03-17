<?php
require_once 'DB.php';

class Model {
    public $message;
    private $pdo;

    public function __construct() {
        $this->message = "¡Hola desde el Modelo!";
        
        // Conexión a la base de datos usando la clase DB
        $this->pdo = DB::getConnection();
    }

    public function getNoticiaById($id) {
        $query = "SELECT * FROM noticias WHERE id = :id";
        $params = ['id' => $id];
        $result = DB::select($query, $params);
        return $result ? $result[0] : null; // Devuelve la primera fila o null
    }

    public function getNoticiaByidiomaFecha($idioma,$fecha) {
        $query = "SELECT * FROM noticias WHERE idioma = :idiom and fecha =:fech";
        $params = ['idiom' => $idioma,'fech'=>$fecha];
        $result = DB::select($query, $params);
        return $result ? $result[0] : null; // Devuelve la primera fila o null
    }
}
?>
