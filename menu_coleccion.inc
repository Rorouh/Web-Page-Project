<?php
    function mostrarMenuColeccion($autores, $temas, $siglos){
        echo '<section id="menu_coleccion">';
        echo '<h4>Menu de coleccion</h4>';
        echo '<ul>';
        echo '<li><a href="coleccion.php">Todos</a></li>';
        echo '<li>Autores<ul>';
        foreach ($autores as $autor) {
            echo '<li><a href="coleccion.php?autor=' . urlencode($autor) . '">' . htmlspecialchars($autor) . '</a></li>';
        }
        echo '</ul></li>';
        echo '<li>Temas<ul>';
        foreach ($temas as $tema) {
            echo '<li><a href="coleccion.php?tema=' . urlencode($tema) . '">' . htmlspecialchars($tema) . '</a></li>';
        }
        echo '</ul></li>';
        echo '<li>Siglos<ul>';
        sort($siglos);
        foreach ($siglos as $siglo) {
            echo '<li><a href="coleccion.php?siglo=' . urlencode($siglo) . '">' . htmlspecialchars($siglo) . '</a></li>';
        }
        echo '</ul></li>';
        echo '</ul>';
        if (isset($_SESSION['usuario']) && $_SESSION['tipo'] == 'admin') {
            echo '<form action="crear_obra.php" method="post">';
            echo '<button type="submit">Crear Obra</button>';
            echo '</form>';
        }
        echo '</section>';
    }
?>
