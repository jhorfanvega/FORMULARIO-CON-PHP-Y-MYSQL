<?php
$servidor = 'localhost';
$usuario = 'root';
$password = '';
$baseDatos = 'registro_personas';

$conexion = new mysqli($servidor, $usuario, $password, $baseDatos);
if ($conexion->connect_error) {
    die('No fue posible conectarse a la base de datos.');
}
$conexion->set_charset('utf8mb4');
?>
