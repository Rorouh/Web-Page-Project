<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "pwmiguelangel17";
$password = "23miguelangel1724";
$dbname = "dbmiguelangel17_pw2324";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión a la BD fallida: " . $conn->connect_error);
}

// Recibir datos del formulario
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];
$sexo = $_POST['sexo'];
$descripcion = $_POST['descripcion'];
$rango_edad = $_POST['rango_edad'];
$codigo_root = $_POST['codigo_root'];
$email = $_POST['email'];

// Determinar el tipo de usuario
$tipo = ($codigo_root === "root") ? 'admin' : 'usuario';

// Verificar si el nombre de usuario ya existe
$sql_check = "SELECT usuario FROM usuarios WHERE usuario='$usuario'";
$result_check = $conn->query($sql_check);

if ($result_check->num_rows > 0) {
    echo "El nombre de usuario ya está en uso. <a href='registrar_usuario.php'>Inténtalo de nuevo</a>";
} else {
    // Insertar datos en la base de datos
    $sql = "INSERT INTO usuarios (usuario, contrasena, sexo, descripcion, rango_edad, tipo, email) VALUES ('$usuario', '$contrasena', '$sexo', '$descripcion', '$rango_edad', '$tipo', '$email')";

    if ($conn->query($sql) === TRUE) {
            echo "<section class='registro-exitoso'>
                    <article class='mensaje'>
                        <h2>¡Registro exitoso!</h2>
                        <p>Tu cuenta ha sido creada exitosamente. Ahora puedes iniciar sesión y disfrutar de todos los beneficios.</p>
                        <a href='index.php' class='boton-iniciar-sesion'>Iniciar sesión</a>
                    </article>
                </section>
                ";
    } else {
        echo "Error al crear el registro de usuario: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
