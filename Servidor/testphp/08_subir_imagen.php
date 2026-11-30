<?php
// Lectura https://norfipc.com/inf/como-subir-fotos-imagenes-servidor-web.php
// Manual https://www.php.net/manual/es/features.file-upload.post-method.php
// Manual https://www.php.net/manual/es/features.file-upload.errors.php
// Manual https://www.php.net/manual/es/function.finfo-file.php
// Manual https://www.php.net/manual/es/function.move-uploaded-file.php

// Sigue el campo name="imagen" del formulario hasta $_FILES['imagen'].
// Orden de comprobación: error de subida, tamaño, archivo temporal y MIME.

const LIMITE_BYTES = 2 * 1024 * 1024; // 2 MiB = 2 097 152 bytes.
const TIPOS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];

$carpeta = dirname(__DIR__) . '/chuleta-php-ide-imagenes'; // Fuera de la carpeta de las fichas.

function guardarImagen(array $archivo, string $carpeta): string
{
    // name y type los aporta el navegador. Usamos error, size y tmp_name.
    $error = $archivo['error'] ?? null;
    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException(match ($error) {
            UPLOAD_ERR_NO_FILE => 'Selecciona una imagen.',
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'El archivo supera el límite de subida.',
            UPLOAD_ERR_PARTIAL => 'El archivo solo se recibió en parte.',
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_EXTENSION =>
                'El servidor no pudo recibir el archivo.',
            default => 'Falta el archivo. Comprueba multipart/form-data y los límites de php.ini.',
        });
    }

    $bytes = $archivo['size'];
    if ($bytes < 1 || $bytes > LIMITE_BYTES) {
        throw new RuntimeException('La imagen debe ocupar entre 1 byte y 2 MiB.');
    }

    $temporal = $archivo['tmp_name'];
    if (!is_uploaded_file($temporal)) {
        throw new RuntimeException('No se recibió un archivo válido.');
    }
    if (!class_exists(finfo::class)) {
        throw new RuntimeException('Activa la extensión Fileinfo de PHP.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporal);
    $extension = TIPOS[$mime] ?? null;
    if ($extension === null) {
        throw new RuntimeException('Selecciona una imagen JPEG, PNG o GIF.');
    }

    if (!is_dir($carpeta) && !@mkdir($carpeta, 0700, true) && !is_dir($carpeta)) {
        throw new RuntimeException('No se pudo crear la carpeta de destino.');
    }
    // Nombre propio y extensión de la lista permitida. Evita usar el nombre del cliente.
    $nombre = bin2hex(random_bytes(16)) . '.' . $extension;
    // move_uploaded_file verifica que el origen sea un archivo subido por HTTP POST.
    if (!@move_uploaded_file($temporal, $carpeta . '/' . $nombre)) {
        throw new RuntimeException('No se pudo guardar la imagen.');
    }
    return $nombre;
}

// Vista previa. Solo se aceptan nombres con el formato generado arriba.
if (isset($_GET['ver'])) {
    $nombre = $_GET['ver'];
    if (!is_string($nombre) || preg_match('/\A[0-9a-f]{32}\.(jpg|png|gif)\z/', $nombre) !== 1) {
        http_response_code(404);
        exit('Imagen no encontrada.');
    }
    $ruta = $carpeta . '/' . $nombre;
    if (!is_file($ruta) || !is_readable($ruta)) {
        http_response_code(404);
        exit('Imagen no encontrada.');
    }
    $mime = array_search(pathinfo($nombre, PATHINFO_EXTENSION), TIPOS, true);
    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');
    readfile($ruta);
    exit;
}

$imagen = null;
$mensaje = null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    try {
        $imagen = guardarImagen($_FILES['imagen'] ?? [], $carpeta);
    } catch (RuntimeException $error) {
        $mensaje = $error->getMessage();
    }
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Subir una imagen</title>
<h1>Subir una imagen</h1>
<p>JPEG, PNG o GIF. Límite de este ejemplo de 2 MiB.</p>
<?php if ($mensaje !== null): ?>
    <p><?= htmlspecialchars($mensaje, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
<?php endif; ?>
<?php if ($imagen !== null): ?>
    <p>Imagen guardada como <code><?= $imagen ?></code>.</p>
    <p><img src="?ver=<?= $imagen ?>" alt="Imagen subida" style="max-width: min(100%, 480px); height: auto"></p>
<?php endif; ?>
<form method="post" enctype="multipart/form-data" action="08_subir_imagen.php">
    <!-- MAX_FILE_SIZE va antes del campo file. El script comprueba el límite en el servidor. -->
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= LIMITE_BYTES ?>">
    <label>Imagen <input type="file" name="imagen" accept="image/jpeg,image/png,image/gif" required></label>
    <button type="submit">Subir</button>
</form>
<p>Si una petición supera <code>post_max_size</code>, PHP puede dejar vacíos <code>$_POST</code> y <code>$_FILES</code>.
    Revisa también <code>file_uploads</code> y <code>upload_max_filesize</code>.</p>
</html>
