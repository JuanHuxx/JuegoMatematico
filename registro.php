<?php
session_start();
include "conexion.php";
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre_usuario'];
    $correo = $_POST['correo'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

    // Revisar si usuario existe
    $check = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE nombre_usuario=?");
    $check->bind_param("s", $nombre);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $mensaje = "❌ El usuario ya existe";
    } else {
        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_usuario, correo, contrasena) VALUES (?,?,?)");
        $stmt->bind_param("sss", $nombre, $correo, $contrasena);
        if ($stmt->execute()) {
            $mensaje = "✅ Registro exitoso. Puedes iniciar sesión.";
        } else {
            $mensaje = "❌ Error al registrar usuario.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro - Juego Matemático</title>
<style>
/* Reset */
*{margin:0;padding:0;box-sizing:border-box;}
body,html{height:100%;font-family:'Inter', sans-serif;}

/* Video de fondo */
#video-bg{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-2;
}
.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    z-index:-1;
}

/* Contenedor */
.page{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:20px;
}

/* Tarjeta registro */
.card{
    background:rgba(0,0,0,0.6);
    backdrop-filter:blur(8px);
    padding:40px 30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    width:100%;
    max-width:400px;
    text-align:center;
    color:#fff;
    animation:fadeInUp 1s ease;
}

/* Título */
.card-title{
    font-size:2rem;
    margin-bottom:20px;
    color:#f39c12;
    text-shadow:2px 2px 8px rgba(0,0,0,0.7);
}

/* Campos del formulario */
.field{
    display:flex;
    flex-direction:column;
    margin-bottom:15px;
    text-align:left;
}
.label-text{
    margin-bottom:5px;
    font-weight:600;
}
input{
    padding:12px;
    border-radius:8px;
    border:none;
    outline:none;
    font-size:1rem;
}

/* Botones */
.actions{
    display:flex;
    flex-direction:column;
    gap:10px;
    margin-top:20px;
}
.btn{
    padding:12px;
    border-radius:10px;
    font-size:1rem;
    text-decoration:none;
    cursor:pointer;
    transition:0.3s;
    border:none;
}
.btn.primary{
    background:rgba(52,152,219,0.7);
    color:#fff;
}
.btn.primary:hover{
    background:rgba(41,128,185,0.9);
    transform:translateY(-3px);
}
.btn.ghost{
    background:rgba(255,255,255,0.2);
    color:#fff;
}
.btn.ghost:hover{
    background:rgba(255,255,255,0.35);
    transform:translateY(-3px);
}

/* Mensaje de alerta */
.alert{
    margin-bottom:15px;
    padding:10px;
    border-radius:8px;
    animation:fadeIn 0.8s ease;
}
.alert:empty{
    display:none;
}

/* Animaciones */
@keyframes fadeInUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}
@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

@media(max-width:480px){
    .card{
        padding:30px 20px;
    }
}
</style>
</head>
<body>

<video id="video-bg" autoplay muted loop>
    <source src="https://cdn.pixabay.com/video/2023/01/27/148134-793525322_large.mp4" type="video/mp4">
</video>
<div class="overlay"></div>

<div class="page">
    <main class="card" role="main" aria-labelledby="registroTitle">
        <h1 id="registroTitle" class="card-title">Registro</h1>
        <p id="msg" class="alert" role="status" aria-live="polite"><?php echo htmlspecialchars($mensaje); ?></p>

        <form id="registroForm" method="POST" class="form" novalidate>
            <label class="field">
                <span class="label-text">Nombre de usuario</span>
                <input type="text" name="nombre_usuario" id="nombre_usuario" minlength="3" required autocomplete="username" />
            </label>

            <label class="field">
                <span class="label-text">Correo</span>
                <input type="email" name="correo" id="correo" required autocomplete="email" />
            </label>

            <label class="field">
                <span class="label-text">Contraseña</span>
                <input type="password" name="contrasena" id="contrasena" minlength="6" required autocomplete="new-password" />
            </label>

            <div class="actions">
                <button type="submit" class="btn primary">Registrarse</button>
                <a href="login.php" class="btn ghost">Iniciar sesión</a>
            </div>
        </form>
    </main>
</div>

<script src="assets/js/main.js" defer></script>
</body>
</html>
