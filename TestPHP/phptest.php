<?php
session_start();
// ==========================================
// 1. CONEXIÓN Y CONSULTA A LA BASE DE DATOS
// ==========================================
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "tienda_juego";

$conn = new mysqli($host, $usuario, $password, $base_datos);
$resultado = false;
$favoritos_usuario = [];

if (!$conn->connect_error) {
    $sql = "SELECT * FROM juegos ORDER BY id DESC";
    $resultado = $conn->query($sql);

    if (isset($_SESSION['usuario_id'])) {
        $uid = (int)$_SESSION['usuario_id'];
        $res_fav = $conn->query("SELECT juego_id FROM favoritos WHERE usuario_id = $uid");
        if ($res_fav) {
            while ($fila_fav = $res_fav->fetch_assoc()) {
                $favoritos_usuario[] = (int)$fila_fav['juego_id'];
            }
        }
    }
}

$rutaBaseUploads = "/projecta_final/SubirJuegoPHP/";

$lista_tags_disponibles = [
    '#Acción', '#Aventura', '#Fantasía', 
    '#Terror', '#Puzzle', '#Retro', 
    '#Estrategia', '#Plataformas', '#Sci-Fi'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar Juegos</title>
    <link rel="stylesheet" href="phppruebatest.css?v=17">
</head>
<body>
    <div class="ContenedorWeb">
        
        <!-- BARRA SUPERIOR -->
        <header class="BarraPrincipal">
            <div class="SeccionIzquierda">
                <a href="phptest.php">LOGO Y TAL</a>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="/projecta_final/SubirJuegoPHP/phpsubirjuego.php">SUBIR JUEGO</a>
                <?php else: ?>
                    <a href="/projecta_final/TestPHP/login.php?redirigir=subir" onclick="alert('Debes iniciar sesión para poder subir un juego.');">SUBIR JUEGO</a>
                <?php endif; ?>
            </div>
            
            <div class="SeccionDerecha">
                <!-- BARRA DE BÚSQUEDA CON SUGERENCIAS -->
                <div class="search-container">
                    <form action="phptest.php" method="GET" class="search-form" id="formBusqueda" autocomplete="off">
                        <input 
                            type="text" 
                            name="buscar" 
                            id="inputBusqueda"
                            placeholder="Buscar juegos..." 
                            value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>"
                        >
                        <button type="submit" aria-label="Buscar">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </button>
                    </form>
                    <div id="listaSugerencias" class="sugerencias-busqueda"></div>
                </div>
                    <?php if (isset($_SESSION['nombre_usuario'])): ?>
                        <div class="usuario-dropdown" id="usuarioDropdown">
                            <button type="button" class="usuario-btn" id="btnUsuarioMenu">
                                <span><?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></span>
                                <span class="flecha-usuario">&#x25BC;</span>
                            </button>
                            <div class="usuario-menu" id="menuUsuarioOpciones">
                                <a href="/projecta_final/Perfil/perfil.php">Ir a mi perfil</a>
                                <a href="/projecta_final/TestPHP/logout.php" class="opcion-salir">Cerrar sesión</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="/projecta_final/TestPHP/login.php">LOG IN / SIGN IN</a>
                    <?php endif; ?>
            </div>
        </header>

        <!-- BARRA LATERAL DESPLEGABLE -->
        <aside class="BarraLateral">
            
            <!-- SECCIÓN DESPLEGABLE: TAGS -->
            <div class="filtro-grupo">
                <button type="button" class="filtro-titulo abierto" data-target="submenu-tags">
                    <span>TAGS</span>
                    <span class="flecha">&#x25BC;</span>
                </button>
                <div id="submenu-tags" class="filtro-contenido abierto">
                    <div class="lista-tags-sidebar">
                        <?php foreach ($lista_tags_disponibles as $tag): ?>
                            <label class="chip-tag">
                                <input type="checkbox" class="filtro-tag-check" value="<?php echo htmlspecialchars($tag); ?>">
                                <span><?php echo htmlspecialchars($tag); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN DESPLEGABLE: PRECIO -->
            <div class="filtro-grupo">
                <button type="button" class="filtro-titulo abierto" data-target="submenu-precio">
                    <span>PRECIO</span>
                    <span class="flecha">&#x25BC;</span>
                </button>
                <div id="submenu-precio" class="filtro-contenido abierto">
                    <div class="lista-precios-sidebar">
                        <label class="opcion-precio">
                            <input type="radio" name="filtro_precio" value="todos" checked>
                            <span>Todos los precios</span>
                        </label>
                        <label class="opcion-precio">
                            <input type="radio" name="filtro_precio" value="gratis">
                            <span>Gratis (Free)</span>
                        </label>
                        <label class="opcion-precio">
                            <input type="radio" name="filtro_precio" value="pago">
                            <span>De pago</span>
                        </label>
                        <label class="opcion-precio">
                            <input type="radio" name="filtro_precio" value="menos5">
                            <span>Menos de 5&#8364;</span>
                        </label>
                        <label class="opcion-precio">
                            <input type="radio" name="filtro_precio" value="mas5">
                            <span>5&#8364; o más</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- BOTÓN PARA LIMPIAR FILTROS -->
            <button type="button" id="btnLimpiarFiltros" class="btn-limpiar-filtros" style="display: none;">
                Limpiar filtros
            </button>

            <a href="#" class="enlace-lateral">NOTICIAS</a>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="Contenido">
            
            <div class="ContenedorJuegos" id="contenedorJuegos">
                
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <?php while($juego = $resultado->fetch_assoc()): ?>
                        
                        <div class="TarjetaJuego">
                            <div class="ImagenContenedor">
                                <?php $esFav = in_array((int)$juego['id'], $favoritos_usuario); ?>
                                <button type="button" 
                                        class="BtnFavorito <?php echo $esFav ? 'activo' : ''; ?>" 
                                        data-id="<?php echo $juego['id']; ?>" 
                                        title="<?php echo $esFav ? 'Quitar de favoritos' : 'Añadir a favoritos'; ?>">&#9733;</button>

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
                                
                                <!-- AUTOR EN LA PARTE INFERIOR DERECHA -->
                                <span class="AutorJuego">
                                    Autor: <?php echo htmlspecialchars(!empty($juego['autor']) ? $juego['autor'] : 'Anónimo'); ?>
                                </span>
                            </div>

    

                            <!-- VENTANA FLOTANTE -->
                            <div class="CapaHoverVertical">
                                <div class="ContenidoHover">
                                    <h2 class="TextoGrandeHover"><?php echo htmlspecialchars($juego['titulo']); ?></h2>
                                    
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
                                    
                                    <?php 
                                    $extArchivo = strtolower(pathinfo($juego['archivo_juego'], PATHINFO_EXTENSION));
                                    $esWeb = (strtoupper($juego['plataforma']) === 'WEB' || $extArchivo === 'html' || $extArchivo === 'htm');
                                    ?>

                                    <?php if ($esWeb): ?>
                                        <a href="<?php echo htmlspecialchars($rutaBaseUploads . $juego['archivo_juego']); ?>" target="_blank" rel="noopener noreferrer" style="text-decoration: none;">
                                            <button type="button" class="BotonDescarga">JUGAR</button>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo $rutaBaseUploads; ?>descargar.php?id=<?php echo (int)$juego['id']; ?>" style="text-decoration: none;">
                                            <button type="button" class="BotonDescarga">DESCARGAR</button>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div> 
                        </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: white; padding: 20px;">Aún no hay juegos publicados en la base de datos.</p>
                <?php endif; ?>

            </div>
            
            <p id="mensajeSinResultados" style="color: white; padding: 20px; display: none;">
                No se encontraron juegos que coincidan con los filtros seleccionados...
            </p>
            
        </main>
    
    </div>
    <div id="modalImagen" class="ModalImagen">
        <span id="cerrarModalImagen" class="CerrarModalImagen">&times;</span>
        <img id="imgAmpliada" src="" alt="Captura ampliada">
    </div>

    <script src="phptestjava.js?v=10"></script>
</body>
</html>
<?php 
if (isset($conn) && !$conn->connect_error) {
    $conn->close(); 
}
?>
