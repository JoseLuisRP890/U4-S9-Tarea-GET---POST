<?php
$seccion = isset($_GET['seccion']) ? $_GET['seccion'] : '';
$mensajeSeccion = '';
if ($seccion !== '') {
    $mensajeSeccion = "Has seleccionado la sección: " . htmlspecialchars($seccion);
}

$mensajePost = '';
$nombre = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $correo = isset($_POST['correo']) ? $_POST['correo'] : '';

    if ($nombre !== '' || $correo !== '') {
        $mensajePost = "Datos recibidos correctamente desde POST.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto PHP - GET y POST</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <header class="hero">
        <h1>Institución Educativa</h1>
        <p>Sistema de contacto</p>
   </header>

    <main class="contenedor">
        <h1>Institución Educativa</h1>

        <section class="bloque">
            <h2>Navegación</h2>
            <nav class="nav">
                <a href="index.php?seccion=Inicio">Inicio</a>
                <a href="index.php?seccion=Unidades">Unidades</a>
                <a href="index.php?seccion=Contacto">Contacto</a>
            </nav>

            <?php if ($mensajeSeccion !== ''): ?>
                <p class="resultado"><?php echo $mensajeSeccion; ?></p>
            <?php else: ?>
                <p class="texto">Selecciona una sección para ver el mensaje en pantalla.</p>
            <?php endif; ?>
        </section>

        <section class="bloque">
            <h2>Formulario de contacto</h2>

            <form action="index.php" method="POST" class="formulario">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>">

                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($correo); ?>">

                <button type="submit" name="enviar">Enviar</button>
            </form>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <div class="resultado-post">
                    <h3>Datos enviados</h3>
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre); ?></p>
                    <p><strong>Correo:</strong> <?php echo htmlspecialchars($correo); ?></p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>Desarrollado por José Luis - Desarrollo de Aplicaciones Web</p>
    </footer>

</body>
</html>
