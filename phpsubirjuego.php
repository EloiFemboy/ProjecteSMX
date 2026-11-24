<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    echo "<script>
        alert('Acceso denegado: tienes que iniciar sesión para subir un juego.');
        window.location.href = '/projecta_final/TestPHP/login.php?redirigir=subir';
    </script>";
    exit;
}

$mensaje = "";

// Función auxiliar para subir archivos validando extensión y creando la carpeta si no existe
function subirArchivo($inputName, $obligatorio = false, $extensionesPermitidas = []) {
    if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
        $nombreOriginal = basename($_FILES[$inputName]['name']);
        $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

        if (!empty($extensionesPermitidas) && !in_array($extension, $extensionesPermitidas)) {
            return false;
        }

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        $nombreLimpio = preg_replace('/[^a-zA-Z0-9._-]/', '_', $nombreOriginal);
        $nombreGuardado = time() . "_" . uniqid() . "_" . $nombreLimpio;
        $rutaDestino = "uploads/" . $nombreGuardado;

        if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaDestino)) {
            return $rutaDestino;
        }
    }
    return $obligatorio ? false : null;
}

// Busca index.html dentro de la carpeta descomprimida (incluso si venía dentro de una subcarpeta en el ZIP)
function buscarIndexHtml($carpeta) {
    if (file_exists($carpeta . "/index.html")) {
        return $carpeta . "/index.html";
    }
    $subcarpetas = glob($carpeta . "/*", GLOB_ONLYDIR);
    foreach ($subcarpetas as $sub) {
        if (file_exists($sub . "/index.html")) {
            return $sub . "/index.html";
        }
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_FILES) && empty($_POST) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
        $mensaje = "<p class='info error'>Error: El archivo ZIP supera el tamaño máximo permitido por el servidor (" . ini_get('post_max_size') . ").</p>";
    } elseif (isset($_FILES['archivo_juego'])) {
        $host = "localhost";
        $usuario = "root";
        $password = "";
        $base_datos = "tienda_juego";

        $conn = new mysqli($host, $usuario, $password, $base_datos);

        if ($conn->connect_error) {
            $mensaje = "<p class='info error'>Error de conexión: " . $conn->connect_error . "</p>";
        } else {
            $titulo = $_POST['titulo'] ?? '';
            $desc_corta = $_POST['descripcion_corta'] ?? '';
            $desc_larga = $_POST['descripcion_larga'] ?? '';

            // Lógica del Precio
            $tipo_precio = $_POST['tipo_precio'] ?? 'gratis';
            if ($tipo_precio === 'pago' && !empty($_POST['precio_valor'])) {
                $valorLimpio = str_replace('€', '', trim($_POST['precio_valor']));
                $precio = $valorLimpio . "€";
            } else {
                $precio = "Free";
            }

            // Lógica de Plataforma: PC o WEB
            $plataforma = (!empty($_POST['plataforma']) && $_POST['plataforma'] === 'WEB') ? 'WEB' : 'PC';

            // Lógica de Tags (máximo 2)
            $tags_permitidos = ['#Acción', '#Aventura', '#Fantasía', '#Terror', '#Puzzle', '#Retro', '#Estrategia', '#Plataformas', '#Sci-Fi'];
            $tags_recibidos = $_POST['tags'] ?? [];
            if (!is_array($tags_recibidos)) {
                $tags_recibidos = [];
            }
            $tags_validos = array_values(array_intersect($tags_recibidos, $tags_permitidos));
            $tags_limitados = array_slice($tags_validos, 0, 2);
            $tags = implode(', ', $tags_limitados);

            // Subida de archivos (ambos aceptan .zip)
            $rutaJuego = subirArchivo('archivo_juego', true, ['zip']);
            $rutaPortada = subirArchivo('imagen_portada', true, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
            $rutaExtra1 = subirArchivo('imagen_extra1', false, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
            $rutaExtra2 = subirArchivo('imagen_extra2', false, ['jpg', 'jpeg', 'png', 'webp', 'gif']);

            $errorWeb = false;

            // Si es plataforma WEB, descomprimir el ZIP de Godot y localizar index.html
            if ($rutaJuego && $plataforma === 'WEB') {
                if (!class_exists('ZipArchive')) {
                    $mensaje = "<p class='info error'>Error: Activa 'extension=zip' en el php.ini de XAMPP y reinicia Apache.</p>";
                    $errorWeb = true;
                } else {
                    $zip = new ZipArchive;
                    if ($zip->open($rutaJuego) === TRUE) {
                        $carpetaWeb = "uploads/web_" . time() . "_" . uniqid();
                        mkdir($carpetaWeb, 0777, true);
                        $zip->extractTo($carpetaWeb);
                        $zip->close();

                        // Borramos el .zip temporal para no duplicar espacio en disco
                        @unlink($rutaJuego);

                        $rutaIndex = buscarIndexHtml($carpetaWeb);
                        if ($rutaIndex) {
                            $rutaJuego = $rutaIndex;
                        } else {
                            $mensaje = "<p class='info error'>Error: El archivo .zip WEB debe contener un archivo 'index.html' (exportado desde Godot como index.html).</p>";
                            $errorWeb = true;
                        }
                    } else {
                        $mensaje = "<p class='info error'>Error: No se pudo abrir o descomprimir el archivo .zip.</p>";
                        $errorWeb = true;
                    }
                }
            }

            if (!$errorWeb) {
                if ($rutaJuego && $rutaPortada) {
                    $autor = $_SESSION['nombre_usuario'] ?? 'Anónimo';
                    $stmt = $conn->prepare("INSERT INTO juegos (titulo, descripcion_corta, descripcion_larga, precio, plataforma, tags, archivo_juego, imagen_portada, imagen_extra1, imagen_extra2, autor) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssssssssss", $titulo, $desc_corta, $desc_larga, $precio, $plataforma, $tags, $rutaJuego, $rutaPortada, $rutaExtra1, $rutaExtra2, $autor);

                    if ($stmt->execute()) {
                        $mensaje = "<p class='info exito'>¡Juego publicado correctamente! <a href='/projecta_final/TestPHP/phptest.php' style='color:#2ecc71; font-weight:bold;'>Ver en la tienda</a></p>";
                    } else {
                        $mensaje = "<p class='info error'>Error al guardar en la base de datos: " . $conn->error . "</p>";
                    }
                    $stmt->close();
                } else {
                    $codigoError = $_FILES['archivo_juego']['error'] ?? -1;
                    if ($codigoError === UPLOAD_ERR_INI_SIZE || $codigoError === UPLOAD_ERR_FORM_SIZE) {
                        $mensaje = "<p class='info error'>Error: El archivo ZIP supera el límite permitido en php.ini (" . ini_get('upload_max_filesize') . ").</p>";
                    } else {
                        $mensaje = "<p class='info error'>Error: Asegúrate de subir un archivo .zip válido y una imagen de portada (JPG, PNG o WEBP).</p>";
                    }
                }
            }
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Juego</title>
    <link rel="stylesheet" href="phpcssjogosubir.css?v=7">
</head>
<body>
    <div class="ContenedorWeb">
        <header class="BarraPrincipal">
            <div class="SeccionIzquierda">
                <a href="/projecta_final/TestPHP/phptest.php">LOGO Y TAL</a>
                <a href="phpsubirjuego.php">SUBIR JUEGO</a>
            </div>
            <div class="SeccionDerecha">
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

        <main class="Contenido">
            <?php echo $mensaje; ?>
            <form action="" method="POST" enctype="multipart/form-data" class="bloque-formulario-dos-columnas">
                <div class="columna-izquierda">
                    
                    <div class="campo-grupo">
                        <label class="label-titulo">Título:</label>
                        <input type="text" name="titulo" class="contador-input" maxlength="20" required>
                        <div class="info">Caracteres: 0 / 20</div>
                    </div>

                    <div class="campo-grupo">
                        <label class="label-titulo">Descripción Corta:</label>
                        <textarea name="descripcion_corta" class="contador-input" maxlength="62" required></textarea>
                        <div class="info">Caracteres: 0 / 62</div>
                    </div>

                    <div class="campo-grupo">
                        <label class="label-titulo">Descripción Larga:</label>
                        <textarea name="descripcion_larga" class="contador-input desc-alta" maxlength="300" required></textarea>
                        <div class="info">Caracteres: 0 / 300</div>
                    </div>

                    <!-- SELECTOR DE PRECIO CON BOTONES -->
                    <div class="campo-grupo">
                        <label class="label-titulo">Precio:</label>
                        <div class="grupo-botones-opcion">
                            <input type="radio" id="precio-gratis" name="tipo_precio" value="gratis" class="radio-oculto" checked>
                            <label for="precio-gratis" class="btn-opcion">FREE</label>

                            <input type="radio" id="precio-pago" name="tipo_precio" value="pago" class="radio-oculto">
                            <label for="precio-pago" class="btn-opcion">DE PAGO</label>
                        </div>

                        <div id="contenedor-input-precio" class="contenedor-precio-euro" style="display: none;">
                            <input type="number" step="0.01" min="0.01" id="input-precio-valor" name="precio_valor" class="contador-input input-sin-borde" placeholder="4.49">
                            <span class="simbolo-euro">€</span>
                        </div>
                    </div>

                    <!-- SELECTOR DE PLATAFORMA CON BOTONES -->
                    <div class="campo-grupo">
                        <label class="label-titulo">Plataforma:</label>
                        <div class="grupo-botones-opcion">
                            <input type="radio" id="plat-pc" name="plataforma" value="PC" class="radio-oculto" checked>
                            <label for="plat-pc" class="btn-opcion">PC</label>

                            <input type="radio" id="plat-web" name="plataforma" value="WEB" class="radio-oculto">
                            <label for="plat-web" class="btn-opcion">WEB</label>
                        </div>
                        <div class="info">En "PC" se suben archivs.ZIP; en "WEB" sube un .HTML o un .ZIP con la exportación Web de Unity/Godot (incluyendo index.html)</div>
                    </div>

                    <!-- TAGS LIMITADOS A MÁXIMO 2 -->
                    <div class="campo-grupo">
                        <label class="label-titulo">Tags (elige hasta 2 Tags):</label>
                        <div class="grupo-tags" id="grupo-tags">
                            <input type="checkbox" id="tag-accion" name="tags[]" value="#Acción" class="radio-oculto">
                            <label for="tag-accion" class="btn-tag">#Acción</label>

                            <input type="checkbox" id="tag-aventura" name="tags[]" value="#Aventura" class="radio-oculto">
                            <label for="tag-aventura" class="btn-tag">#Aventura</label>

                            <input type="checkbox" id="tag-fantasia" name="tags[]" value="#Fantasía" class="radio-oculto">
                            <label for="tag-fantasia" class="btn-tag">#Fantasía</label>

                            <input type="checkbox" id="tag-terror" name="tags[]" value="#Terror" class="radio-oculto">
                            <label for="tag-terror" class="btn-tag">#Terror</label>

                            <input type="checkbox" id="tag-puzzle" name="tags[]" value="#Puzzle" class="radio-oculto">
                            <label for="tag-puzzle" class="btn-tag">#Puzzle</label>

                            <input type="checkbox" id="tag-retro" name="tags[]" value="#Retro" class="radio-oculto">
                            <label for="tag-retro" class="btn-tag">#Retro</label>
                                
                            <input type="checkbox" id="tag-estrategia" name="tags[]" value="#Estrategia" class="radio-oculto">
                            <label for="tag-estrategia" class="btn-tag">#Estrategia</label>
                            
                            <input type="checkbox" id="tag-plataformas" name="tags[]" value="#Plataformas" class="radio-oculto">
                            <label for="tag-plataformas" class="btn-tag">#Plataformas</label>

                            <input type="checkbox" id="tag-scifi" name="tags[]" value="#Sci-Fi" class="radio-oculto">
                            <label for="tag-scifi" class="btn-tag">#Sci-Fi</label>
                        </div>
                        <div id="info-tags" class="info">Tags: 0 / 2</div>
                    </div>

                    <div class="campo-grupo">
                        <label class="label-titulo" id="label-archivo-juego">Subir Archivo del Juego PC:</label>
                        <input type="file" id="archivo_juego" name="archivo_juego" accept=".zip,application/zip" class="input-archivo" required>
                        <div id="info-zip" class="info">Solo archivos .zip (para descargar en PC)</div>
                    </div>

                    <button type="submit" class="btn-subir-juego">Publicar Juego</button>
                </div>

                <!-- COLUMNA DERECHA CON ZONAS DROP DE IMÁGENES -->
                <div class="columna-derecha">
                    <div class="campo-grupo">
                        <label class="label-titulo">Imagen de Portada:</label>
                        <div class="zona-drop-imagen">
                            <input type="file" id="imagen_portada" name="imagen_portada" accept="image/*" class="input-oculto" required>
                            <label for="imagen_portada" class="label-subir-img">Seleccionar Imagen</label>
                        </div>
                    </div>

                    <div class="campo-grupo">
                        <label class="label-titulo">Imágenes Adicionales (Máx. 2):</label>
                        <div style="display: flex; gap: 10px;">
                            <div class="zona-drop-imagen-min">
                                <input type="file" id="imagen_extra1" name="imagen_extra1" accept="image/*" class="input-oculto">
                                <label for="imagen_extra1" class="label-subir-img-min">Imagen Extra 1</label>
                            </div>
                            <div class="zona-drop-imagen-min">
                                <input type="file" id="imagen_extra2" name="imagen_extra2" accept="image/*" class="input-oculto">
                                <label for="imagen_extra2" class="label-subir-img-min">Imagen Extra 2</label>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>
    <script src="phpJavaSubirJogo.js?v=8"></script>
</body>
</html>