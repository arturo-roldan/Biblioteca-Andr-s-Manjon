<?php
include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM catalogo WHERE id = ?"; // Ajusta 'id' si tu columna se llama distinto
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$libro = $resultado->fetch_assoc();

if (!$libro) {
    die("Libro no encontrado.");
}

// Lógica de imagen
$foto = (!empty($libro['imagen'])) ? "img/" . $libro['imagen'] : "img/no_hay_imagen.jgp.jpg";
// Lógica de disponibilidad (Asumiendo que tienes una columna 'estado' o 'disponible')
$disponible = (isset($libro['disponible']) && $libro['disponible'] == 1) ? true : false; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $libro['titulo']; ?> - Detalle</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-visual-panel detail-visual">
        <img src="<?php echo $foto; ?>" alt="Portada" onerror="this.src='img/no_hay_imagen.jgp.jpg';">
        <div class="visual-text">
            <h2><?php echo $libro['categoria']; ?></h2>
        </div>
    </div>

    <div class="login-form-panel">
        <a href="index.php" class="back-to-catalog">← Volver al Catálogo</a>
        
        <div class="welcome-header">
            <h1><?php echo $libro['titulo']; ?></h1>
            <p>De: <strong><?php echo $libro['autor']; ?></strong></p>
        </div>

        <div class="book-info-list">
            <div class="info-item">
                <span>ISBN:</span>
                <strong><?php echo $libro['codigo_de_barra']; ?></strong>
            </div>
            <div class="info-item">
                <span>Categoría:</span>
                <strong><?php echo $libro['categoria']; ?></strong>
            </div>
            <div class="info-item">
                <span>Estado:</span>
                <strong class="<?php echo $disponible ? 'status-ok' : 'status-ko'; ?>">
                    <?php echo $disponible ? '✅ Disponible' : '❌ No disponible'; ?>
                </strong>
            </div>
        </div>

        <div style="margin-top: 30px;">
            <?php if($disponible): ?>
                <a href="solicitud.php?id=<?php echo $id; ?>" class="btn-loan-detail">Solicitar Préstamo</a>
            <?php else: ?>
                <button class="btn-loan-detail disabled" disabled>No disponible</button>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>