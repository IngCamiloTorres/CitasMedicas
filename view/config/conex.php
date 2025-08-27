<?php
$hostname_conex = "localhost";
$database_conex = "proyecto_final";
$username_conex = "root";
$password_conex = "";
$port_conex = 3307;

// creación de la conexión a la base de datos con mysqli
$conex = new mysqli($hostname_conex, $username_conex, $password_conex, $database_conex, $port_conex);

if ($conex->connect_error) {
    die ("No se ha podido conectar al servidor de Base de datos: " . $conex->connect_error); 
}

?>