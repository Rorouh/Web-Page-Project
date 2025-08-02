<?php
    class Autenticacion {
        public static function verificarSesion() {
            session_start();
        }

        public static function obtenerUsuarioLogueado() {
            return isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
        }

        public static function obtenerTipoUsuario() {
            return isset($_SESSION['tipo']) ? $_SESSION['tipo'] : null;
        }

        public static function obtenerIconoPerfil() {
            return isset($_SESSION['icono_perfil']) ? $_SESSION['icono_perfil'] : 1;
        }

        public static function procesarCambioIcono($conn, $usuario_logueado) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_icono'])) {
                $nuevo_icono = (int) $_POST['nuevo_icono'];
                $query = "UPDATE usuarios SET icono_perfil = $nuevo_icono WHERE usuario = '$usuario_logueado'";
                if ($conn->query($query) === FALSE) {
                    echo "Error: " . $query . "<br>" . $conn->error;
                }
                $_SESSION['icono_perfil'] = $nuevo_icono;
            }
        }

        public static function cerrarSesion() {
            session_start();
            session_unset(); // Elimina todas las variables de sesión
            session_destroy(); // Destruye la sesión
            header("Location: index.php");
            exit();
        }
    }
?>
