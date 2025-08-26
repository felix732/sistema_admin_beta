<?php
// Procesar la solicitud POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Conexión a la base de datos
    include "./conexion.php";

    // Obtener los datos del formulario
    $usuario = trim($_POST['username']);
    $clave = trim($_POST['password']);

    // Consulta para validar el usuario y la clave
    $query = "SELECT id, usuario FROM admin WHERE usuario = ? AND clave = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("ss", $usuario, $clave);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Inicio de sesión exitoso
        $admin = $result->fetch_assoc();
        session_start();
        $_SESSION['admin_id'] = $admin['id']; // Guardar el ID del admin en la sesión
        $_SESSION['usuario'] = $admin['usuario']; // Guardar el nombre de usuario en la sesión
        header("Location: index.php"); // Redirigir a una página de inicio
        exit;
    } else {
        // Credenciales incorrectas
        $error = "Nombre de usuario o contraseña incorrectos.";
    }

    $stmt->close();
    $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        /* Estilos del formulario */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #6e7f80, #3a4d50);
            height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        .login-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 15px 30px rgba(0, 0, 0, 0.1);
            width: 350px;
            padding: 20px;
            animation: fadeIn 1s ease-in-out;
            z-index: 10;
        }
        h2 { text-align: center; margin-bottom: 20px; font-size: 24px; color: #333; }
        .input-group {
            margin-bottom: 15px;
            position: relative;
        }
        .input-group label {
            position: absolute;
            top: -10px;
            left: 10px;
            font-size: 12px;
            color: #333;
            background: #fff;
            padding: 0 5px;
            transition: all 0.3s;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease-in-out;
        }
        .input-group input:focus {
            border-color: #007bff;
        }
        .input-group input:focus + label {
            top: -20px;
            left: 10px;
            font-size: 10px;
            color: #007bff;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .submit-btn:hover { background: #0056b3; }

        /* Efecto de nieve */
        .snowflake {
            position: absolute;
            top: -10%;
            color: #fff;
            font-size: 10px;
            opacity: 0.8;
            animation: fall linear infinite;
        }
        @keyframes fall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.8;
            }
            100% {
                transform: translateY(120vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* Variaciones en tamaños y animaciones */
        .snowflake:nth-child(odd) {
            font-size: 14px;
            animation-duration: 10s;
        }
        .snowflake:nth-child(even) {
            font-size: 8px;
            animation-duration: 15s;
        }
    </style>
</head>
<body>

<!-- Fondo de nieve -->
<div id="snow"></div>

<div class="login-container">
    <h2>Iniciar sesión</h2>
    <?php if (isset($error)): ?>
        <p style="color: red; text-align: center;"><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="POST" onsubmit="showLoading()" autocomplete="off">
        <div class="input-group">
            <input type="text" id="username" name="username" required>
            <label for="username">Nombre de usuario</label>
        </div>
        <div class="input-group">
            <input type="password" id="password" name="password" required>
            <label for="password">Contraseña</label>
        </div>
        <button type="submit" class="submit-btn">Iniciar sesión</button>
    </form>
</div>

<script>
    // Verificar la fecha actual
    const currentDate = new Date();
    const currentMonth = currentDate.getMonth() + 1; // Meses en JavaScript van de 0 a 11
    const currentDay = currentDate.getDate();

    // Condiciones para mostrar los copos de nieve (1 de noviembre al 6 de enero)
    const isWinterSeason = (currentMonth === 11 || currentMonth === 12 || (currentMonth === 1 && currentDay <= 6));

    if (isWinterSeason) {
        const snowContainer = document.getElementById('snow');
        for (let i = 0; i < 50; i++) {
            const snowflake = document.createElement('div');
            snowflake.classList.add('snowflake');
            snowflake.textContent = '❄';
            snowflake.style.left = Math.random() * 100 + 'vw';
            snowflake.style.animationDuration = Math.random() * 10 + 10 + 's'; // Duración aleatoria
            snowflake.style.animationDelay = Math.random() * 5 + 's'; // Retraso aleatorio
            snowContainer.appendChild(snowflake);
        }
    }

    function showLoading() {
        document.getElementById('loadingOverlay').style.display = 'flex';
    }
</script>

</body>
</html>
