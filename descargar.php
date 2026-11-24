<?php
set_time_limit(0);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de juego no válido.");
}

$id = (int) $_GET['id'];

$conn = new mysqli("localhost", "root", "", "tienda_juego");
if ($conn->connect_error) {
    die("Error de conexión.");
}

$stmt = $conn->prepare("SELECT titulo, archivo_juego FROM juegos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($juego = $resultado->fetch_assoc()) {
    $rutaArchivo = $juego['archivo_juego'];

    if (file_exists($rutaArchivo)) {
        $nombreDescarga = preg_replace('/[^a-zA-Z0-9._-]/', '_', $juego['titulo']) . ".zip";

        while (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $nombreDescarga . '"');
        header('Content-Length: ' . filesize($rutaArchivo));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');

        $archivo = fopen($rutaArchivo, 'rb');
        while (!feof($archivo)) {
            echo fread($archivo, 8192);
            flush();
        }
        fclose($archivo);
        exit;
    } else {
        echo "El archivo no se encuentra en el servidor.";
    }
} else {
    echo "Juego no encontrado.";
}

$stmt->close();
$conn->close();
?>