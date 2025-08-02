<?php
    include('conexion.php'); // Conexion a la BD
    include('autenticacion.inc');
    // Verificar sesión
    Autenticacion::verificarSesion();

    // Obtener el usuario logueado
    $usuario_logueado = Autenticacion::obtenerUsuarioLogueado();
    $tipo_usuario = Autenticacion::obtenerTipoUsuario();
    $icono_perfil = Autenticacion::obtenerIconoPerfil();

    // Leer el parámetro de error si se ha iniciado mal la sesión
    $error = isset($_GET['error']) ? $_GET['error'] : null;

    // Procesar cambio de icono
    Autenticacion::procesarCambioIcono($conn, $usuario_logueado);

    
    // Obtener el ID de la obra desde la URL
    $nombre_obra = isset($_GET['id']) ? $_GET['id'] : null;

    // Verificar si el nombre de la obra no está vacío
    if (!$nombre_obra) {
        echo "No se ha proporcionado una obra válida.";
        exit();
    }

    // Obtener la información de la obra desde la base de datos
    $query = "SELECT * FROM Obras WHERE nombre_obra = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $nombre_obra);
    $stmt->execute();
    $result = $stmt->get_result();
    $obra = $result->fetch_assoc();
    $stmt->close();
    $conn->close();

    // Verificar si se encontró la obra
    if (!$obra) {
        echo "No se encontró la obra.";
        exit();
    }

?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width">
        <title>MUSEO Britanico</title>
        <link rel="stylesheet" href="estilos.css">
        <link rel="icon" href="imagenes/museo_dibujo_icono.jpg">
        <script src="form_validator.js" defer></script>
    </head>
    <body>
        <header>
            <a href="index.php">
                <img id="icono" src="imagenes/museo_britanico_icono.JPG" alt="Logotipo del Museo" >
            </a>
            <h1>Museo Britanico</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="formulario.php">Formulario</a></li>
                    <li>
                        <a id="menu" href="">Menú</a>
                        <ul id="obj_menu">
                            <li><a href="coleccion.php">Colección</a></li>
                            <li><a href="visita.php">Visita</a></li>
                            <li><a href="exposiciones.php">Exposiciones</a></li>
                            <li><a href="informacion.php">Informacion</a></li>
                            <li><a href="experiencias.php">Experiencias</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
            <section class="login-section">
                <?php if ($error): ?>
                    <article class="error-message">
                        <?php
                        if ($error == 1) {
                            echo "Contraseña incorrecta. <a class='error-link' href='index.php'>Inténtalo de nuevo</a>";
                        } elseif ($error == 2) {
                            echo "Usuario no encontrado. <a class='error-link' href='index.php'>Inténtalo de nuevo</a>";
                        }
                        ?>
                    </article>
                <?php endif; ?>
                <?php if ($usuario_logueado): ?>
                    <p>Bienvenido, <?php echo htmlspecialchars($usuario_logueado); ?> (<?php echo htmlspecialchars($tipo_usuario); ?>)</p>
                    <section class="profile-section">
                        <?php if ($icono_perfil == 1): ?>
                            <img src="imagenes/icono1.jpg" alt="Icono de perfil 1" class="profile-icon">
                        <?php elseif ($icono_perfil == 2): ?>
                            <img src="imagenes/icono2.jpg" alt="Icono de perfil 2" class="profile-icon">
                        <?php endif; ?>
                        <button onclick="mostrarModal()">Cambiar imagen de perfil</button>
                    </section>
                    <form action="cerrar_sesion.php" method="post">
                        <button type="submit">Cerrar Sesión</button>
                    </form>
                <?php else: ?>
                    <form action="inicio_sesion.php" method="post">
                        <label for="usuario">Usuario:</label>
                        <input type="text" id="usuario" name="usuario" placeholder="Introduce tu usuario">
                        <label for="contrasena">Contraseña:</label>
                        <input type="password" id="contrasena" name="contrasena" placeholder="Introduce tu contraseña">
                        <button type="submit">Iniciar Sesión</button>
                    </form>
                <?php endif; ?>
            </section>
        </header>
        <main class="coleccion_main">
            <!--Contenido VARIABLE-->
            <section class="detalle_obra">
                <h2><?php echo htmlspecialchars($obra['nombre_obra']); ?></h2>
                <img src="<?php echo htmlspecialchars($obra['url']); ?>" alt="<?php echo htmlspecialchars($obra['nombre_obra']); ?>">
                <p><strong>Autor:</strong> <?php echo htmlspecialchars($obra['autor']); ?></p>
                <p><strong>Siglo:</strong> <?php echo htmlspecialchars($obra['siglo']); ?></p>
                <p><strong>Tema:</strong> <?php echo htmlspecialchars($obra['tema']); ?></p>
                <p><strong>Descripción:</strong> <?php echo htmlspecialchars($obra['descripcion']); ?></p>
            </section>
        </main>
        <script>
            function mostrarModal() {
                document.getElementById("modalCambiarIcono").style.display = "block";
            }

            function cerrarModal() {
                document.getElementById("modalCambiarIcono").style.display = "none";
            }
        </script>
        <section id="modalCambiarIcono" class="modal">
            <article class="modal-content">
                <span class="close" onclick="cerrarModal()">&times;</span>
                <h2>Cambiar imagen de perfil</h2>
                <form action="mostrar_obras.php" method="post">
                    <input type="hidden" name="cambiar_icono" value="1">
                    <label for="nuevo_icono">Elige una nueva imagen de perfil:</label>
                    <section class="icono-options">
                        <label>
                            <input type="radio" name="nuevo_icono" value="1" >
                            <img src="imagenes/icono1.jpg" alt="Icono 1" class="icono-imagen">
                        </label>
                        <label>
                            <input type="radio" name="nuevo_icono" value="2">
                            <img src="imagenes/icono2.jpg" alt="Icono 2" class="icono-imagen">
                        </label>
                    </section>
                    <button type="submit">Guardar Cambios</button>
                </form>
            </article>
        </section>

        <footer class="footer_coleccion">
            <h4>Enlaces de Interés:
                <p>
                    <a href="https://www.britishmuseum.org"> 
                        <img src="imagenes/museo_dibujo_icono.jpg">
                    </a>
                    <a href="contacto.php"> 
                        <img src="imagenes/att_cliente.jpg">
                    </a>
                    <a href="Practica2_Miguel_Angel_Lopez_Sanchez.pdf"> 
                        <img src="imagenes/pdf.png">
                    </a>
                </p>
            </h4>
        </footer>
    </body>
</html>
