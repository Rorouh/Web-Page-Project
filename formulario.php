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
        <section class="estructura_formulario">
            <section class="formulario">
                <h2>Iniciar Sesión</h2>
                <form action="inicio_sesion.php" method="post">
                    <section>
                        <article class="formulario_seccion">
                            <label for="usuario_login">Usuario:</label>
                            <input type="text" id="usuario_login" name="usuario" placeholder="Introduce tu usuario">
                        </article>
                        <article class="formulario_seccion">
                            <label for="contrasena_login">Contraseña:</label>
                            <input type="password" id="contrasena_login" name="contrasena" placeholder="Introduce tu contraseña">
                        </article>
                        <article class="formulario_seccion">
                            <button type="submit">Iniciar Sesión</button>
                        </article>
                    </section>
                </form>
            </section>
            <section id="formulario_registro">
                <form action="registro_usuario.php" method="post" id="registroForm">
                    <section class="formulario">
                        <h2>Registrate</h2>
                        <article class="formulario_seccion">
                            <label for="usuario_registro">Usuario:</label>
                            <input type="text" id="usuario_registro" name="usuario" placeholder="Introduce tu nuevo usuario" >
                        </article>
                        <article class="formulario_seccion">
                            <label for="contrasena_registro">Contraseña:</label>
                            <input type="password" id="contrasena_registro" name="contrasena" placeholder="Introduce tu nueva contraseña">
                        </article>
                        <article class="formulario_seccion">
                            <label for="codigo_root">Código Root:</label>
                            <input type="text" id="codigo_root" name="codigo_root" placeholder="(solo para admins)">
                        </article>
                        <article class="formulario_seccion">
                            <label for="email">Correo Electrónico:</label>
                            <input type="email" id="email" name="email" placeholder="Introduce tu correo electrónico" >
                        </article>
                        <article class="formulario_seccion">
                            <label for="sexo">Sexo:</label>
                            <select id="sexo" name="sexo">
                                <option value="hombre">Hombre</option>
                                <option value="mujer">Mujer</option>
                                <option value="prefiero_no_decirlo">Prefiero no decirlo</option>
                            </select>
                        </article>
                        <article class="formulario_seccion">
                            <label for="descripcion">Descripción:</label>
                            <textarea id="descripcion" name="descripcion" placeholder="Descripción sobre ti"></textarea>
                        </article>
                        <article class="formulario_seccion">
                            <label for="rango_edad">Rango de Edad:</label>
                            <select id="rango_edad" name="rango_edad">
                                <option value="-18">Menos de 18</option>
                                <option value="18-25">18-25</option>
                                <option value="25-40">25-40</option>
                                <option value="40+">Más de 40</option>
                            </select>
                        </article>
                        <article class="formulario_seccion">
                            <button type="submit">Registrar</button>
                        </article>
                    </section>
                </form>
            </section>
        </section>
    </main>
    <script>
        document.getElementById('registroForm').addEventListener('submit', function(event) {
            event.preventDefault(); 

            // Obtener los valores de los campos
            let nombreUsuario = document.getElementById('usuario_registro').value.trim();
            let contrasena = document.getElementById('contrasena_registro').value.trim();
            let email = document.getElementById('email').value.trim();
            let descripcion = document.getElementById('descripcion').value.trim();

            // Validar el campo nombre de usuario
            if (nombreUsuario === '') {
                alert('El nombre de usuario es obligatorio.');
                return;
            } else if (nombreUsuario.length < 4) {
                alert('El nombre de usuario debe tener al menos 4 caracteres.');
                return;
            } else if (nombreUsuario.length > 20) {
                alert('El nombre de usuario no puede tener más de 20 caracteres.');
                return;
            }

            // Validar el campo contraseña
            if (contrasena === '') {
                alert('La contraseña es obligatoria.');
                return;
            } else if (contrasena.length < 6) {
                alert('La contraseña debe tener al menos 6 caracteres.');
                return;
            }

            // Validar el campo email
            if (email === '') {
                alert('El correo electrónico es obligatorio.');
                return;
            } 
            // Validar el campo descripción
            if (descripcion === '') {
                alert('La descripción es obligatoria.');
                return;
            } else if (descripcion.length < 10) {
                alert('La descripción debe tener al menos 10 caracteres.');
                return;
            }

            // Si no hay errores se envia el formulario
            document.getElementById('registroForm').submit();
        });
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
            <form action="formulario.php" method="post">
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
