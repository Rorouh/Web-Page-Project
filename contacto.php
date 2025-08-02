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
        <section id="horario">
            <h2>Horario de Apertura</h2>
            <table>
                <tr>
                    <th>Día</th>
                    <th>Horario</th>
                </tr>
                <tr>
                    <td>Lunes - Viernes</td>
                    <td>9:00 - 18:00</td>
                </tr>
                <tr>
                    <td>Sábados</td>
                    <td>10:00 - 14:00</td>
                </tr>
                <tr>
                    <td>Domingos y Festivos</td>
                    <td>Cerrado</td>
                </tr>
            </table>
        </section>
        <section id="calendario">
            <h2>Calendario</h2>
            <section >
                <table class="tabla_calenadrio">
                    <tr>
                        <th colspan="7">Abril</th>
                    </tr>
                    <tr>
                        <td class="abierto">1</td>
                        <td class="abierto">2</td>
                        <td class="abierto">3</td>
                        <td class="abierto">4</td>
                        <td class="abierto">5</td>

                        <td class="mitad_abierto">6</td>
                        <td class="cerrado">7</td>
                    </tr>
                    <tr>
                        <td class="abierto">8</td>
                        <td class="abierto">9</td>
                        <td class="abierto">10</td>
                        <td class="abierto">11</td>
                        <td class="abierto">12</td>

                        <td class="mitad_abierto">13</td>
                        <td class="cerrado">14</td>
                    </tr>
                    <tr>
                        <td class="abierto">15</td>
                        <td class="abierto">16</td>
                        <td class="abierto">17</td>
                        <td class="abierto"td>18</td>
                        <td class="abierto">19</td>

                        <td class="mitad_abierto">20</td>
                        <td class="cerrado">21</td>
                    </tr>
                    <tr>
                        <td class="abierto">22</td>
                        <td class="abierto">23</td>
                        <td class="abierto">24</td>
                        <td class="abierto">25</td>
                        <td class="abierto">26</td>

                        <td class="mitad_abierto">27</td>
                        <td class="cerrado">28</td>
                    </tr>
                    <tr>
                        <td class="abierto">29</td>
                        <td class="abierto">30</td>
                    </tr>
                </table>
            
                <table class="tabla_calenadrio">
                    <tr>
                        <th colspan="7">Mayo</th>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td class="abierto">1</td>
                        <td class="abierto">2</td>
                        <td class="abierto">3</td>

                        <td class="mitad_abierto">4</td>
                        <td class="cerrado">5</td>
                    </tr>
                    <tr>
                        <td class="abierto">6</td>
                        <td class="abierto">7</td>
                        <td class="abierto">8</td>
                        <td class="abierto">9</td>
                        <td class="abierto">10</td>

                        <td class="mitad_abierto">11</td>
                        <td class="cerrado">12</td>
                    </tr>
                    <tr>
                        <td class="abierto">13</td>
                        <td class="abierto">14</td>
                        <td class="abierto">15</td>
                        <td class="abierto">16</td>
                        <td class="abierto">17</td>

                        <td class="mitad_abierto">18</td>
                        <td class="cerrado">19</td>
                    </tr>
                    <tr>
                        <td class="abierto">20</td>
                        <td class="abierto">21</td>
                        <td class="abierto">22</td>
                        <td class="abierto">23</td>
                        <td class="abierto">24</td>

                        <td class="mitad_abierto">25</td>
                        <td class="cerrado">26</td>
                    </tr>
                    <tr>
                        <td class="abierto">27</td>
                        <td class="abierto">28</td>
                        <td class="abierto">29</td>
                        <td class="abierto">30</td>
                        <td class="abierto">31</td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            
                <table class="tabla_calenadrio">
                    <tr>
                        <th colspan="7">Junio</th>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        
                        <td class="mitad_abierto">1</td>
                        <td class="cerrado">2</td>
                    </tr>
                    <tr>
                        <td class="abierto">3</td>
                        <td class="abierto">4</td>
                        <td class="abierto">5</td>
                        <td class="abierto">6</td>
                        <td class="abierto">7</td>

                        <td class="mitad_abierto">8</td>
                        <td class="cerrado">9</td>
                    </tr>
                    <tr>
                        <td class="abierto">10</td>
                        <td class="abierto">11</td>
                        <td class="abierto">12</td>
                        <td class="abierto">13</td>
                        <td class="abierto">14</td>

                        <td class="mitad_abierto">15</td>
                        <td class="cerrado">16</td>
                    </tr>
                    <tr>
                        <td class="abierto">17</td>
                        <td class="abierto">18</td>
                        <td class="abierto">19</td>
                        <td class="abierto">20</td>
                        <td class="abierto">21</td>

                        <td class="mitad_abierto">22</td>
                        <td class="cerrado">23</td>
                    </tr>
                    <tr>
                        <td class="abierto">24</td>
                        <td class="abierto">25</td>
                        <td class="abierto">26</td>
                        <td class="abierto">27</td>
                        <td class="abierto">28</td>
                        
                        <td class="mitad_abierto">29</td>
                        <td class="cerrado">30</td>
                    </tr>
                </table>
            </section>
        </section>
        <section id="info_entradas">
            <h3>Precio de entrada:</h3>
            <p>Entradas gratuitas sin guia para todo tipo de personal</p>
            <h3>Ubicacion del museo:</h3>
            <p> Great Russell Street</br>
                London WC1B 3DG
            </p>
            <h3>Telefono de contacto:</h3>
            <p>+44 (0)20 7323 8000</p>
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
            <form action="contacto.php" method="post">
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
