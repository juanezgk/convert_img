<!DOCTYPE html>
<html>
<head>
    <title>Conversión de Imagen a Blanco y Negro</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Conversión de Imagen a Blanco y Negro</h2>
        
        <form action="convert.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="image">Seleccione una imagen:</label>
                <input type="file" class="form-control-file" name="image" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Convertir</button>
        </form>
    </div>
</body>
</html>
