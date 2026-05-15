<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8 Murphy">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - Biblioteca</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-form-panel">
        <a href="sesion.php" class="back-to-catalog">← Volver al Login</a>

        <div class="welcome-header">
            <h2>Registro de Usuario</h2>
            <p id="instrucciones">Completa los datos para el nuevo perfil.</p>
        </div>

        <form action="guardar_usuario.php" method="POST" id="formRegistro">
            
            <div class="input-box">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" required placeholder="Ej: Juan Pérez">
            </div>

            <div class="input-box">
                <label>¿Qué perfil vas a crear?</label>
                <select name="id_rol" id="rolSelector" required class="select-style" onchange="actualizarCampos()">
                    <option value="3">Mini-Bibliotecario (Alumno)</option>
                    <option value="2">Profesor</option>
                    <option value="1">Administrador</option>
                </select>
            </div>

            <div id="camposAlumno" class="input-box">
                <label>Número de Carnet</label>
                <input type="text" name="carnet" id="inputCarnet" placeholder="Ej: 12345">
            </div>

            <div id="camposStaff" style="display:none;">
                <div class="input-box">
                    <label>Correo Electrónico / Usuario</label>
                    <input type="text" name="username" id="inputUser" placeholder="ejemplo@correo.com">
                </div>
                <div class="input-box">
                    <label>Contraseña</label>
                    <input type="password" name="pass" id="inputPass" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="submit-button btn-green">FINALIZAR REGISTRO ➔</button>
        </form>
    </div>
</div>
<script>
function actualizarCampos() {
    const rol = document.getElementById('rolSelector').value;
    
    // Contenedores
    const bloqueAlumno = document.getElementById('camposAlumno');
    const bloqueStaff  = document.getElementById('camposStaff');

    // Inputs individuales (para poner o quitar 'required')
    const inputCarnet = document.getElementById('inputCarnet');
    const inputUser   = document.getElementById('inputUser');
    const inputPass   = document.getElementById('inputPass');

    if (rol === "3") { // Rol: Alumno (Mini-Bibliotecario)
        // 1. Ocultar Staff
        bloqueStaff.style.display = "none";
        bloqueStaff.classList.remove('fade-in-active');
        
        // 2. Mostrar Alumno con animación
        bloqueAlumno.style.display = "block";
        bloqueAlumno.classList.add('fade-in-active');

        // 3. Ajustar requeridos
        inputCarnet.required = true;
        inputUser.required = false;
        inputPass.required = false;

    } else { // Rol: Profesor o Admin
        // 1. Ocultar Alumno
        bloqueAlumno.style.display = "none";
        bloqueAlumno.classList.remove('fade-in-active');

        // 2. Mostrar Staff con animación
        bloqueStaff.style.display = "block";
        bloqueStaff.classList.add('fade-in-active');

        // 3. Ajustar requeridos
        inputCarnet.required = false;
        inputUser.required = true;
        inputPass.required = true;
    }
}

// Ejecutar al cargar la página por si el navegador recuerda la selección
window.onload = actualizarCampos;
</script>

</body>
</html>