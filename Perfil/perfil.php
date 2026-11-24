<?php
session_start();

// Si no ha iniciado sesión, redirigir al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /projecta_final/TestPHP/login.php");
    exit;
}

$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "tienda_juego";

$conn = new mysqli($host, $usuario, $password, $base_datos);
$resultado = false;
$favoritos_usuario = [];

// Determinar qué pestaña está activa (por defecto: favoritos)
$vista = (isset($_GET['vista']) && $_GET['vista'] === 'publicados') ? 'publicados' : 'favoritos';

if (!$conn->connect_error) {
    $uid = (int)$_SESSION['usuario_id'];
    $nombre_usuario = $conn->real_escape_string($_SESSION['nombre_usuario']);

    // Cargar siempre la lista de IDs favoritos para pintar bien la estrella en cualquier vista
    $res_fav = $conn->query("SELECT juego_id FROM favoritos WHERE usuario_id = $uid");
    if ($res_fav) {
        while ($fila_fav = $res_fav->fetch_assoc()) {
            $favoritos_usuario[] = (int)$fila_fav['juego_id'];
        }
    }

    if ($vista === 'publicados') {
        // Buscar juegos publicados por este usuario (por autor)
        $sql = "SELECT * FROM juegos 
                WHERE autor = '$nombre_usuario' 
                ORDER BY id DESC";
    } else {
        // Buscar juegos guardados en favoritos por este usuario
        $sql = "SELECT j.* FROM juegos j 
                INNER JOIN favoritos f ON j.id = f.juego_id 
                WHERE f.usuario_id = $uid 
                ORDER BY f.fecha_agregado DESC";
    }

    $resultado = $conn->query($sql);
}

$rutaBaseUploads = "/projecta_final/SubirJuegoPHP/";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></title>
    <link rel="stylesheet" href="/projecta_final/TestPHP/phppruebatest.css?v=14">
    <style>
        .ContenedorWeb {
            grid-template-columns: 1fr;
            grid-template-rows: auto auto 1fr;
        }
        .BarraSubPerfil {
            grid-column: 1 / -1;
            background-color: rgb(25, 25, 25);
            padding: 12px 20px;
            border-bottom: 1px solid #333;
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .GrupoPestanasPerfil {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .BtnPestanaPerfil {
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: bold;
            color: #cccccc;
            background-color: #262626;
            border: 1px solid #3d3d3d;
            transition: all 0.2s ease;
        }
        .BtnPestanaPerfil:hover {
            border-color: #ff4545;
            color: #ffffff;
        }
        .BtnPestanaPerfil.activa {
            background-color: #ff4545;
            border-color: #ff4545;
            color: #ffffff;
        }
        .Contenido {
            grid-column: 1 / -1;
        }
        .BtnVolver {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            line-height: 1;
        }
        .BtnVolver svg {
            display: block;
            transition: transform 0.2s ease;
        }
        .BtnVolver:hover svg {
            transform: translateX(-3px);
        }
    </style>
</head>
<body>
    <div class="ContenedorWeb">
        
        <!-- BARRA SUPERIOR -->
        <header class="BarraPrincipal">
            <div class="SeccionIzquierda">
                <a href="/projecta_final/TestPHP/phptest.php" class="BtnVolver">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>VOLVER</span>
                </a>
            </div>
            
            <div class="SeccionDerecha">
                <span style="color: #ff4545; font-weight: bold; font-size: 0.95rem;">
                    <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>
                </span>
                <a href="/projecta_final/TestPHP/logout.php">CERRAR SESIÓN</a>
            </div>
        </header>

        <!-- BARRA HORIZONTAL DE MI PERFIL CON BOTONES -->
        <section class="BarraSubPerfil">
            <h3 style="color: #ff4545; margin: 0; font-size: 1rem;">Mi Perfil</h3>
            <span style="color: #555;">|</span>
            
            <div class="GrupoPestanasPerfil">
                <a href="perfil.php?vista=favoritos" class="BtnPestanaPerfil <?php echo ($vista === 'favoritos') ? 'activa' : ''; ?>">
                    &#9733; Mis Juegos Favoritos
                </a>
                <a href="perfil.php?vista=publicados" class="BtnPestanaPerfil <?php echo ($vista === 'publicados') ? 'activa' : ''; ?>">
                    Juegos Publicados
                </a>
            </div>
        </section>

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
                                        foreach (explode(',', $juego['tags']) as $tag) {
                                            $tagLimpio = trim($tag);
                                            if ($tagLimpio !== "") {
                                                echo '<span class="Tag">' . htmlspecialchars($tagLimpio) . '</span> ';
                                            }
                                        }
                                    }
                                    ?>
                                </div>
                                <p class="DescripcionJuego"><?php echo htmlspecialchars($juego['descripcion_corta']); ?></p>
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
                    <p style="color: #b3b3b3; padding: 20px;">
                        <?php echo ($vista === 'publicados') 
                            ? 'Aún no has publicado ningún juego.' 
                            : 'Aún no tienes juegos guardados en favoritos.'; ?>
                    </p>
                <?php endif; ?>

            </div>
        </main>
    </div>

    <script src="/projecta_final/TestPHP/phptestjava.js?v=10"></script>
</body>
</html>
<?php if (isset($conn) && !$conn->connect_error) $conn->close(); ?>
