<form method="post" action="">
    <input type="text" name="username" placeholder="Ingrese username"><br>
    <input type="password" name="password" placeholder="Ingrese contraseña"><br>
    <input type="text" name="nombres" placeholder="Ingrese nombres"><br>
    <input type="text" name="apellidos" placeholder="Ingrese apellidos"><br>
    <input type="text" name="tipo" placeholder="Ingrese tipo"><br>
    <input type="text" name="id_escuela" placeholder="Ingrese id escuela"><br>
    <input type="text" name="email" placeholder="Ingrese email"><br>
    <input type="submit" value="Guardar">
</form>
<?php
if (!empty($_POST)) {
    $username   = trim($_POST["username"]);
    $password   = $_POST["password"];
    $nombres    = trim($_POST["nombres"]);
    $apellidos  = trim($_POST["apellidos"]);
    $tipo       = trim($_POST["tipo"]);
    $id_escuela = trim($_POST["id_escuela"]);
    $email      = trim($_POST["email"]);

    $errores = 0;

    if ($username === "") {
        echo "Ingrese username<br>";
        $errores++;
    }

    if (strlen($password) < 8) {
        echo "La contraseña debe tener al menos 8 caracteres<br>";
        $errores++;
    }

    if ($nombres === "" || $apellidos === "") {
        echo "Ingrese nombres y apellidos<br>";
        $errores++;
    }

    if ($tipo === "") {
        echo "Ingrese el tipo<br>";
        $errores++;
    }

    if (filter_var($id_escuela, FILTER_VALIDATE_INT) === false) {
        echo "Ingrese un id de escuela válido<br>";
        $errores++;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Ingrese un correo válido<br>";
        $errores++;
    }

    if ($errores == 0) {
        require_once "/modelos/Conn.php";
        $conn = new Conn();
        $conexion = $conn->conectar();

        $stmt = $conexion->prepare(
            "INSERT INTO usuario (username, password, nombres, apellidos, tipo, id_escuela, email)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        try {
            $stmt->execute([$username, $password, $nombres, $apellidos, $tipo, (int)$id_escuela, $email]);
            echo "Registro guardado";
        } catch (PDOException $e) {
            echo "Error al guardar: " . $e->getMessage();
        }

        $conn->cerrar();
    }
}