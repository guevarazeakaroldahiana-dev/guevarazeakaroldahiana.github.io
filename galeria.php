<?php
$fotos = glob("fotos/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Foticos</title>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
.galeria {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 10px;
    padding: 20px;
}

.galeria img {
    width: 100%;
    height: 150px; /* 🔹 altura fija */
    border-radius: 10px;
    object-fit: cover; /* 🔹 recorta sin deformar */
    transition: transform 0.3s;
}

.galeria img:hover {
    transform: scale(1.05);
}

.container {
    max-width: 900px;
    margin: auto;
    text-align: center;
}

h1 {
    color: #ff4d88;
}

.galeria-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 8px 15px;
    background-color: #ff4d88;
    color: white;
    border-radius: 5px;
    text-decoration: none;
    transition: background 0.3s;
}

.galeria-btn:hover {
    background-color: #e63e78;
}
</style>
</head>
<body>
<div class="container">
    <h1>Te amo ❤️</h1>
    <div class="galeria">
        <?php foreach($fotos as $foto): ?>
            <img src="<?php echo $foto; ?>" alt="Foto">
        <?php endforeach; ?>
    </div>
    <a href="index.php" class="galeria-btn">⬅ Volver</a>
</div>
</body>
</html>
