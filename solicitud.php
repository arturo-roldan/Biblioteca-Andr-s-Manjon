<?php
session_start();
include 'conexion.php';

$mensaje = '';

// Si no hay sesión iniciada, redirigir a iniciar sesión
if (!isset($_SESSION['nombre'])) {
    header("Location: sesion.php?return_to=solicitud.php");
    exit();
}

// API AJAX para buscar libros
if (isset($_GET['buscar_libro'])) {
    $titulo = trim($_GET['buscar_libro']);
    $sql_libro = "SELECT id, titulo, autor, isbn, portada FROM catalogo WHERE LOWER(titulo) LIKE LOWER(?) LIMIT 10";
    $stmt = $conn->prepare($sql_libro);
    $busqueda = "%$titulo%";
    $stmt->bind_param("s", $busqueda);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $libros = [];
    while ($row = $result->fetch_assoc()) {
        $libros[] = $row;
    }
    $stmt->close();
    
    header('Content-Type: application/json');
    echo json_encode($libros);
    exit();
}

// Procesar la solicitud cuando se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alumno = $_SESSION['usuario_id'];
    $id_libro = intval($_POST['id_libro']);
    $numero_carnet = trim($_POST['numero_carnet']);
    $notas = trim($_POST['notas'] ?? '');
    
    // Verificar que el libro existe
    $sql_libro = "SELECT id FROM catalogo WHERE id = ?";
    $stmt = $conn->prepare($sql_libro);
    $stmt->bind_param("i", $id_libro);
    $stmt->execute();
    $result_libro = $stmt->get_result();
    
    if ($result_libro->num_rows > 0) {
        // Calcular fecha de devolución (15 días desde hoy)
        $fecha_devolucion = date('Y-m-d', strtotime('+15 days'));
        
        // Insertar la solicitud de préstamo con estado 'pendiente'
        $sql_insert = "INSERT INTO prestamos (id_alumno, id_libro, fecha, estado, estado_prestamo, fecha_entrega_esperada) VALUES (?, ?, NOW(), 'pendiente', 'pendiente', ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("iis", $id_alumno, $id_libro, $fecha_devolucion);
        
        if ($stmt_insert->execute()) {
            $mensaje = '<div class="alert-success">✓ Solicitud enviada exitosamente. El administrador la revisará pronto.</div>';
        } else {
            $mensaje = '<div class="alert-error">✗ Error al guardar la solicitud: ' . $conn->error . '</div>';
        }
        $stmt_insert->close();
    } else {
        $mensaje = '<div class="alert-error">✗ Error: el libro no existe.</div>';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Préstamo - CEIP Andrés Manjón</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-visual-panel" id="libro-portada">
        <img id="portada-imagen" src="https://images.unsplash.com/photo-1507842072343-583f20270319?q=80&w=800" alt="Préstamo de Libros" style="object-fit: cover; width: 100%; height: 100%;">
        <div class="visual-text">
            <h1>📚 Solicita tu Libro</h1>
            <p>CEIP Andrés Manjón</p>
        </div>
    </div>

    <div class="login-form-panel" style="max-width: 600px; margin: 0 auto; display: flex; flex-direction: column;">
        <a href="index.php" class="back-to-catalog">← Volver al Catálogo</a>

        <div class="welcome-header" style="text-align: center;">
            <h2>Solicitud de Préstamo</h2>
            <p>Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?>. Completa el formulario.</p>
        </div>

        <?php if (!empty($mensaje)) echo $mensaje; ?>

        <form method="POST" class="form-login" style="width: 100%;">
            <input type="hidden" name="id_libro" id="id_libro" required>

            <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px; width: 100%; box-sizing: border-box;">
                <h3 style="margin-top: 0; text-align: center;">Datos del Alumno</h3>
                
                <div class="input-box">
                    <label>NOMBRE COMPLETO</label>
                    <input type="text" value="<?php echo htmlspecialchars($_SESSION['nombre']); ?>" readonly style="background-color: #f5f5f5; width: 100%; box-sizing: border-box;">
                </div>

                <div class="input-box">
                    <label>NÚMERO DE CARNET</label>
                    <input type="text" name="numero_carnet" placeholder="Ej: 12345ABC" required style="width: 100%; box-sizing: border-box;">
                </div>
            </div>

            <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px; width: 100%; box-sizing: border-box;">
                <h3 style="margin-top: 0; text-align: center;">Solicitud de Préstamo</h3>
                
                <div class="input-box">
                    <label>BUSCAR LIBRO</label>
                    <input type="text" id="buscar_libro_input" placeholder="Escribe el nombre del libro..." autocomplete="off" style="width: 100%; box-sizing: border-box;">
                    <div id="sugerencias-libros" style="display: none; max-height: 200px; overflow-y: auto; border: 1px solid #ddd; border-radius: 5px; margin-top: 5px; background: white; width: 100%; box-sizing: border-box;"></div>
                </div>

                <div class="input-box">
                    <label>NOMBRE DEL LIBRO</label>
                    <input type="text" id="nombre_libro" placeholder="Selecciona un libro de la búsqueda..." readonly style="background-color: #f5f5f5; width: 100%; box-sizing: border-box;">
                </div>

                <div class="input-box">
                    <label>AUTOR</label>
                    <input type="text" id="autor_libro" placeholder="Autor del libro..." readonly style="background-color: #f5f5f5; width: 100%; box-sizing: border-box;">
                </div>

                <div class="input-box">
                    <label>ISBN</label>
                    <input type="text" id="isbn_libro" placeholder="ISBN del libro..." readonly style="background-color: #f5f5f5; width: 100%; box-sizing: border-box;">
                </div>

                <div class="input-box">
                    <label>FECHA DE DEVOLUCIÓN (15 días automáticos)</label>
                    <input type="date" id="fecha_devolucion" readonly style="background-color: #f5f5f5; width: 100%; box-sizing: border-box;">
                </div>

                <div class="input-box">
                    <label>¿POR QUÉ PRESTAS ESTE LIBRO? (OPCIONAL)</label>
                    <textarea name="notas" placeholder="Cuéntanos por qué necesitas este libro..." rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit; box-sizing: border-box;"></textarea>
                </div>
            </div>

            <button type="submit" class="submit-button" id="btn-enviar" disabled style="width: 100%;">ENVIAR SOLICITUD ✓</button>
        </form>

        <script>
        // Calcular fecha de devolución (15 días)
        window.addEventListener('load', function() {
            const fechaActual = new Date();
            const fechaDevolucion = new Date(fechaActual.getTime() + (15 * 24 * 60 * 60 * 1000));
            const year = fechaDevolucion.getFullYear();
            const month = String(fechaDevolucion.getMonth() + 1).padStart(2, '0');
            const day = String(fechaDevolucion.getDate()).padStart(2, '0');
            document.getElementById('fecha_devolucion').value = `${year}-${month}-${day}`;
        });
        </script>

        <div class="register-section">
            <p><a href="logout.php">Cerrar Sesión</a></p>
        </div>

        <div class="school-footer-logos">
            <img src="img/gobierno-aragon.png" alt="Aragón" onerror="this.style.display='none'">
            <img src="img/logo-colegio.png" alt="Colegio" onerror="this.style.display='none'">
        </div>
    </div>
</div>

</body>
</html>