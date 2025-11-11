<?php
session_start();
$usuario = $_SESSION['nombre_usuario'] ?? null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Juegos Matemáticos / Lenguaje Matemático</title>
<style>
/* Reset básico */
*{margin:0;padding:0;box-sizing:border-box;}
body,html{height:100%;font-family:'Inter', sans-serif;overflow-x:hidden;}

/* Cursor personalizado Among Us Green Bell Pepper */
body {
    cursor: url("assets/cursors/cursor-green-bell-pepper.cur"), auto;
}
button, a.boton {
    cursor: url("assets/cursors/cursor-green-bell-pepper.cur"), pointer;
}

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
    background:rgba(0,0,0,0.4);
    z-index:-1;
}

/* Contenedor principal */
.contenedor{
    position:relative;
    z-index:1;
    min-height:100vh;
    padding:40px 20px;
    color:#fff;
}

/* Título */
h1{
    font-size:2.8rem;
    color:#f39c12;
    text-align:center;
    margin-bottom:40px;
    text-shadow:2px 2px 8px rgba(0,0,0,0.7);
}

/* Secciones horizontales */
.secciones{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:50px;
}

/* Tarjetas / Secciones */
.section{
    background:rgba(0,0,0,0.5);
    backdrop-filter:blur(6px);
    border-radius:15px;
    padding:25px 20px;
    width:180px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
    position:relative;
    overflow:hidden;
    transition:0.5s;
}
.section:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 40px rgba(0,0,0,0.6);
}
.section::before{
    content:"";
    position:absolute;
    top:0; left:-100%;
    width:50%;
    height:100%;
    background:rgba(255,255,255,0.15);
    transform:skewX(-20deg);
    transition:0.5s;
}
.section:hover::before{
    left:200%;
}

/* Botones internos de cada sección */
.boton{
    display:block;
    margin-top:15px;
    padding:12px;
    background:rgba(52,152,219,0.7);
    color:#fff;
    border-radius:10px;
    text-decoration:none;
    transition:0.3s;
}
.boton:hover{
    background:rgba(41,128,185,0.9);
    transform:translateY(-3px);
}

/* Contenido educativo */
.contenido{
    max-width:900px;
    margin:0 auto;
    background:rgba(0,0,0,0.5);
    padding:25px 20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
    color:#fff;
}
.contenido h2{color:#f39c12;margin-bottom:10px;}
.contenido p, .contenido li{margin-bottom:10px; line-height:1.6;}
.contenido ul{list-style-type:disc;margin-left:20px;}

/* Usuario */
.usuario{
    margin-bottom:10px;
    font-size:1.2rem;
    color:#2ecc71;
    text-align:center;
}

/* Animaciones */
@keyframes fadeInUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}
.section, .contenido{animation:fadeInUp 1s ease;}

@media(max-width:768px){
    .secciones{
        flex-direction:column;
        align-items:center;
    }
    .section{
        width:80%;
    }
}
</style>
</head>
<body>

<!-- Video de fondo -->
<video id="video-bg" autoplay muted loop>
    <source src="https://cdn.pixabay.com/video/2023/01/27/148134-793525322_large.mp4" type="video/mp4">
</video>
<div class="overlay"></div>

<div class="contenedor">
<h1>Juegos Matemáticos / Lenguaje Matemático</h1>

<div class="secciones">
<?php if(!$usuario): ?>
<div class="section">
<h2>Registro</h2>
<a class="boton" href="registro.php">📝 Registrarse</a>
</div>
<div class="section">
<h2>Iniciar Sesión</h2>
<a class="boton" href="login.php">🔑 Iniciar Sesión</a>
</div>
<div class="section">
<h2>Ranking</h2>
<a class="boton" href="ranking.php">🏆 Ver Ranking</a>
</div>
<?php else: ?>
<div class="section">
<h2>Juego</h2>
<a class="boton" href="juego.php">🎮 Jugar</a>
</div>
<div class="section">
<h2>Ranking</h2>
<a class="boton" href="ranking.php">🏆 Ver Ranking</a>
</div>
<div class="section">
<h2>Admin</h2>
<a class="boton" href="admin.php">⚙️ Panel Admin</a>
<a class="boton" href="logout.php" style="background:rgba(231,76,60,0.8);">Cerrar Sesión</a>
</div>
<?php endif; ?>
</div>

<!-- Contenido educativo -->
<div class="contenido">
<h2>📘 Qué es el Lenguaje Matemático</h2>
<p>El lenguaje matemático es el conjunto de símbolos, signos, números y reglas que se utilizan para expresar relaciones, operaciones y razonamientos de forma precisa y universal.</p>
<p>Así como usamos palabras para comunicarnos en un idioma, en matemáticas usamos símbolos para comunicar ideas numéricas o abstractas.</p>

<h3>Símbolos principales:</h3>
<ul>
<li><strong>Símbolos numéricos:</strong> Representan cantidades. Ejemplo: 1,2,3,4,…</li>
<li><strong>Símbolos literales (letras):</strong> Representan variables o valores desconocidos. Ejemplo: x,y,z</li>
<li><strong>Símbolos de operación:</strong> Indican qué hacer con los números o variables. Ejemplo: +, −, ×, ÷</li>
<li><strong>Símbolos de relación:</strong> Expresan comparaciones o igualdades. Ejemplo: =, ≠, <, >, ≤, ≥</li>
<li><strong>Símbolos de agrupación:</strong> Sirven para ordenar las operaciones. Ejemplo: (), [], {}</li>
<li><strong>Conectores lógicos:</strong> Se usan en razonamientos y proposiciones matemáticas. Ejemplo: “y” (∧), “o” (∨), “si... entonces...” (→)</li>
</ul>

<h3>📌 Importancia del lenguaje matemático</h3>
<ul>
<li>Permite comunicar ideas con precisión y claridad.</li>
<li>Facilita el razonamiento lógico y abstracto.</li>
<li>Es un lenguaje universal, entendido por matemáticos en todo el mundo.</li>
<li>Ayuda a resolver problemas y expresar relaciones entre cantidades.</li>
</ul>
</div>

</div>
</body>
</html>
