<?php

function connect(){
	$host = "localhost";
	$user = "root";
	$pass = "";
	$db = "proyecto_final";
	$port = 3307;
	$connection = new mysqli($host, $user, $pass, $db, $port);
	if ($connection->connect_error) {
		die("Connection failed: " . $connection->connect_error);
	}
	return $connection;
}

function get_categorias(){
	$con = connect();
	$sql = "SELECT appointment.codcit, appointment.dates, appointment.hour, customers.codpaci, 
						customers.dnipa, customers.nombrep, customers.apellidop, doctor.coddoc, doctor.dnidoc, doctor.nomdoc, 
						doctor.apedoc, specialty.codespe, specialty.nombrees, appointment.estado FROM appointment INNER JOIN customers ON 
						appointment.codpaci=customers.codpaci INNER JOIN doctor ON appointment.coddoc=doctor.coddoc INNER JOIN specialty ON 
						appointment.codespe=specialty.codespe";
	$query  =$con->query($sql);
	$data =  array();
	if($query){
		while($r = $query->fetch_object()){
			$data[] = $r;
		}
	}
	$con->close();
	return $data;
}

?>