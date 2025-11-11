<?php
require_once 'includes/header.php';

// Asegurarse de que el usuario sea un artista
if (!isset($_SESSION['user_id']) || $_SESSION['tipo_usuario'] !== 'artista') {
    header("Location: " . BASE_URL . "index.php");
    exit();
}

$message = '';

// Obtener el ID del artista
$id_usuario = $_SESSION['user_id'];
$sql_artista = "SELECT id FROM artistas WHERE id_usuario = ?";
$stmt_artista = $conn->prepare($sql_artista);
$stmt_artista->bind_param("i", $id_usuario);
$stmt_artista->execute();
$result_artista = $stmt_artista->get_result();
$artista = $result_artista->fetch_assoc();
$id_artista = $artista['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_album'])) {
    $titulo = $_POST['titulo'];

    // Manejo de la subida de la portada
    $portada_url = '';
    if (isset($_FILES['portada']) && $_FILES['portada']['error'] == 0) {
        $target_dir = "img/";
        // Crear el directorio si no existe
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $target_file = $target_dir . basename($_FILES["portada"]["name"]);

        if (move_uploaded_file($_FILES["portada"]["tmp_name"], $target_file)) {
            $portada_url = $target_file;
        } else {
            $message = "Error al subir la portada.";
        }
    }

    if (!empty($titulo) && !empty($portada_url)) {
        $sql = "INSERT INTO albumes (id_artista, titulo, portada_url, fecha_lanzamiento) VALUES (?, ?, ?, CURDATE())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $id_artista, $titulo, $portada_url);

        if ($stmt->execute()) {
            $message = "Álbum creado exitosamente.";
        } else {
            $message = "Error al crear el álbum: " . $conn->error;
        }
        $stmt->close();
    } else {
        $message = "Por favor, completa todos los campos.";
    }
}
?>

<div class="form-container">
    <h2>Crear Nuevo Álbum</h2>

    <?php if (!empty($message)): ?>
        <p class="message" style="text-align: center; color: <?php echo strpos($message, 'exitosamente') !== false ? 'var(--color-primary)' : '#F44336'; ?>;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="<?php echo BASE_URL; ?>create_album.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="titulo">Título del Álbum</label>
            <input type="text" id="titulo" name="titulo" required>
        </div>
        <div class="form-group">
            <label for="portada">Portada del Álbum</label>
            <input type="file" id="portada" name="portada" accept="image/*" required>
        </div>
        <div class="form-group">
            <button type="submit" name="create_album">Crear Álbum</button>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
