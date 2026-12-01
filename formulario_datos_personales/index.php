<?php
$estado = $_GET['estado'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de datos personales</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <main class="contenedor">
    <section class="presentacion">
      <span class="etiqueta">Registro seguro</span>
      <h1>Datos personales</h1>
      <p>Complete la información solicitada. Los campos marcados con asterisco son obligatorios.</p>
      <div class="decoracion"></div>
    </section>

    <section class="panel-formulario">
      <div class="encabezado">
        <p class="paso">FORMULARIO</p>
        <h2>Información personal</h2>
      </div>

      <?php if ($estado === 'ok'): ?>
        <div class="alerta exito" role="alert">Registro guardado correctamente.</div>
      <?php elseif ($estado === 'error'): ?>
        <div class="alerta error" role="alert">No fue posible guardar el registro.</div>
      <?php endif; ?>

      <form action="guardar.php" method="POST" id="formulario" novalidate>
        <div class="grid">
          <div class="campo">
            <label for="primer_nombre">Primer nombre *</label>
            <input id="primer_nombre" name="primer_nombre" type="text" maxlength="50" autocomplete="given-name" required>
            <small></small>
          </div>
          <div class="campo">
            <label for="segundo_nombre">Segundo nombre</label>
            <input id="segundo_nombre" name="segundo_nombre" type="text" maxlength="50">
            <small></small>
          </div>
          <div class="campo">
            <label for="primer_apellido">Primer apellido *</label>
            <input id="primer_apellido" name="primer_apellido" type="text" maxlength="50" autocomplete="family-name" required>
            <small></small>
          </div>
          <div class="campo">
            <label for="segundo_apellido">Segundo apellido</label>
            <input id="segundo_apellido" name="segundo_apellido" type="text" maxlength="50">
            <small></small>
          </div>
        </div>

        <div class="campo">
          <label for="email">Correo electrónico *</label>
          <input id="email" name="email" type="email" maxlength="100" autocomplete="email" required>
          <small></small>
        </div>

        <div class="grid">
          <div class="campo">
            <label for="telefono">Teléfono *</label>
            <input id="telefono" name="telefono" type="tel" maxlength="20" inputmode="tel" autocomplete="tel" required>
            <small></small>
          </div>
          <div class="campo">
            <label for="ciudad">Ciudad *</label>
            <input id="ciudad" name="ciudad" type="text" maxlength="50" autocomplete="address-level2" required>
            <small></small>
          </div>
        </div>

        <div class="campo">
          <label for="direccion">Dirección *</label>
          <input id="direccion" name="direccion" type="text" maxlength="150" autocomplete="street-address" required>
          <small></small>
        </div>

        <label class="terminos">
          <input type="checkbox" id="acepta" required>
          <span>Acepto el tratamiento de los datos suministrados.</span>
        </label>
        <small id="error-acepta" class="error-checkbox"></small>

        <button type="submit" id="botonGuardar">
          <span>Guardar registro</span>
          <span class="flecha">→</span>
        </button>
      </form>
    </section>
  </main>
  <script src="validacion.js"></script>
</body>
</html>
