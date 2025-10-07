<?php
require_once("../config.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $contrasena = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);

    try {
        // Comprobar si el email ya está registrado
        $check = $conn->prepare("SELECT id FROM usuarios WHERE email = :email");
        $check->bindParam(':email', $email);
        $check->execute();

        if($check->rowCount() > 0){
            echo "❌ Este email ya está registrado.";
        } else {
            // Insertar nuevo usuario
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, contrasena) VALUES (:nombre, :email, :contrasena)");
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':contrasena', $contrasena);

            if($stmt->execute()){
                echo "✅ Usuario registrado correctamente";
            } else {
                echo "❌ Error al registrar usuario";
            }
        }
    } catch(PDOException $e){
        echo "❌ Error en la base de datos: " . $e->getMessage();
    }
}
?>

<form method="POST">
    Nombre: <input type="text" name="nombre" required><br>
    Email: <input type="email" name="email" required><br>
    Contraseña: <input type="password" name="contraseña" required><br>
    <button type="submit">Registrarse</button>
</form>
