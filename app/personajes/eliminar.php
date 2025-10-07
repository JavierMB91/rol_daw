<?php
session_start();
require_once("../config.php");

if(!isset($_SESSION['usuario_id'])){
    header("Location: ../login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: listar.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM personajes WHERE id=:id AND usuario_id=:usuario_id");
$stmt->bindParam(':id', $id);
$stmt->bindParam(':usuario_id', $usuario_id);
$stmt->execute();

header("Location: listar.php");
exit;
?>
