<?php
session_start();
require_once("../config.php");

if(!isset($_SESSION['usuario_id'])){
    header("Location: ../login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nombre = $_POST['nombre'];
    $clase = $_POST['clase'];
    $nivel = $_POST['nivel'];
    $usuario_id = $_SESSION['usuario_id'];

    $stmt = $conn->prepare("INSERT INTO personajes (usuario_id, nombre, clase, nivel) VALUES (:usuario_id, :nombre, :clase, :nivel)");
    $stmt->bindParam(':usuario_id', $usuario_id);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':clase', $clase);
    $stmt->bindParam(':nivel', $nivel);

    if($stmt->execute()){
        header("Location: listar.php");
        exit;
    } else {
        echo "Error al crear personaje ❌";
    }
}
?>

<h1>Crear Nuevo Personaje</h1>
<form method="POST">
    Nombre: <input type="text" name="nombre" required><br>
    Clase: <input type="text" name="clase"><br>
    Nivel: <input type="number" name="nivel" value="1" min="1"><br>
    <button type="submit">Crear</button>
</form>
<a href="listar.php">Volver</a>
