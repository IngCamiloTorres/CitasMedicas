<?php
function conectar(){
$conexion=null;
$host='127.0.0.1';
$port=3307;
$db='proyecto_final';
$user = "root";
$pass= "";
try {
  $conexion= new PDO('mysql:host='.$host.';port='.$port.';dbname='.$db, $user,$pass);
  $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $conexion->exec("SET NAMES 'utf8'");

} catch (PDOException $e) {
  echo '<p> No se puede conectar a la base de datos </p>';
  exit;
}
return $conexion;


}

 ?>