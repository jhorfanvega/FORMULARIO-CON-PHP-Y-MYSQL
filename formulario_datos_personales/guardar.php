<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

require_once 'conexion.php';

function limpiar(string $valor): string {
    return trim($valor);
}

$primerNombre = limpiar($_POST['primer_nombre'] ?? '');
$segundoNombre = limpiar($_POST['segundo_nombre'] ?? '');
$primerApellido = limpiar($_POST['primer_apellido'] ?? '');
$segundoApellido = limpiar($_POST['segundo_apellido'] ?? '');
$email = limpiar($_POST['email'] ?? '');
$telefono = limpiar($_POST['telefono'] ?? '');
$direccion = limpiar($_POST['direccion'] ?? '');
$ciudad = limpiar($_POST['ciudad'] ?? '');

if ($primerNombre === '' || $primerApellido === '' || $email === '' ||
    $telefono === '' || $direccion === '' || $ciudad === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9+()\-\s]{7,20}$/', $telefono)) {
    header('Location: index.php?estado=error');
    exit;
}

$sql = 'INSERT INTO datos_personales
(primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, email, telefono, direccion, ciudad)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

$stmt = $conexion->prepare($sql);
if (!$stmt) {
    header('Location: index.php?estado=error');
    exit;
}

$stmt->bind_param('ssssssss', $primerNombre, $segundoNombre, $primerApellido,
    $segundoApellido, $email, $telefono, $direccion, $ciudad);

$guardado = $stmt->execute();
$stmt->close();
$conexion->close();

header('Location: index.php?estado=' . ($guardado ? 'ok' : 'error'));
exit;
?>
