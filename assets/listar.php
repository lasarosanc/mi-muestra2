<?php
require_once "../config/DataBase.php";
require_once "../controllers/AlumnoController.php";

$db = new Database();
$con = $db->conectar();
$controller = new AlumnoController($con);
$resultado = $controller->listar();

$datos = [];
while($fila = $resultado->fetch_assoc()){
  $datos[] = $fila;
}

echo json_encode($datos);