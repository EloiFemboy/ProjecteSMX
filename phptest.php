<?php
// ==========================================
// 1. CONEXIÓN Y CONSULTA A LA BASE DE DATOS
// ==========================================
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "tienda_juego";

$conn = new mysqli($host, $usuario, $password, $base_datos);
$resultado = false;

if (!$conn->connect_error) {
    $sql = "SELECT * FROM juegos ORDER BY id DESC";
    $resultado = $conn->query($sql);
}

// Ruta base hacia la carpeta donde se guardan los archivos subidos
$rutaBaseUploads = "/projecta_final/SubirJuegoPHP/";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar Juegos</title>
    <link rel="stylesheet" href="phppruebatest.css?v=6">
</head>
<body>
    <div class="ContenedorWeb">
        
        <!-- BARRA SUPERIOR -->
        <header class="BarraPrincipal">
            <div class="SeccionIzquierda">
                <a href="phptest.php">LOGO Y TAL</a>
                <a href="/projecta_final/SubirJuegoPHP/phpsubirjuego.php">SUBIR JUEGO</a>
            </div>
            <div class="SeccionDerecha">
                <a href="#">LOG IN / SIGN IN</a>
            </div>
        </header>

        <!-- BARRA LATERAL -->
        <aside class="BarraLateral">
            <a href="#">TAGS</a>
            <a href="#">Tags y tal</a>
            <a href="#">PRECIO</a>
            <a href="#">Precios</a>
            <a href="#">NOTICIAS</a>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="Contenido">
            <div class="ContenedorJuegos">
                
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <?php while($juego = $resultado->fetch_assoc()): ?>
                        
                        <div class="TarjetaJuego">
                            <div class="ImagenContenedor">
                                <img src="<?php echo htmlspecialchars($rutaBaseUploads . $juego['imagen_portada']); ?>" alt="Foto Juego">
                                <span class="EtiquetaPrecio"><?php echo htmlspecialchars($juego['precio']); ?></span>
                                <span class="EtiquetaPlataforma"><?php echo htmlspecialchars($juego['plataforma']); ?></span>
                            </div>
                            
                            <div class="InfoJuego">
                                <h3 class="TituloJuego"><?php echo htmlspecialchars($juego['titulo']); ?></h3>
                                
                                <div class="TagsJuego">
                                    <?php 
                                    if (!empty($juego['tags'])) {
                                        $listaTags = explode(',', $juego['tags']);
                                        foreach ($listaTags as $tag) {
                                            $tagLimpio = trim($tag);
                                            if ($tagLimpio !== "") {
                                                echo '<span class="Tag">' . htmlspecialchars($tagLimpio) . '</span> ';
                                            }
                                        }
                                    }
                                    ?>
                                </div>
                                
                                <p class="DescripcionJuego"><?php echo htmlspecialchars($juego['descripcion_corta']); ?></p>
                            </div>
                            
                            <!-- VENTANA FLOTANTE -->
                            <div class="CapaHoverVertical">
                                <div class="ContenidoHover">
                                    
                                    <!-- 1. Título fijo arriba (no baja con el scroll) -->
                                    <h2 class="TextoGrandeHover"><?php echo htmlspecialchars($juego['titulo']); ?></h2>
                                    
                                    <!-- 2. Zona con barra de scroll: incluye descripción larga + imágenes extra -->
                                    <div class="ZonaScrollContenido">
                                        <p class="TextoSecundarioHover"><?php echo htmlspecialchars($juego['descripcion_larga']); ?></p>
                                        
                                        <div class="ImagenesExtraHover">
                                            <?php if (!empty($juego['imagen_extra1'])): ?>
                                                <img src="<?php echo htmlspecialchars($rutaBaseUploads . $juego['imagen_extra1']); ?>" alt="Captura 1">
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($juego['imagen_extra2'])): ?>
                                                <img src="<?php echo htmlspecialchars($rutaBaseUploads . $juego['imagen_extra2']); ?>" alt="Captura 2">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- 3. Botón fijo abajo -->
                                    <a href="<?php echo htmlspecialchars($rutaBaseUploads . $juego['archivo_juego']); ?>" download style="text-decoration: none;">
                                        <button type="button" class="BotonDescarga">DESCARGAR</button>
                                    </a>

                                </div>
                            </div> 
                        </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: white; padding: 20px;">Aún no hay juegos publicados en la base de datos.</p>
                <?php endif; ?>

            </div>
        </main>

    </div>

    <script src="phptestjava.js?v=3"></script>
</body>
</html>
<?php 
if (isset($conn) && !$conn->connect_error) {
    $conn->close(); 
}
?>
