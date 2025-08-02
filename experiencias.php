<?php

include('conexion.php'); // Conexión a la BD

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

// Paginación
$limit = 9; // Número de experiencias por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Obtener las experiencias desde la base de datos
$experiencias = [];
$query = "SELECT e.nombre_usuario, e.comentario, u.icono_perfil FROM Experiencias e JOIN usuarios u ON e.nombre_usuario = u.usuario LIMIT $limit OFFSET $offset";
if ($result = $conn->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $experiencias[] = $row;
    }
    $result->free();
}

// Contar total de experiencias para la paginación
$query = "SELECT COUNT(*) as total FROM Experiencias";
$result = $conn->query($query);
$row = $result->fetch_assoc();
$total_experiencias = $row['total'];

// Procesar el formulario de envío de experiencia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario'])) {
    $nombre_usuario = $usuario_logueado; // Usar el usuario logueado
    $comentario = $conn->real_escape_string($_POST['comentario']);

    // Insertar la experiencia en la base de datos
    $query = "INSERT INTO Experiencias (nombre_usuario, comentario) VALUES ('$nombre_usuario', '$comentario')";
    if ($conn->query($query) === FALSE) {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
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
</head>
<body>
    <header>
        <a href="index.php">
            <img id="icono" src="imagenes/museo_britanico_icono.JPG" alt="Logotipo del Museo">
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
    
    <main class="main_experiencias">
        <h2> ~ Opiniones de los usuarios ~</h2>
        <section class="section_experiencias">
            <?php if ($usuario_logueado): ?>
                <article class="formulario_experiencias">
                    <h3> ¡Escribe tu Opinion AQUI!</h3>
                    <form action="experiencias.php" method="post">
                        <label for="comentario">Comentario:</label>
                        <textarea id="comentario" name="comentario"></textarea>
                        <button type="submit">Enviar Opinión</button>
                    </form>
                </article>
            <?php else: ?>
                <h3> ¡Para poder escribir un comentario sobre la web debes de tener una cuenta iniciada!</h3>
            <?php endif; ?>
            <?php
                if (!empty($experiencias)) { 
                    echo '<section class="experiencias">';
                    foreach ($experiencias as $experiencia) {
                        echo '<article>';
                        echo '<p class="nombre_usuario">' . htmlspecialchars($experiencia['nombre_usuario']) . '</p>';
                        if ($experiencia['icono_perfil'] == 1) {
                            echo '<img src="imagenes/icono1.jpg" alt="Icono de perfil 1">';
                        } elseif ($experiencia['icono_perfil'] == 2) {
                            echo '<img src="imagenes/icono2.jpg" alt="Icono de perfil 2">';
                        }
                        echo '<p class="textoUsuario">' . htmlspecialchars($experiencia['comentario']) . '</p>';
                        echo '</article>';
                    }
                } else {
                    echo '<p>No hay experiencias sobre la web todavía</p>';
                }
                echo '</section>';
            ?>
        </section>
        <?php
            // Paginación
            $total_pages = ceil($total_experiencias / $limit);
            if ($total_pages > 1) {
                echo '<section class="paginacion">';
                for ($i = 1; $i <= $total_pages; $i++) {
                    echo '<a href="experiencias.php?page=' . $i . '">' . $i . '</a> ';
                }
                echo '</section>';
            }
        ?>
    </main>

    <section id="modalCambiarIcono" class="modal">
        <article class="modal-content">
            <span class="close" onclick="cerrarModal()">&times;</span>
            <h2>Cambiar imagen de perfil</h2>
            <form action="experiencias.php" method="post">
                <input type="hidden" name="cambiar_icono" value="1">
                <label for="nuevo_icono">Elige una nueva imagen de perfil:</label>
                <section class="icono-options">
                    <label>
                        <input type="radio" name="nuevo_icono" value="1">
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

    <script>
        function mostrarModal() {
            document.getElementById("modalCambiarIcono").style.display = "block";
        }

        function cerrarModal() {
            document.getElementById("modalCambiarIcono").style.display = "none";
        }
        document.getElementById('registroForm').addEventListener('submit', function(event) {
            let descripcion = document.getElementById('descripcion').value.trim();

            // Validar el campo descripción
            if (descripcion === '') {
                alert('La descripción es obligatoria.');
                event.preventDefault();
            } else if (descripcion.length < 10) {
                alert('La descripción debe tener al menos 10 caracteres.');
                event.preventDefault();
            }
        });
    </script>

    <footer>
        <br>
        <h4>Enlaces de Interés:
            <section>
                <a href="https://www.britishmuseum.org">
                    <img src="imagenes/museo_dibujo_icono.jpg" alt="Icono del museo">
                </a>
                <a href="contacto.php">
                    <img src="imagenes/att_cliente.jpg" alt="icono atención al cliente">
                </a>
                <a href="Practica2_Miguel_Angel_Lopez_Sanchez.pdf" alt=" Documento de realización de la práctica">
                    <img src="imagenes/pdf.png" alt="Documento de realización de la práctica">
                </a>
            </section>
        </h4>
    </footer>
</body>
</html>
