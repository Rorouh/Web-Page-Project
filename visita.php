<?php
    include('autenticacion.inc');
    include('conexion.php'); // Conexion a la BD

    // Verificar sesión
    Autenticacion::verificarSesion();
    // Verificar si el usuario está logueado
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
    <!-- Encabezado con el nombre del museo y su logotipo -->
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
        <!--Contenido VARIABLE-->
        <!-- Mapa planta -1 -->
        <section class="mapa">
            <h2> ~ Planta -1 ~</h2>
            <section class="textoIzquierda">
                <section id="visita">
                    <article>
                        <h4>L</h4>
                        <p> Brass plaques from Benin,</br>Room 25</p>
                        <p class="secundario"> Masterpieces of African art  </p>
                </section>
            </section>

            <img src="imagenes/planta_-1.png" alt="planta -1 del mapa">
            
            <section class="textoDerecha">
                <img src="imagenes/planta_-1_texto_derecha.png" alt="indicaciones lugares del mapa">
            </section>

            <section class="textoDebajo">
                <img src="imagenes/planta-1_texto_debajo.png" alt="lugares del mapa">
            </section>
            
        </section>
        <!-- Mapa planta base -->
        <section class="mapa">
            <h2> ~ Planta 0 ~</h2>
            <section class="textoIzquierda">
                <section id="visita">
                    <article>
                        <h4>A</h4>
                        <p> The Holy Thorn Reliquary, </br> Room 2A</p>
                        <p class="secundario"> A medieval masterpiece </p>
                    </article>
                    <article>
                        <h4>B</h4>
                        <p> Tang dynasty fgures,</br> Room 33</p>
                        <p class="secundario"> From the tomb of a general  </p>
                    </article>
                    <article>
                        <h4>C</h4>
                        <p> Shiva Nataraja (Lord of the Dance),</br> Room 33</p>
                        <p class="secundario"> A remarkable bronze sculpture </br> from south India </p>
                    </article>
                    <article>
                        <h4>D</h4>
                        <p> Hoa Hakananai,</br> Room 24 </p>
                        <p class="secundario"> A colossal ancestor fgure from </br> Rapa Nui/Easter Island </p>
                    </article>
                    <article>
                        <h4>E</h4>
                        <p> The Rosetta Stone,</br> Room 4 </p>
                        <p class="secundario"> The key to deciphering </br> hieroglyphs  </p>
                    </article>
                    <article>
                        <h4>F</h4>
                        <p> Assyrian Lion Hunt reliefs,</br>Room 10 </p>
                        <p class="secundario"> An ancient kings triumph over </br> nature </p>
                    </article>
                    <article>
                        <h4>G</h4>
                        <p> Parthenon sculptures, </br>Room 18 </p>
                        <p class="secundario"> Iconic sculpture from ancient </br> Greece  </p>
                    </article>
                </section>
            </section>

            <img src="imagenes/ground_floor.png" alt="planta0 del mapa">
            
            <section class="textoDerecha">
                <img src="imagenes/ground_floor_texto_derecha.png" alt="indicaciones lugares del mapa">
            </section>

            <section class="textoDebajo">
                <img src="imagenes/ground_floor_texto_debajo.png" alt="lugares del mapa">
            </section>
            
        </section>
        <!-- Mapa planta 1 -->
        <section class="mapa">
            <h2> ~ Planta 1 ~</h2>
            <section class="textoIzquierda">
                <section id="visita">
                    <article>
                        <h4>H</h4>
                        <p> The Lewis Chessmen, </br>Room 40</p>
                        <p class="secundario"> The most famous chess set in the world </p>
                    </article>
                    <article>
                        <h4>I</h4>
                        <p> Astrolabe,</br> Room 42</p>
                        <p class="secundario"> A spectacular scientifc instrument from </br>the Islamic world  </p>
                    </article>
                    <article>
                        <h4>J</h4>
                        <p> Oxus Treasure, </br>Room 52</p>
                        <p class="secundario"> Fabulous metalwork from ancient Iran </p>
                    </article>
                    <article>
                        <h4>K</h4>
                        <p> The Portland Vase, </br>Room 70  </p>
                        <p class="secundario">The Roman inspiration for Wedgwood </p>
                    </article>
                </section>
            </section>

            <img src="imagenes/planta_1.png" alt="planta1 del mapa">
            
            <section class="textoDerecha">
                <img src="imagenes/planta_1_texto_derecha.png" alt="indicaciones lugares del mapa">
            </section>

            <section class="textoDebajo">
                <img src="imagenes/planta1_texto_debajo.png" alt="lugares del mapa">
            </section>
            
        </section>
        
        <section class="descarga">
            <h3> Para descargar el plano pulse en el siguiente icono pdf </h3>
            <a href="https://www.britishmuseum.org/sites/default/files/2024-01/British-Museum-map-January-2024.pdf">
                <img src="imagenes/pdf.png" alt = "descarga del plano del museo" >
            </a>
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
            <form action="visita.php" method="post">
                <input type="hidden" name="cambiar_icono" value="1">
                <label for="nuevo_icono">Elige una nueva imagen de perfil:</label>
                <section class="icono-options">
                    <label>
                        <input type="radio" name="nuevo_icono" value="1" required>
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
            <a href="Practica2_Miguel_Angel_Lopez_Sanchez" alt=" Documento de realizacion de la practica"> 
                <img src="imagenes/pdf.png" alt="Documento de realizacion de la practica">
            </a>
            </section>
        </h4>
    </footer>              
</body>

</html>
