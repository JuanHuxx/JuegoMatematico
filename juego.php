<?php
session_start();
include "conexion.php";

$id_usuario = $_SESSION['id_usuario'] ?? 0;
if(!$id_usuario){ header("Location: login.php"); exit; }

if(!isset($_SESSION['id_partida'])){
    $stmt = $conexion->prepare("INSERT INTO partidas (id_usuario) VALUES (?)");
    $stmt->bind_param("i",$id_usuario);
    $stmt->execute();
    $_SESSION['id_partida'] = $conexion->insert_id;
}
$id_partida = $_SESSION['id_partida'];

// --- AJAX: responder ---
if(isset($_POST['ajax']) && isset($_POST['id_opcion']) && isset($_POST['id_pregunta'])){
    $id_opcion = (int)$_POST['id_opcion'];
    $id_pregunta = (int)$_POST['id_pregunta'];

    $res = $conexion->query("SELECT es_correcta FROM opciones WHERE id_opcion=$id_opcion")->fetch_assoc();
    $correcta = $res['es_correcta'] ? 1 : 0;

    $stmt = $conexion->prepare("INSERT INTO respuestas (id_partida,id_pregunta,id_opcion,correcta) VALUES (?,?,?,?)");
    $stmt->bind_param("iiii",$id_partida,$id_pregunta,$id_opcion,$correcta);
    $stmt->execute();

    if($correcta) $conexion->query("UPDATE partidas SET puntaje=puntaje+1 WHERE id_partida=$id_partida");

    echo json_encode(['correcta'=>$correcta]);
    exit;
}

// --- AJAX: eliminar ---
if(isset($_POST['ajax_eliminar']) && isset($_POST['id_pregunta'])){
    $id_pregunta = (int)$_POST['id_pregunta'];
    $conexion->query("DELETE FROM preguntas WHERE id_pregunta=$id_pregunta");
    $conexion->query("DELETE FROM opciones WHERE id_pregunta=$id_pregunta");
    $conexion->query("DELETE FROM respuestas WHERE id_pregunta=$id_pregunta");
    echo json_encode(['eliminada'=>true]);
    exit;
}

// Cargar pregunta no respondida
$stmt = $conexion->prepare("SELECT * FROM preguntas WHERE id_pregunta NOT IN (SELECT id_pregunta FROM respuestas WHERE id_partida=?) ORDER BY RAND() LIMIT 1");
$stmt->bind_param("i",$id_partida);
$stmt->execute();
$result = $stmt->get_result();
$pregunta = $result->fetch_assoc();

if($pregunta){
    $id_preg = (int)$pregunta['id_pregunta'];
    $opciones = $conexion->query("SELECT * FROM opciones WHERE id_pregunta=$id_preg");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Juego Matemático</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body,html{height:100%;font-family:'Inter',sans-serif;}
#video-bg{position:fixed;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:-2;}
.overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:-1;}
.page{display:flex;justify-content:center;align-items:flex-start;min-height:100vh;padding:50px 20px;}
.card{background:rgba(0,0,0,0.6);backdrop-filter:blur(8px);padding:40px 30px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.5);width:100%;max-width:600px;color:#fff;text-align:center;}
.card-title{font-size:2rem;margin-bottom:20px;color:#f39c12;text-shadow:2px 2px 8px rgba(0,0,0,0.7);}
.pregunta{font-size:1.2rem;margin-bottom:25px;}
button.option-btn{display:block;width:100%;padding:12px;margin:10px 0;border:none;border-radius:10px;background:rgba(52,152,219,0.7);color:#fff;font-size:1rem;font-weight:600;cursor:pointer;transition:0.3s;}
button.option-btn:hover{background:rgba(41,128,185,0.9);transform:translateY(-3px);}
button.option-btn.correct{background:rgba(46,204,113,0.8);}
button.option-btn.wrong{background:rgba(231,76,60,0.8);}
.mensaje{margin:15px 0;font-size:1.1rem;font-weight:600;transition:0.5s;}
a.btn-link{display:inline-block;margin:10px 5px;padding:10px 20px;border-radius:10px;background:rgba(231,76,60,0.7);color:#fff;text-decoration:none;font-weight:600;transition:0.3s;}
a.btn-link:hover{background:rgba(192,57,43,0.9);transform:translateY(-3px);}
button#eliminar{background:#e74c3c;margin-top:10px;}
</style>
</head>
<body>
<video id="video-bg" autoplay muted loop>
    <source src="https://cdn.pixabay.com/video/2023/01/27/148134-793525322_large.mp4" type="video/mp4">
</video>
<div class="overlay"></div>

<div class="page">
<main class="card">
<h1 class="card-title">Juego Lenguaje Matemático</h1>

<?php if($pregunta && $opciones && $opciones->num_rows>0): ?>
<p class="pregunta"><?php echo htmlspecialchars($pregunta['enunciado']); ?></p>
<div class="mensaje" id="mensaje"></div>
<?php while($op = $opciones->fetch_assoc()): ?>
<button class="option-btn" data-id="<?php echo $op['id_opcion']; ?>"><?php echo htmlspecialchars($op['texto_opcion']); ?></button>
<?php endwhile; ?>
<?php else: ?>
<p id="no-preguntas">No hay más preguntas disponibles. ¡Buen trabajo! 🏆</p>
<?php endif; ?>

<a href="index.php" class="btn-link">← Volver al Inicio</a>
<a href="logout.php" class="btn-link">Cerrar sesión</a>
</main>
</div>

<script>
const botones = document.querySelectorAll('.option-btn');
const mensaje = document.getElementById('mensaje');
const idPregunta = <?php echo $pregunta['id_pregunta'] ?? 0; ?>;

botones.forEach(btn=>{
    btn.addEventListener('click',()=>{
        botones.forEach(b=>b.disabled=true); // Bloquear
        fetch('juego.php',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`ajax=1&id_opcion=${btn.dataset.id}&id_pregunta=${idPregunta}`
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.correcta){
                btn.classList.add('correct');
                mensaje.textContent = '✅ Correcta! Pregunta respondida.';

                // Botón eliminar
                const eliminarBtn = document.createElement('button');
                eliminarBtn.id = 'eliminar';
                eliminarBtn.textContent = 'Eliminar pregunta';
                mensaje.after(eliminarBtn);

                eliminarBtn.addEventListener('click',()=>{
                    fetch('juego.php',{
                        method:'POST',
                        headers:{'Content-Type':'application/x-www-form-urlencoded'},
                        body:`ajax_eliminar=1&id_pregunta=${idPregunta}`
                    })
                    .then(res=>res.json())
                    .then(r=>{
                        if(r.eliminada){
                            // recargar automáticamente para mostrar "No hay más preguntas"
                            location.reload();
                        }
                    });
                });

            }else{
                btn.classList.add('wrong');
                mensaje.textContent = '❌ Incorrecta! Inténtalo de nuevo.';
                botones.forEach(b=>b.disabled=false);
            }
        });
    });
});
</script>
</body>
</html>
