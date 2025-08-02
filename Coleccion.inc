<?php
class Coleccion{
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function obtenerFiltros(){
        $autores = $temas = $siglos = [];

        $query = "SELECT DISTINCT autor FROM Obras";
        if ($result = $this->conn->query($query)) {
            while ($row = $result->fetch_assoc()) {
                $autores[] = $row['autor'];
            }
            $result->free();
        }

        $query = "SELECT DISTINCT tema FROM Obras";
        if ($result = $this->conn->query($query)) {
            while ($row = $result->fetch_assoc()) {
                $temas[] = $row['tema'];
            }
            $result->free();
        }

        $query = "SELECT DISTINCT siglo FROM Obras";
        if ($result = $this->conn->query($query)) {
            while ($row = $result->fetch_assoc()) {
                $siglos[] = $row['siglo'];
            }
            $result->free();
        }

        return ['autores' => $autores, 'temas' => $temas, 'siglos' => $siglos];
    }

    public function obtenerObras($filtro, $limit, $offset){
        $obras = [];
        $query = "SELECT * FROM Obras WHERE 1=1 $filtro LIMIT $limit OFFSET $offset";
        if ($result = $this->conn->query($query)) {
            while ($row = $result->fetch_assoc()) {
                $obras[] = $row;
            }
            $result->free();
        }
        return $obras;
    }

    public function contarObras($filtro){
        $query = "SELECT COUNT(*) as total FROM Obras WHERE 1=1 $filtro";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    public function generarFiltro($params){
        $filtro = "";
        if (isset($params['autor'])) {
            $filtro .= " AND autor = '" . $this->conn->real_escape_string($params['autor']) . "'";
        }
        if (isset($params['tema'])) {
            $filtro .= " AND tema = '" . $this->conn->real_escape_string($params['tema']) . "'";
        }
        if (isset($params['siglo'])) {
            $filtro .= " AND siglo = '" . $this->conn->real_escape_string($params['siglo']) . "'";
        }
        return $filtro;
    }
}
?>
