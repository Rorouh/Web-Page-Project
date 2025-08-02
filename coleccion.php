<?php
    include('autenticacion.inc');
    include('Coleccion.inc');
    include('menu_coleccion.inc');
    include('conexion.php'); // Conexion a la BD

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
    $limit = 9; // Número de obras por página
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Obtener colección
    $coleccion = new Coleccion($conn);
    $filtros = $coleccion->obtenerFiltros();
    $filtro = $coleccion->generarFiltro($_GET);
    $total_obras = $coleccion->contarObras($filtro);
    $obras = $coleccion->obtenerObras($filtro, $limit, $offset);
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
                <article class="profile-section">
                    <?php if ($icono_perfil == 1): ?>
                        <img src="imagenes/icono1.jpg" alt="Icono de perfil 1" class="profile-icon">
                    <?php elseif ($icono_perfil == 2): ?>
                        <img src="imagenes/icono2.jpg" alt="Icono de perfil 2" class="profile-icon">
                    <?php endif; ?>
                    <button onclick="mostrarModal()">Cambiar imagen de perfil</button>
                </article>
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
        <?php mostrarMenuColeccion($filtros['autores'], $filtros['temas'], $filtros['siglos']); ?>
        <section>
            <?php
                if (!empty($obras)) { 
                    $num= 0;
                    echo '<section class="coleccion">';
                    foreach ($obras as $obra) {
                        echo '<article>';
                        echo '<a href="mostrar_obras.php?id=' . htmlspecialchars($obra['nombre_obra']) . '">';
                        echo '<img src="' . htmlspecialchars($obra['url']) . '" alt="' . htmlspecialchars($obra['nombre_obra']) . '">';
                        echo '</a>';
                        echo '<strong class="widget_obras"><strong>' . htmlspecialchars($obra['nombre_obra']) . '</strong><br>' . htmlspecialchars($obra['tema']) . '</strong>';
                        echo '<h4>' . htmlspecialchars($obra['nombre_obra']) . '</h4>';
                        echo '</article>';
                    }
                    echo '</section>';

                    // Paginación
                    $total_pages = ceil($total_obras / $limit);
                    if ($total_pages > 1) {
                        echo '<section class="paginacion">';
                        for ($i = 1; $i <= $total_pages; $i++) {
                            echo '<a href="coleccion.php?page=' . $i . '">' . $i . '</a> ';
                        }
                        echo '</section>';
                    }
                } else {
                    echo '<p>No hay obras disponibles en la colección.</p>';
                }
            ?>
        </section>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.coleccion article').forEach(article => {
                const img = article.querySelector('img');
                const widget_obras = article.querySelector('.widget_obras');

                img.addEventListener('mouseenter', function() {
                    mostrarwidget_obras(widget_obras);
                });

                img.addEventListener('mouseleave', function() {
                    ocultarwidget_obras(widget_obras);
                });
            });
        });

        function mostrarwidget_obras(widget_obras) {
            widget_obras.style.display = 'block';
        }

        function ocultarwidget_obras(widget_obras) {
            widget_obras.style.display = 'none';
        }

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
            <form action="coleccion.php" method="post">
                <input type="hidden" name="cambiar_icono" value="1">
                <label for="nuevo_icono">Elige una nueva imagen de perfil:</label>
                <article class="icono-options">
                    <label>
                        <input type="radio" name="nuevo_icono" value="1" >
                        <img src="imagenes/icono1.jpg" alt="Icono 1" class="icono-imagen">
                    </label>
                    <label>
                        <input type="radio" name="nuevo_icono" value="2">
                        <img src="imagenes/icono2.jpg" alt="Icono 2" class="icono-imagen">
                    </label>
                </article>
                <button type="submit">Guardar Cambios</button>
            </form>
        </article>
    </section>
    
    <footer>
        <br>
        <h4>Enlaces de Interés:
            <section>
            <a href="https://www.britishmuseum.org"> 
                <img src="imagenes/museo_dibujo_icono.jpg" alt="Icono del museo">
            </a>
            <a href="contacto.php"> 
                <img src="imagenes/att_cliente.jpg" alt="icono atencion al cliente">
            </a>
            <a href="Practica2_Miguel_Angel_Lopez_Sanchez.pdf" alt=" Documento de realizacion de la practica"> 
                <img src="imagenes/pdf.png" alt="Documento de realizacion de la practica">
            </a>
            </section>
        </h4>
    </footer>   
</body>
</html>