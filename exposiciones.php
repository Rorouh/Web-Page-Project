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
    
    <main>
        <h1 class="exposiciones"> Exposiciones Activas </h1>
        <section id="fondo_exposiciones">
            <section>
                <article id="marco_exposicion">
                    <h2 id="color_titulo">A Scot in St Ives </h2> 
                    <h2>works by </h2>
                    <h2>Wilhelmina </h2>
                    <h2>Barns-Graham</h2>  
                </article>
            </section>

            <section class="marco_texto_exposicion">
                <section id="titulo_exposicion">
                    <h3>Explore the work of a leading member of the 'St Ives School' of artists, who blazed a trail in British art from the 1940s–60s.</h3>
                    <p>In June 1985, the painter Wilhelmina Barns-Graham (1912–2004) wrote to the British Museum to express <br>
                        her 'delight' at the acceptance of two of her drawings to its collection. Almost 30 years later, <br>
                        the trust she set up in her name has now presented the Museum with 12 of her works on paper. <br>
                        They cover her entire artistic career from the 1940s to 2000, when, then in her late 80s,   <br>
                        she was still energetically producing works.
                    </p>
                    <p>Born in St Andrews, Scotland, Barns-Graham (or 'Willie' to her friends), studied at Edinburgh College <br>
                        of Art and, in 1940, moved to Cornwall for health reasons. She soon became an integral part of the <br>
                        extraordinary community – or 'School' – of artists living in St Ives that included Ben Nicholson <br>
                        and Barbara Hepworth, who became her close friends.
                    </p>
                    <p>Barns-Graham saw herself primarily as a painter but acknowledged the importance of drawing in her <br>
                        artistic practice, calling it 'a discipline of the mind', stating: 'I seek to discover abstract shapes,<br>
                        accepting the subject's demands often touching different moods.'
                    </p>
                    <p>Drawings from the gift reflect the variety in Barns-Graham's work, which has often made her a difficult<br>
                        artist to categorise as she produced figurative works at the same time as experimenting with abstraction. <br>
                        Along with views of Cornwall, the donation includes an important study of Switzerland's spectacular Grindelwald Glacier,<br>
                        which she visited in 1949, and later abstract drawings rendered in simple lines that are a breathtaking exercise <br>
                        in artistic restraint.
                    </p>
                    <p>This major acquisition highlights the work of an artist who has often been overlooked. Barns-Graham's male contemporaries<br>
                        such as Peter Lanyon and Patrick Heron have had considerably more recognition than her: this generous gift offers an opportunity<br>
                        to reappraise her contribution to British art.</p>
                </section>
                <section id="columna_info_exposicion">
                    <p class="separador"> ------------------------------------------------------</p>
                    <article class="articulo_info_exposicion">
                        <img src="imagenes/icono_calendario.jpg" alt="icono_calendario">
                        <h5>30 January 2024 – 12 May 2024</h5>
                    </article>
                    <p class="separador"> ------------------------------------------------------</p>
                    <article class="articulo_info_exposicion">
                        <img src="imagenes/ubicacion_icono.png" alt="icono_calendario">
                        <h5>Room 90a</h5>
                    </article>
                    <p class="separador"> ------------------------------------------------------</p>
                    <article class="articulo_info_exposicion">     
                        <img src="imagenes/ticket_icono.png" alt="icono_calendario">                   
                        <h5>Free</h5>
                    </article>
                    <p class="separador"> ------------------------------------------------------</p>
                    <article class="articulo_info_exposicion">
                        <img src="imagenes/cuenta_icono.png" alt="icono_calendario">
                        <h5>Sign up to our emails to get the latest exhibition updates.</h5>
                    </article>
                    <p class="separador"> ------------------------------------------------------</p>
                </section>
            </section>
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
            <form action="exposiciones.php" method="post">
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
