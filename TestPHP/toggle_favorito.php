<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['status' => 'error', 'mensaje' => 'No has iniciado sesión']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['juego_id'])) {
    $host = "localhost";
    $usuario = "root";
    $password = "";
    $base_datos = "tienda_juego";

    $conn = new mysqli($host, $usuario, $password, $base_datos);
    if ($conn->connect_error) {
        echo json_encode(['status' => 'error', 'mensaje' => 'Error de conexión']);
        exit;
    }

    $usuario_id = (int)$_SESSION['usuario_id'];
    $juego_id = (int)$_POST['juego_id'];

    $check = $conn->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND juego_id = ?");
    $check->bind_param("ii", $usuario_id, $juego_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $del = $conn->prepare("DELETE FROM favoritos WHERE usuario_id = ? AND juego_id = ?");
        $del->bind_param("ii", $usuario_id, $juego_id);
        $del->execute();
        echo json_encode(['status' => 'ok', 'accion' => 'eliminado']);
    } else {
        $ins = $conn->prepare("INSERT INTO favoritos (usuario_id, juego_id) VALUES (?, ?)");
        $ins->bind_param("ii", $usuario_id, $juego_id);
        $ins->execute();
        echo json_encode(['status' => 'ok', 'accion' => 'agregado']);
    }

    $conn->close();
}
?>
