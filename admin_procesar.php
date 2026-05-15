<?php
/**
 * PROCESADOR DE ACCIONES DEL ADMIN
 * Maneja todas las solicitudes POST/GET del panel de administración
 */

session_start();
include 'admin_api.php';

header('Content-Type: application/json');

$accion = $_GET['accion'] ?? null;

// ============================================================
// USUARIOS
// ============================================================

// En admin_procesar.php, busca la sección: if ($accion === 'crear_usuario')

if ($accion === 'crear_usuario') {
    $tipo = $_POST['tipo_usuario']; // viene del <select>
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    
    // CASO ALUMNO
    if ($tipo == 'alumno' || $tipo == 'miniprofesor') {
        $carnet = $_POST['carnet'];
        $curso = $_POST['curso'];
        
        // Llamamos a la función con los datos de alumno
        if (crearUsuario('alumno', $nombre, $apellido, $carnet, $curso)) {
            echo json_encode(['success' => true, 'mensaje' => 'Alumno creado correctamente']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error: El carnet ya existe o falló la BD']);
        }

    // CASO PROFESOR / ADMIN
    } else {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $id_rol = ($tipo == 'profesor') ? 2 : 1; // 2=profe, 1=admin
        
        // Llamamos a la función con los datos de staff
        if (crearUsuario('staff', $nombre, $apellido, $email, $password, $id_rol)) {
            echo json_encode(['success' => true, 'mensaje' => 'Usuario Staff creado correctamente']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error: El email ya existe o falló la BD']);
        }
    }
}

elseif ($accion === 'editar_usuario') {
    $id = $_POST['id_usuario'];
    $tipo = $_POST['tipo_usuario'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $max_libros = $_POST['max_libros'] ?? 3;
    
    if ($tipo == 'alumno' || $tipo == 'miniprofesor') {
        $carnet = $_POST['carnet'];
        $curso = $_POST['curso'];
        
        if (editarUsuario($id, 'alumno', $nombre, $apellido, $carnet, $curso, null, null, $max_libros)) {
            echo json_encode(['success' => true, 'mensaje' => 'Usuario actualizado']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error al actualizar usuario']);
        }
    } else {
        $email = $_POST['email'];
        $password = $_POST['password'] ?? null;
        $id_rol = $_POST['id_rol'];
        
        if (editarUsuario($id, 'staff', $nombre, $apellido, $email, null, $password, $id_rol, $max_libros)) {
            echo json_encode(['success' => true, 'mensaje' => 'Usuario actualizado']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error al actualizar usuario']);
        }
    }
}

elseif ($accion === 'eliminar_usuario') {
    $id = $_GET['id'];
    $tipo = $_GET['tipo'];
    
    if (eliminarUsuario($id, $tipo)) {
        header("Location: admin.php?tab=usuarios&mensaje=Usuario eliminado");
    } else {
        header("Location: admin.php?tab=usuarios&error=Error al eliminar usuario");
    }
}

// ============================================================
// CATÁLOGO
// ============================================================

elseif ($accion === 'crear_libro') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $isbn = $_POST['isbn'];
    $editorial = $_POST['editorial'];
    $categoria = $_POST['categoria'];
    $estado = $_POST['estado'] ?? 'activo';
    
    $imagen = '';
    if (isset($_FILES['portada']) && $_FILES['portada']['error'] === 0) {
        $nombreArchivo = uniqid() . '_' . basename($_FILES['portada']['name']);
        $rutaDestino = 'img/' . $nombreArchivo;
        
        if (move_uploaded_file($_FILES['portada']['tmp_name'], $rutaDestino)) {
            $imagen = $nombreArchivo;
        }
    }
    
    if (crearLibro($titulo, $autor, $isbn, $editorial, $categoria, $imagen, $estado)) {
        echo json_encode(['success' => true, 'mensaje' => 'Libro creado']);
    } else {
        echo json_encode(['success' => false, 'mensaje' => 'Error al crear libro']);
    }
}

elseif ($accion === 'editar_libro') {
    $id = $_POST['id_libro'];
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $isbn = $_POST['isbn'];
    $editorial = $_POST['editorial'];
    $categoria = $_POST['categoria'];
    $estado = $_POST['estado'];
    
    $libro = obtenerLibroPorId($id);
    $imagen = $libro['imagen'];
    
    if (isset($_FILES['portada']) && $_FILES['portada']['error'] === 0) {
        // Eliminar imagen anterior
        if (!empty($libro['imagen']) && file_exists('img/' . $libro['imagen'])) {
            unlink('img/' . $libro['imagen']);
        }
        
        $nombreArchivo = uniqid() . '_' . basename($_FILES['portada']['name']);
        $rutaDestino = 'img/' . $nombreArchivo;
        
        if (move_uploaded_file($_FILES['portada']['tmp_name'], $rutaDestino)) {
            $imagen = $nombreArchivo;
        }
    }
    
    if (editarLibro($id, $titulo, $autor, $isbn, $editorial, $categoria, $imagen, $estado)) {
        echo json_encode(['success' => true, 'mensaje' => 'Libro actualizado']);
    } else {
        echo json_encode(['success' => false, 'mensaje' => 'Error al actualizar libro']);
    }
}

elseif ($accion === 'eliminar_libro') {
    $id = $_GET['id'];
    $libro = obtenerLibroPorId($id);
    
    if (!empty($libro['imagen']) && file_exists('img/' . $libro['imagen'])) {
        unlink('img/' . $libro['imagen']);
    }
    
    if (eliminarLibro($id)) {
        header("Location: admin.php?tab=catalogo&mensaje=Libro eliminado");
    } else {
        header("Location: admin.php?tab=catalogo&error=Error al eliminar libro");
    }
}

// ============================================================
// PRÉSTAMOS
// ============================================================

elseif ($accion === 'editar_prestamo') {
    $id_prestamo = $_POST['id_prestamo'];
    $fecha_entrega = $_POST['fecha_entrega'] ?? null;
    $estado = $_POST['estado'] ?? null;
    
    if (editarPrestamo($id_prestamo, $fecha_entrega, $estado)) {
        echo json_encode(['success' => true, 'mensaje' => 'Préstamo actualizado']);
    } else {
        echo json_encode(['success' => false, 'mensaje' => 'Error al actualizar préstamo']);
    }
}

elseif ($accion === 'eliminar_prestamo') {
    $id = $_GET['id'];
    
    if (eliminarPrestamo($id)) {
        header("Location: admin.php?tab=prestamos&mensaje=Préstamo eliminado");
    } else {
        header("Location: admin.php?tab=prestamos&error=Error al eliminar préstamo");
    }
}

elseif ($accion === 'aprobar_prestamo') {
    $id = $_GET['id'];
    
    if (actualizarEstadoPrestamo($id, 'aprobado')) {
        header("Location: admin.php?tab=prestamos&mensaje=Préstamo aprobado");
    } else {
        header("Location: admin.php?tab=prestamos&error=Error al aprobar préstamo");
    }
}

// ============================================================
// CUENTA
// ============================================================

elseif ($accion === 'cambiar_contrasena') {
    $admin_id = $_SESSION['usuario_id'];
    $contrasena_actual = $_POST['contrasena_actual'];
    $nueva_contrasena = $_POST['nueva_contrasena'];
    $nuevo_email = $_POST['nuevo_email'] ?? null;
    
    // Verificar contraseña actual
    $info = obtenerInfoAdmin($admin_id);
    if ($info['contrasenia'] !== $contrasena_actual) {
        echo json_encode(['success' => false, 'mensaje' => 'La contraseña actual es incorrecta']);
        exit;
    }
    
    $success = true;
    
    if (!empty($nuevo_email)) {
        $success = $success && actualizarEmail($admin_id, $nuevo_email);
    }
    
    if (!empty($nueva_contrasena)) {
        $success = $success && actualizarContraseña($admin_id, $nueva_contrasena);
    }
    
    if ($success) {
        echo json_encode(['success' => true, 'mensaje' => 'Datos actualizados']);
    } else {
        echo json_encode(['success' => false, 'mensaje' => 'Error al actualizar datos']);
    }
}

else {
    echo json_encode(['success' => false, 'mensaje' => 'Acción no reconocida']);
}

?>
