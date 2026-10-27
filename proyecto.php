<?php
// 1. Configuración de conexión a la Base de Datos de XAMPP
$host = "localhost";
$user = "root";
$pass = "";
$db   = "itchio_clon";

$conn = new mysqli($host, $user, $pass, $db);

// Comprobar la conexión
if ($conn->connect_error) {
    die("Error crítico de conexión: " . $conn->connect_error);
}

// 2. Procesar el formulario cuando un usuario publica un juego
if (isset($_POST['subir_juego'])) {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    // Carpetas de destino en el servidor htdocs
    $dir_imagenes = "imagenes_portada/";
    $dir_archivos = "archivos_juegos/";

    // Renombrar con marcas de tiempo (timestamp) para que no se machaquen archivos con el mismo nombre
    $nombre_imagen  = time() . "_" . basename($_FILES['imagen']['name']);
    $nombre_archivo = time() . "_" . basename($_FILES['archivo']['name']);

    $ruta_imagen_final  = $dir_imagenes . $nombre_imagen;
    $ruta_archivo_final = $dir_archivos . $nombre_archivo;

    // Mover físicamente los archivos temporales a nuestras carpetas del proyecto
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_imagen_final) && 
        move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_archivo_final)) {
        
        // Guardar las rutas de los archivos y los textos en la Base de Datos
        $sql = "INSERT INTO juegos (titulo, descripcion, imagen, archivo_juego) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $titulo, $descripcion, $ruta_imagen_final, $ruta_archivo_final);
        
        if ($stmt->execute()) {
            // Alerta JS de éxito y recarga de página limpia
            echo "<script>alert('¡Tu juego ha sido publicado con éxito!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error al registrar los datos en la base de datos.');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Hubo un error al mover tus archivos al servidor local.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndieVault - Tu Plataforma de Juegos</title>
    <link rel="stylesheet" href="gop.css">
</head>
<body>

    <div class="contenedor">
        <!-- Encabezado de la página -->
        <header>
            <h1>Indie<span>Vault</span></h1>
            <p>Descubre, juega y comparte increíbles proyectos independientes.</p>
            <button id="btnAbrir" class="btn-abrir-modal">+ Publicar un Juego</button>
        </header>

        <!-- VENTANA MODAL OCULTA (Controlada por JavaScript) -->
        <div id="modalSubir" class="modal">
            <div class="modal-contenido">
                <span id="btnCerrar" class="cerrar-modal">&times;</span>
                <div class="formulario">
                    <h2>Subir nuevo proyecto</h2>
                    <form action="index.php" method="POST" enctype="multipart/form-data">
                        <div class="campo">
                            <label>Título del Juego:</label>
                            <input type="text" name="titulo" required placeholder="Ej: Cyber Runner 2026">
                        </div>

                        <div class="campo">
                            <label>Descripción:</label>
                            <textarea name="descripcion" rows="4" required placeholder="Cuéntanos de qué trata, controles, etc..."></textarea>
                        </div>

                        <div class="campo">
                            <label>Imagen de Portada (Miniatura PNG/JPG):</label>
                            <input type="file" name="imagen" accept="image/*" required>
                        </div>

                        <div class="campo">
                            <label>Archivo del Juego (.zip, .exe, .rar):</label>
                            <input type="file" name="archivo" required>
                        </div>

                        <button type="submit" name="subir_juego" class="btn-enviar-formulario">Lanzar Juego</button>
                    </form>
                </div>
            </div>
        </div>

        <hr class="separador">

        <!-- SECCIÓN DE CATÁLOGO DINÁMICO -->
        <h2>🕹️ Juegos Destacados</h2>
        
        <div class="grid-juegos">
            <?php
            // Obtener todos los juegos de la base de datos ordenados por los más recientes
            $resultado = $conn->query("SELECT * FROM juegos ORDER BY fecha_subida DESC");

            if ($resultado->num_rows > 0) {
                while ($juego = $resultado->fetch_assoc()) {
                    // Evitar inyección de código malicioso en textos usando htmlspecialchars
                    $titulo_limpio = htmlspecialchars($juego['titulo']);
                    $desc_limpia = nl2br(htmlspecialchars($juego['descripcion']));

                    echo "
                    <div class='tarjeta-juego'>
                        <img src='{$juego['imagen']}' alt='Portada de $titulo_limpio'>
                        <div class='cuerpo-tarjeta'>
                            <div>
                                <h3 class='titulo-juego'>$titulo_limpio</h3>
                                <p class='descripcion-juego'>$desc_limpia</p>
                            </div>
                            <a href='{$juego['archivo_juego']}' class='btn-descargar' download>Descargar gratis</a>
                        </div>
                    </div>
                    ";
                }
            } else {
                echo "<p class='sin-juegos'>No hay juegos disponibles todavía. ¡Sé el primero en publicar el tuyo!</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>

    <!-- Vinculación del archivo JavaScript externo -->
    <script src="script.js"></script>
</body>
</html>