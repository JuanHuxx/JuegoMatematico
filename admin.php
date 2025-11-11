<?php
session_start();
include "conexion.php";
$mensaje = "";

// --- Agregar pregunta ---
if(isset($_POST['accion']) && $_POST['accion']=="agregar_pregunta"){
    $enunciado = $_POST['enunciado'];
    $nivel = $_POST['nivel'];
    $tipo = $_POST['tipo'];
    $respuesta_correcta = $_POST['respuesta_correcta'];

    $stmt = $conexion->prepare("INSERT INTO preguntas (enunciado,nivel,tipo,respuesta_correcta) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$enunciado,$nivel,$tipo,$respuesta_correcta);
    $stmt->execute();
    $id_pregunta = $conexion->insert_id;

    if(isset($_POST['opciones'])){
        foreach($_POST['opciones'] as $texto => $correcta){
            $es_correcta = ($correcta=="1")?1:0;
            $stmt_op = $conexion->prepare("INSERT INTO opciones (id_pregunta,texto_opcion,es_correcta) VALUES (?,?,?)");
            $stmt_op->bind_param("ssi",$id_pregunta,$texto,$es_correcta);
            $stmt_op->execute();
        }
    }
    $mensaje = "✅ Pregunta y opciones agregadas correctamente.";
}

// --- Eliminar pregunta ---
if(isset($_GET['eliminar'])){
    $id_eliminar = (int)$_GET['eliminar'];
    $conexion->query("DELETE FROM preguntas WHERE id_pregunta=$id_eliminar");
    $mensaje = "❌ Pregunta eliminada correctamente.";
}

// Obtener preguntas existentes
$preguntas = $conexion->query("SELECT * FROM preguntas ORDER BY id_pregunta DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Juego Matemático</title>
<style>
/* Reset */
*{margin:0;padding:0;box-sizing:border-box;}
body,html{height:100%;font-family:'Inter',sans-serif;}

/* Video de fondo */
#video-bg{
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    object-fit:cover;
    z-index:-2;
}
.overlay{
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.5);
    z-index:-1;
}

/* Contenedor */
.page{
    display:flex;
    justify-content:center;
    align-items:flex-start;
    min-height:100vh;
    padding:50px 20px;
}

/* Tarjeta */
.card{
    background:rgba(0,0,0,0.6);
    backdrop-filter:blur(8px);
    padding:40px 30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    width:100%;
    max-width:800px;
    color:#fff;
    animation:fadeInUp 1s ease;
}

/* Título */
.card h1{
    font-size:2rem;
    margin-bottom:20px;
    color:#f39c12;
}

/* Formulario */
form input[type=text], form select{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:none;
    outline:none;
    font-size:1rem;
}
button, a.btn-link{
    display:inline-block;
    padding:10px 20px;
    margin:10px 5px 0 0;
    border:none;
    border-radius:10px;
    background:rgba(52,152,219,0.7);
    color:#fff;
    font-weight:600;
    cursor:pointer;
    text-decoration:none;
    transition:0.3s;
}
button:hover, a.btn-link:hover{background:rgba(41,128,185,0.9); transform:translateY(-3px);}

/* Tabla */
table{width:100%;border-collapse:collapse;margin-top:20px;background:rgba(255,255,255,0.1);border-radius:10px;overflow:hidden;}
th,td{padding:12px;text-align:left;border-bottom:1px solid rgba(255,255,255,0.2);}
th{background:rgba(0,0,0,0.5);}
a.boton-eliminar{color:#e74c3c;text-decoration:none;font-weight:600;}
a.boton-eliminar:hover{text-decoration:underline;}

@keyframes fadeInUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

@media(max-width:480px){
    .card{padding:30px 20px;}
}
</style>
</head>
<body>

<video id="video-bg" autoplay muted loop>
    <source src="https://cdn.pixabay.com/video/2023/01/27/148134-793525322_large.mp4" type="video/mp4">
</video>
<div class="overlay"></div>

<div class="page">
    <main class="card">
        <h1>Panel Admin - Juego Matemático</h1>

        <?php if($mensaje!="") echo "<p>$mensaje</p>"; ?>

        <h2>Agregar nueva pregunta</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="agregar_pregunta">
            <input type="text" name="enunciado" placeholder="Enunciado de la pregunta" required>
            <select name="nivel">
                <option value="facil">Fácil</option>
                <option value="medio">Medio</option>
                <option value="dificil">Difícil</option>
            </select>
            <select name="tipo">
                <option value="suma">Suma</option>
                <option value="resta">Resta</option>
                <option value="multiplicacion">Multiplicación</option>
                <option value="division">División</option>
                <option value="algebra">Álgebra</option>
                <option value="otro">Otro</option>
            </select>
            <input type="text" name="respuesta_correcta" placeholder="Respuesta correcta" required>

            <h3>Opciones</h3>
            <div>
                <input type="text" name="opciones[Opción 1]" placeholder="Opción 1" required> Correcta <input type="checkbox" name="opciones[Opción 1]" value="1">
            </div>
            <div>
                <input type="text" name="opciones[Opción 2]" placeholder="Opción 2" required> Correcta <input type="checkbox" name="opciones[Opción 2]" value="1">
            </div>
            <div>
                <input type="text" name="opciones[Opción 3]" placeholder="Opción 3" required> Correcta <input type="checkbox" name="opciones[Opción 3]" value="1">
            </div>

            <button type="submit">Agregar Pregunta</button>
            <a href="index.php" class="btn-link">← Volver al Inicio</a>
        </form>

        <h2>Preguntas existentes</h2>
        <table>
            <tr><th>ID</th><th>Enunciado</th><th>Nivel</th><th>Tipo</th><th>Respuesta correcta</th><th>Acciones</th></tr>
            <?php while($p=$preguntas->fetch_assoc()): ?>
            <tr>
                <td><?php echo $p['id_pregunta']; ?></td>
                <td><?php echo htmlspecialchars($p['enunciado']); ?></td>
                <td><?php echo $p['nivel']; ?></td>
                <td><?php echo $p['tipo']; ?></td>
                <td><?php echo htmlspecialchars($p['respuesta_correcta']); ?></td>
                <td><a class="boton-eliminar" href="admin.php?eliminar=<?php echo $p['id_pregunta']; ?>" onclick="return confirm('¿Eliminar esta pregunta?')">Eliminar</a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </main>
</div>

<script src="assets/js/main.js" defer></script>
</body>
</html>
