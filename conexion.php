<?php
    // Conexión a la base de datos
    $servername = "localhost";
    $username = "pwmiguelangel17";
    $password = "23miguelangel1724";
    $dbname = "dbmiguelangel17_pw2324";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
    die("Conexión a la BD fallida: " . $conn->connect_error);
    }
    // Configurar la conexión para usar UTF-8
    $conn->set_charset("utf8");
?>