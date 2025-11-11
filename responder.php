<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}
include "conexion.php";

$id_usuario = $_SESSION['id_usuario'];
$id_partida = $_POST['id_partida'];
$id_pregunta = $_POST['id_pregunta'];
$id_opcion = $_POST['id_opcion'];

// Obtener si la opción es correcta
$opcion = $conexion->query("SELECT es_correcta FROM opciones WHERE id_opcion=$id_opcion")->fetch_assoc();
$correcta = $opcion['es_correcta'] ? 1 : 0;

// Registrar la respuesta
$stmt = $conexion->prepare("INSERT INTO respuestas (id_partida, id_pregunta, id_opcion, correcta) VALUES (?,?,?,?)");
$stmt->bind_param("iiii", $id_partida, $id_pregunta, $id_opcion, $correcta);
$stmt->execute();

// Actualizar puntaje de la partida
$conexion->query("UPDATE partidas SET puntaje = puntaje + $correcta WHERE id_partida = $id_partida");

// Actualizar mejor puntaje en tabla puntajes
$partida = $conexion->query("SELECT puntaje FROM partidas WHERE id_partida=$id_partida")->fetch_assoc();
$puntaje_actual = $partida['puntaje'];

// Revisar si ya existe puntaje previo
$existe = $conexion->query("SELECT id_puntaje, mejor_puntaje FROM puntajes WHERE id_usuario=$id_usuario")->fetch_assoc();

if ($existe) {
    if ($puntaje_actual > $existe['mejor_puntaje']) {
        $conexion->query("UPDATE puntajes SET mejor_puntaje=$puntaje_actual, fecha_registro=NOW() WHERE id_puntaje=".$existe['id_puntaje']);
    }
} else {
    $conexion->query("INSERT INTO puntajes (id_usuario, mejor_puntaje, nivel_logrado) VALUES ($id_usuario, $puntaje_actual, 'facil')");
}

// Redirigir a juego para siguiente pregunta o finalizar
header("Location: juego.php");
exit;
?>
