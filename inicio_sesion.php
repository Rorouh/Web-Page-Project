<?php
    session_start();
    include('conexion.php');

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Recibir datos del formulario
        $usuario = $conn->real_escape_string($_POST['usuario']);
        $contrasena = $conn->real_escape_string($_POST['contrasena']);

        // Verificar usuario en la base de datos
        $sql = "SELECT usuario, contrasena, tipo, icono_perfil FROM usuarios WHERE usuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($contrasena === $row['contrasena']) {
                // Iniciar sesión
                $_SESSION['usuario'] = $row['usuario'];
                $_SESSION['tipo'] = $row['tipo'];
                $_SESSION['icono_perfil'] = $row['icono_perfil'];
                header("Location: index.php");
                exit();
            } else {
                header("Location: index.php?error=1"); // Contraseña incorrecta
                exit();
            }
        } else {
            header("Location: index.php?error=2"); // Usuario no encontrado
            exit();
        }

        $stmt->close();
    }

    $conn->close();
?>
