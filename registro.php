
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de usuario</title>
</head>
<body>

  <form id="formulario" action="controller/controlleruser.php" method="post">
    <input type="hidden" name="nombre" id="nombre">
    <input type="hidden" name="apellido" id="apellido">
    <input type="hidden" name="identificacion" id="identificacion">
    <input type="hidden" name="contrasena" id="contrasena">
  </form>

  <script>
    let nombre = prompt("Ingrese su nombre:");
    let apellido = prompt("Ingrese su apellido:");
    let identificacion = prompt("Ingrese su identificación:");
    let contrasena = prompt("Ingrese su contraseña:");
    document.getElementById("nombre").value = nombre;
    document.getElementById("apellido").value = apellido;
    document.getElementById("identificacion").value = identificacion;
    document.getElementById("contrasena").value = contrasena;
    document.getElementById("formulario").submit();
  </script>

</body>
</html>