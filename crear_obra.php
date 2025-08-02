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

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Recibir datos del formulario
        if (isset($_POST['nombre_obra'], $_POST['autor'], $_POST['siglo'], $_POST['tema'], $_POST['imagen'], $_POST['descripcion'])) {
            $nombre_obra = $conn->real_escape_string($_POST['nombre_obra']);
            $autor = $conn->real_escape_string($_POST['autor']);
            $siglo = $conn->real_escape_string($_POST['siglo']);
            $tema = $conn->real_escape_string($_POST['tema']);
            $url = $conn->real_escape_string($_POST['imagen']);
            $descripcion = $conn->real_escape_string($_POST['descripcion']);
            
            // Insertar datos en la tabla Obras
            $sql = "INSERT INTO Obras (nombre_obra, autor, siglo, tema, url, descripcion) VALUES ('$nombre_obra', '$autor', '$siglo', '$tema', '$url', '$descripcion')";
            
            if ($conn->query($sql) === TRUE) {
                echo "Nueva obra creada exitosamente";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            
            $conn->close();
            header("Location: coleccion.php");
            exit();
        }
    }

    // Obtener las imágenes desde la base de datos
    $imagenes = [];
    $query = "SELECT id_imagen, url FROM Imagen";
    if ($result = $conn->query($query)) {
        while ($row = $result->fetch_assoc()) {
            $imagenes[] = $row;
        }
        $result->free();
    }

    // Obtener los valores únicos de los campos autor, tema y siglo
    $autores = $temas = $siglos = [];

    $query = "SELECT DISTINCT autor FROM Obras";
    if ($result = $conn->query($query)) {
        while ($row = $result->fetch_assoc()) {
            $autores[] = $row['autor'];
        }
        $result->free();
    }

    $query = "SELECT DISTINCT tema FROM Obras";
    if ($result = $conn->query($query)) {
        while ($row = $result->fetch_assoc()) {
            $temas[] = $row['tema'];
        }
        $result->free();
    }

    $query = "SELECT DISTINCT siglo FROM Obras";
    if ($result = $conn->query($query)) {
        while ($row = $result->fetch_assoc()) {
            $siglos[] = $row['siglo'];
        }
        $result->free();
    }

    // Filtrar las obras según la selección del usuario
    $filtro = "";
    if (isset($_GET['autor'])) {
        $filtro .= " AND autor = '" . $conn->real_escape_string($_GET['autor']) . "'";
    }
    if (isset($_GET['tema'])) {
        $filtro .= " AND tema = '" . $conn->real_escape_string($_GET['tema']) . "'";
    }
    if (isset($_GET['siglo'])) {
        $filtro .= " AND siglo = '" . $conn->real_escape_string($_GET['siglo']) . "'";
    }

    // Obtener las obras desde la base de datos con el filtro aplicado
    $obras = [];
    $query = "SELECT * FROM Obras WHERE 1=1 $filtro";
    if ($result = $conn->query($query)) {
        while ($row = $result->fetch_assoc()) {
            $obras[] = $row;
        }
        $result->free();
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
        
        <main class="coleccion_main">
            <section id="menu_coleccion">
                <h4>Menu de coleccion</h4>
                <ul>
                    <li><a href="coleccion.php">Todos</a></li>
                    <li>Autores
                        <ul>
                            <?php foreach ($autores as $autor): ?>
                                <li><a href="coleccion.php?autor=<?php echo urlencode($autor); ?>"><?php echo htmlspecialchars($autor); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li>Temas
                        <ul>
                            <?php foreach ($temas as $tema): ?>
                                <li><a href="coleccion.php?tema=<?php echo urlencode($tema); ?>"><?php echo htmlspecialchars($tema); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li>Siglos
                        <ul>
                            <?php sort($siglos); // Ordeno el array para que esten ordenados
                                foreach ($siglos as $siglo):
                            ?>
                                <li><a href="coleccion.php?siglo=<?php echo urlencode($siglo); ?>"><?php echo htmlspecialchars($siglo); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                </ul>
                <?php if ($usuario_logueado and $tipo_usuario== 'admin'): ?>
                    <form action="crear_obra.php" method="post">
                        <button type="submit">Crear Obra</button>
                    </form>
                <?php endif; ?>
            </section>
            <section class="crear_obra">
                <form action="crear_obra.php" method="post">
                    <article class="formulario_seccion">
                        <label for="nombre_obra">Nombre de la Obra:</label>
                        <input type="text" id="nombre_obra" name="nombre_obra" placeholder="Introduce el nombre de la obra" required>
                    </article>
                    <article class="formulario_seccion">
                        <label for="autor">Autor de la Obra:</label>
                        <select id="autor" name="autor">
                            <option value="Christopher Marlowe">Christopher Marlowe</option>
                            <option value="Leonardo da Vinci">Leonardo da Vinci</option>
                            <option value="George Bernard Shaw">George Bernard Shaw</option>
                            <option value="Michelangelo">Michelangelo</option>
                            <option value="John Milton">John Milton</option>
                        </select>
                    </article>
                    <article class="formulario_seccion">
                        <label for="siglo">Siglo de la Obra:</label>
                        <input type="text" id="siglo" name="siglo" placeholder="Introduce el siglo de la obra" required>
                    </article>
                    <article class="formulario_seccion">
                        <label for="tema">Tema de la Obra:</label>
                        <input type="text" id="tema" name="tema" placeholder="Introduce el tema de la obra">
                    </article>
                    <article class="formulario_seccion_imagen">
                        <label for="imagen">Imagen de la Obra:</label>
                        <select id="imagen" name="imagen">
                            <?php foreach ($imagenes as $imagen): ?>
                                <option value="<?php echo htmlspecialchars($imagen['url']); ?>" data-imagen="<?php echo htmlspecialchars($imagen['url']); ?>">
                                    Imagen <?php echo htmlspecialchars($imagen['id_imagen']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <section id="imagen_preview" class="preview">
                            <img id="imagen_preview_img" src="" alt="Preview de la imagen">
                        </section>
                    </article>
                    <article class="formulario_seccion">
                        <label for="descripcion">Descripción:</label>
                        <textarea id="descripcion" name="descripcion" placeholder="Descripción sobre la obra"></textarea>
                    </article>
                    <button type="submit">Crear Obra En la BD</button>
                </form>
            </section>
        </main>
        
        <script>
            document.getElementById('imagen').addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const imageUrl = selectedOption.getAttribute('data-imagen');
                const preview = document.getElementById('imagen_preview');
                const previewImg = document.getElementById('imagen_preview_img');
                previewImg.src = imageUrl;
                preview.style.display = 'block';
                preview.style.position = 'absolute';
                preview.style.left = (this.getBoundingClientRect().right + window.scrollX + 10) + 'px';
                preview.style.top = (this.getBoundingClientRect().top + window.scrollY) + 'px';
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
                <form action="crear_obra.php" method="post">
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
