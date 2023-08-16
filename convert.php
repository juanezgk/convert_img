<?php
if (isset($_POST['submit'])) {
    $image = $_FILES['image']['tmp_name'];

    // Cargar la imagen original
    $originalImage = imagecreatefromstring(file_get_contents($image));

    // Obtener dimensiones de la imagen
    $width = imagesx($originalImage);
    $height = imagesy($originalImage);

    // Crear una nueva imagen en blanco y negro
    $bwImage = imagecreatetruecolor($width, $height);

    // Convertir la imagen original a blanco y negro
    for ($x = 0; $x < $width; $x++) {
        for ($y = 0; $y < $height; $y++) {
            $rgb = imagecolorat($originalImage, $x, $y);
            $gray = (int)((($rgb >> 16) & 0xFF) * 0.299 + (($rgb >> 8) & 0xFF) * 0.587 + ($rgb & 0xFF) * 0.114);

            // Convertir el valor de gris en blanco o negro
            if ($gray < 70) { //128
                $bwColor = imagecolorallocate($bwImage, 0, 0, 0); // Negro
            } else {
                $bwColor = imagecolorallocate($bwImage, 255, 255, 255); // Blanco
            }

            imagesetpixel($bwImage, $x, $y, $bwColor);
        }
    }

    // Redimensionar la imagen en blanco y negro a un ancho de 300px
    $bwImageResized = imagescale($bwImage, 300);

    // Definir nombres de archivo
    $originalFilename = $_FILES['image']['name'];
    $bwFilename = "bw_" . $originalFilename;

    // Rutas para guardar las imágenes
    $originalImagePath = "original_images/" . $originalFilename;
    $bwImagePath = "bw_images/" . $bwFilename;

    // Guardar la imagen original y la imagen en blanco y negro redimensionada
    move_uploaded_file($image, $originalImagePath);
    imagepng($bwImageResized, $bwImagePath); // Usamos imagepng para mantener la calidad de la imagen

    // Liberar memoria
    imagedestroy($originalImage);
    imagedestroy($bwImage);
    imagedestroy($bwImageResized);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resultado de la Conversión</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Resultado de la Conversión</h2>

    <?php if (isset($_POST['submit'])): ?>
        <div class="row">
            <div class="col-md-6">
                <h4>Imagen Original</h4>
                <img src="<?= $originalImagePath ?>" class="img-fluid" alt="Imagen Original">
            </div>
            <div class="col-md-6">
                <h4>Imagen en Blanco y Negro</h4>
                <img src="<?= $bwImagePath ?>" class="img-fluid" alt="Imagen en Blanco y Negro" width="300">
            </div>
        </div>
    <?php endif; ?>

    <a href="index.php" class="btn btn-primary mt-3">Volver</a>
</div>
</body>
</html>
