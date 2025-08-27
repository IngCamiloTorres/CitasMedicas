<?php
	
	$server = 'localhost';
	$user = 'root';
	$pass = '';
	$db = 'proyecto_final';
	$port = 3307;

	$mysqli = new mysqli($server, $user, $pass, $db, $port);
	
	if($mysqli->connect_error){
		
		die('Error en la conexion' . $mysqli->connect_error);
		
	}
?>