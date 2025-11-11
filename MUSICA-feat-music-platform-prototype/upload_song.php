<?php
require_once 'includes/header.php';

// Asegurarse de que el usuario sea un artista
if (!isset($_SESSION['user_id']) || $_SESSION['tipo_usuario'] !== 'artista') {
    header("Location: " . BASE_URL . "index.php");
    exit();
}

$message = '';

// Obtener el ID del artista y sus álbumes
$id_usuario = $_SESSION['user_id'];
$sql_artista = "SELECT id FROM artistas WHERE id_usuario = ?";
$stmt_artista = $conn->prepare($sql_artista);
$stmt_artista->bind_param("i", $id_usuario);
$stmt_artista->execute();
$result_artista = $stmt_artista->get_result();
$artista = $result_artista->fetch_assoc();
$id_artista = $artista['id'];

// Obtener los álbumes del artista
$sql_albums = "SELECT id, titulo FROM albumes WHERE id_artista = ?";
$stmt_albums = $conn->prepare($sql_albums);
$stmt_albums->bind_param("i", $id_artista);
$stmt_albums->execute();
$result_albums = $stmt_albums->get_result();
$albums = $result_albums->fetch_all(MYSQLI_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upload_song'])) {
    $titulo = $_POST['titulo'];
    $id_album = $_POST['id_album'];

    // Manejo de la subida de archivos
    $archivo_mp3_url = '';
    $portada_url = '';

    // Subir archivo MP3
    if (isset($_FILES['archivo_mp3']) && $_FILES['archivo_mp3']['error'] == 0) {
        $target_dir_audio = "audio/";
        if (!is_dir($target_dir_audio)) mkdir($target_dir_audio, 0755, true);
        $target_file_audio = $target_dir_audio . basename($_FILES["archivo_mp3"]["name"]);
        if (move_uploaded_file($_FILES["archivo_mp3"]["tmp_name"], $target_file_audio)) {
            $archivo_mp3_url = $target_file_audio;
        } else {
            $message = "Error al subir el archivo de audio.";
        }
    }

    // Subir portada de la canción
    if (isset($_FILES['portada']) && $_FILES['portada']['error'] == 0) {
        $target_dir_img = "img/";
        if (!is_dir($target_dir_img)) mkdir($target_dir_img, 0755, true);
        $target_file_img = $target_dir_img . basename($_FILES["portada"]["name"]);
        if (move_uploaded_file($_FILES["portada"]["tmp_name"], $target_file_img)) {
            $portada_url = $target_file_img;
        } else {
            $message = "Error al subir la portada de la canción.";
        }
    }

    if (!empty($titulo) && !empty($id_album) && !empty($archivo_mp3_url) && !empty($portada_url)) {
        $sql = "INSERT INTO canciones (id_album, id_artista, titulo, archivo_mp3, portada_url) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $id_album, $id_artista, $titulo, $archivo_mp3_url, $portada_url);

        if ($stmt->execute()) {
            $message = "Canción subida exitosamente.";
        } else {
            $message = "Error al subir la canción: " . $conn->error;
        }
        $stmt->close();
    } else {
        $message = "Por favor, completa todos los campos y sube los archivos necesarios.";
    }
}
?>

<div class="form-container">
    <h2>Subir Nueva Canción</h2>

    <?php if (!empty($message)): ?>
        <p class="message" style="text-align: center; color: <?php echo strpos($message, 'exitosamente') !== false ? 'var(--color-primary)' : '#F44336'; ?>;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="<?php echo BASE_URL; ?>upload_song.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="titulo">Título de la Canción</label>
            <input type="text" id="titulo" name="titulo" required>
        </div>
        <div class="form-group">
            <label for="id_album">Álbum</label>
            <select id="id_album" name="id_album" required>
                <option value="">Selecciona un álbum</option>
                <?php foreach ($albums as $album): ?>
                    <option value="<?php echo $album['id']; ?>"><?php echo htmlspecialchars($album['titulo']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="archivo_mp3">Archivo MP3</label>
            <input type="file" id="archivo_mp3" name="archivo_mp3" accept="audio/mpeg" required>
        </div>
        <div class="form-group">
            <label for="portada">Portada de la Canción</label>
            <input type="file" id="portada" name="portada" accept="image/*" required>
        </div>
        <div class="form-group">
            <button type="submit" name="upload_song">Subir Canción</button>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
