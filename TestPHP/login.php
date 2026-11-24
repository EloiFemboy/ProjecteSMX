<?php
session_start();

// Decidimos a dónde irá tras iniciar sesión
$destino = (isset($_GET['redirigir']) && $_GET['redirigir'] === 'subir') 
    ? '/projecta_final/SubirJuegoPHP/phpsubirjuego.php' 
    : 'phptest.php';

// Si ya inició sesión, lo mandamos a su destino
if (isset($_SESSION['usuario_id'])) {
    header("Location: " . $destino);
    exit;
}

$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "tienda_juego";

$conn = new mysqli($host, $usuario, $password, $base_datos);
$mensaje = "";
$tipo_mensaje = "";
$pestana_activa = "login";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$conn->connect_error) {
    $accion = $_POST['accion'] ?? '';

    // ==========================================
    // A. PROCESAR REGISTRO (SIGN IN / UP)
    // ==========================================
    if ($accion === 'registro') {
        $pestana_activa = "registro";
        $nombre = trim($_POST['nombre_usuario'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $pass_plana = $_POST['password'] ?? '';

        if ($nombre === '' || $correo === '' || $pass_plana === '') {
            $mensaje = "Por favor, rellena todos los campos.";
            $tipo_mensaje = "error";
        } else {
            $stmtCheck = $conn->prepare("SELECT id FROM usuarios WHERE nombre_usuario = ? OR correo = ?");
            $stmtCheck->bind_param("ss", $nombre, $correo);
            $stmtCheck->execute();
            $stmtCheck->store_result();

            if ($stmtCheck->num_rows > 0) {
                $mensaje = "Ese nombre de usuario o correo ya está registrado.";
                $tipo_mensaje = "error";
            } else {
                $pass_hash = password_hash($pass_plana, PASSWORD_DEFAULT);
                $stmtInsert = $conn->prepare("INSERT INTO usuarios (nombre_usuario, correo, password) VALUES (?, ?, ?)");
                $stmtInsert->bind_param("sss", $nombre, $correo, $pass_hash);

                if ($stmtInsert->execute()) {
                    $_SESSION['usuario_id'] = $stmtInsert->insert_id;
                    $_SESSION['nombre_usuario'] = $nombre;
                    header("Location: " . $destino);
                    exit;
                } else {
                    $mensaje = "Error al crear la cuenta: " . $conn->error;
                    $tipo_mensaje = "error";
                }
                $stmtInsert->close();
            }
            $stmtCheck->close();
        }
    }

    // ==========================================
    // B. PROCESAR INICIO DE SESIÓN (LOG IN)
    // ==========================================
    if ($accion === 'login') {
        $pestana_activa = "login";
        $identificador = trim($_POST['identificador'] ?? '');
        $pass_plana = $_POST['password'] ?? '';

        $stmt = $conn->prepare("SELECT id, nombre_usuario, password FROM usuarios WHERE nombre_usuario = ? OR correo = ?");
        $stmt->bind_param("ss", $identificador, $identificador);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($user = $res->fetch_assoc()) {
            if (password_verify($pass_plana, $user['password'])) {
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['nombre_usuario'] = $user['nombre_usuario'];
                header("Location: " . $destino);
                exit;
            } else {
                $mensaje = "Contraseña incorrecta.";
                $tipo_mensaje = "error";
            }
        } else {
            $mensaje = "No existe ninguna cuenta con ese usuario o correo.";
            $tipo_mensaje = "error";
        }
        $stmt->close();
    }
}

if (!$conn->connect_error) {
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In/Sing In</title>
    <link rel="stylesheet" href="csslogin.css?v=2">
</head>
<body>
    <header class="barra-top">
        <a href="phptest.php">Logo y tal</a>
    </header>

    <div class="contenedor-auth">
        <div class="caja-auth">
            <?php if ($mensaje !== ""): ?>
                <div class="alerta <?php echo $tipo_mensaje; ?>">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <div class="pestanas">
                <button type="button" class="pestana-btn <?php echo $pestana_activa === 'login' ? 'activa' : ''; ?>" id="tabLogin">
                    LOG IN
                </button>
                <button type="button" class="pestana-btn <?php echo $pestana_activa === 'registro' ? 'activa' : ''; ?>" id="tabRegistro">
                    SIGN IN
                </button>
            </div>

            <!-- FORMULARIO DE INICIAR SESIÓN -->
            <form method="POST" class="formulario-auth <?php echo $pestana_activa === 'login' ? 'activo' : ''; ?>" id="formLogin">
                <input type="hidden" name="accion" value="login">
                <div class="campo">
                    <label>Usuario o Correo electrónico:</label>
                    <input type="text" name="identificador" required>
                </div>
                <div class="campo">
                    <label>Contraseña:</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-enviar">ENTRAR</button>
            </form>

            <!-- FORMULARIO DE REGISTRO -->
            <form method="POST" class="formulario-auth <?php echo $pestana_activa === 'registro' ? 'activo' : ''; ?>" id="formRegistro">
                <input type="hidden" name="accion" value="registro">
                <div class="campo">
                    <label>Nombre de usuario:</label>
                    <input type="text" name="nombre_usuario" maxlength="30" required>
                </div>
                <div class="campo">
                    <label>Correo electrónico:</label>
                    <input type="email" name="correo" required>
                </div>
                <div class="campo">
                    <label>Contraseña:</label>
                    <input type="password" name="password" minlength="4" required>
                </div>
                <button type="submit" class="btn-enviar">CREAR CUENTA</button>
            </form>
        </div>
    </div>

    <script src="jslogin.js?v=1"></script>
</body>
</html>
