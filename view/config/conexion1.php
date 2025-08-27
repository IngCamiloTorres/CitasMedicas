<?php
	$contrasena = '';
	$usuario = 'root';
	$nombrebd= 'proyecto_final';
	$host = 'localhost';
	$port = 3307;

	try {
		$bd = new PDO(
			'mysql:host='.$host.';port='.$port.';dbname='.$nombrebd,
			$usuario,
			$contrasena,
			array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
		);
	} catch (Exception $e) {
		echo "Error de conexión ".$e->getMessage();
	}

?>