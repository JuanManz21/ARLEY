<?php
require_once 'includes/header.php';
?>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>css/admin.css">
<?php

// Verificar si el usuario es administrador
if (!isset($_SESSION['user_id']) || $_SESSION['tipo_usuario'] !== 'admin') {
    // Si no es admin, redirigir al inicio
    header("Location: " . BASE_URL . "index.php");
    exit();
}

// Lógica para eliminar usuarios, canciones o álbumes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_user'])) {
        $id_usuario = $_POST['id_usuario'];
        // Evitar que el admin se elimine a sí mismo
        if ($id_usuario != $_SESSION['user_id']) {
            $sql = "DELETE FROM usuarios WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id_usuario);
            $stmt->execute();
        }
    } elseif (isset($_POST['delete_song'])) {
        $id_cancion = $_POST['id_cancion'];
        $sql = "DELETE FROM canciones WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_cancion);
        $stmt->execute();
    } elseif (isset($_POST['delete_album'])) {
        $id_album = $_POST['id_album'];
        $sql = "DELETE FROM albumes WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_album);
        $stmt->execute();
    }
}

// Obtener todos los usuarios
$sql_users = "SELECT id, nombre_usuario, email, tipo_usuario FROM usuarios";
$result_users = $conn->query($sql_users);

// Obtener las últimas canciones
$sql_songs = "SELECT c.id, c.titulo, a.nombre_artista FROM canciones c JOIN artistas a ON c.id_artista = a.id ORDER BY c.id DESC LIMIT 10";
$result_songs = $conn->query($sql_songs);

// Obtener los últimos álbumes
$sql_albums = "SELECT al.id, al.titulo, ar.nombre_artista FROM albumes al JOIN artistas ar ON al.id_artista = ar.id ORDER BY al.id DESC LIMIT 10";
$result_albums = $conn->query($sql_albums);
?>

<div class="admin-panel">
    <h2>Panel de Administración</h2>

    <!-- Sección de Usuarios -->
    <div class="admin-section">
        <h3>Usuarios Registrados</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de Usuario</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $result_users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['nombre_usuario']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['tipo_usuario']); ?></td>
                        <td>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar a este usuario?');">
                                    <input type="hidden" name="id_usuario" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user">Eliminar</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Sección de Canciones -->
    <div class="admin-section">
        <h3>Últimas Canciones</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Artista</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($song = $result_songs->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $song['id']; ?></td>
                        <td><?php echo htmlspecialchars($song['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($song['nombre_artista']); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta canción?');">
                                <input type="hidden" name="id_cancion" value="<?php echo $song['id']; ?>">
                                <button type="submit" name="delete_song">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Sección de Álbumes -->
    <div class="admin-section">
        <h3>Últimos Álbumes</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Artista</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($album = $result_albums->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $album['id']; ?></td>
                        <td><?php echo htmlspecialchars($album['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($album['nombre_artista']); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar este álbum?');">
                                <input type="hidden" name="id_album" value="<?php echo $album['id']; ?>">
                                <button type="submit" name="delete_album">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
