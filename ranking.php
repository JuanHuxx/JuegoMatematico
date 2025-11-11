<?php
include "conexion.php";
$ranking = $conexion->query("SELECT * FROM ranking");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ranking - Juego Matemático</title>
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
    align-items:flex-start;
    min-height:100vh;
    padding:50px 20px;
}

/* Tarjeta ranking */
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
    text-align:center;
}

/* Título */
.card-title{
    font-size:2rem;
    margin-bottom:20px;
    color:#f39c12;
    text-shadow:2px 2px 8px rgba(0,0,0,0.7);
}

/* Botón volver */
.btn-volver{
    display:inline-block;
    margin-bottom:20px;
    padding:10px 20px;
    border-radius:10px;
    background:rgba(52,152,219,0.7);
    color:#fff;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}
.btn-volver:hover{
    background:rgba(41,128,185,0.9);
    transform:translateY(-3px);
}

/* Tabla */
.table-wrap{
    overflow-x:auto;
}
.tabla-ranking{
    width:100%;
    border-collapse:collapse;
    font-size:1rem;
    text-align:center;
}
.tabla-ranking th, .tabla-ranking td{
    padding:12px 15px;
    border-bottom:1px solid rgba(255,255,255,0.2);
}
.tabla-ranking th{
    background:rgba(255,255,255,0.1);
    font-weight:600;
}
.tabla-ranking tr:hover{
    background:rgba(255,255,255,0.1);
    transform:scale(1.01);
    transition:0.3s;
}

/* Animaciones */
@keyframes fadeInUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

@media(max-width:480px){
    .card{
        padding:30px 20px;
    }
    .tabla-ranking th, .tabla-ranking td{
        padding:10px 8px;
        font-size:0.9rem;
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
    <main class="card" role="main" aria-labelledby="rankingTitle">
        <h1 id="rankingTitle" class="card-title">🏆 Ranking General</h1>

        <a href="index.php" class="btn-volver">← Volver al Inicio</a>

        <div class="table-wrap" aria-live="polite">
            <table class="tabla-ranking" role="table">
                <thead>
                    <tr>
                        <th scope="col">Jugador</th>
                        <th scope="col">Puntaje</th>
                        <th scope="col">Nivel</th>
                        <th scope="col">Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($fila = $ranking->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila['nombre_usuario']); ?></td>
                        <td><?php echo htmlspecialchars($fila['mejor_puntaje']); ?></td>
                        <td><?php echo htmlspecialchars($fila['nivel_logrado']); ?></td>
                        <td><?php echo htmlspecialchars($fila['fecha_registro']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script src="assets/js/main.js" defer></script>
</body>
</html>
