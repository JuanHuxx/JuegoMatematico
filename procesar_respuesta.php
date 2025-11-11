<?php
session_start();
include "conexion.php";

$id_usuario = $_SESSION['id_usuario'] ?? 0;
$id_partida = $_SESSION['id_partida'] ?? 0;

$id_opcion = $_POST['id_opcion'] ?? 0;
$id_pregunta = $_POST['id_pregunta'] ?? 0;

if($id_opcion && $id_pregunta && $id_usuario && $id_partida){
    $res = $conexion->query("SELECT es_correcta FROM opciones WHERE id_opcion=$id_opcion")->fetch_assoc();
    $correcta = $res['es_correcta'] ? 1 : 0;

    $stmt = $conexion->prepare("INSERT INTO respuestas (id_partida,id_pregunta,id_opcion,correcta) VALUES (?,?,?,?)");
    $stmt->bind_param("iiii",$id_partida,$id_pregunta,$id_opcion,$correcta);
    $stmt->execute();

    if($correcta){
        $conexion->query("UPDATE partidas SET puntaje=puntaje+1 WHERE id_partida=$id_partida");
        unset($_SESSION['pregunta_actual']); // limpiar para siguiente pregunta
        echo json_encode(['correcta'=>true,'mensaje'=>'✅ Correcto! Excelente.']);
    } else {
        echo json_encode(['correcta'=>false,'mensaje'=>'❌ Incorrecto! Intenta de nuevo.']);
    }
} else {
    echo json_encode(['correcta'=>false,'mensaje'=>'Error al procesar respuesta.']);
}
