<form method="post" action="">
    <input type="text" name="username" placeholder="Ingrese username"><br>
    <input type="password" name="password" placeholder="Ingrese contraseña"><br>
    <input type="submit" value="Login">
</form>
<?php
if (!empty($_POST)) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    require_once __DIR__ . "/modelos/Conn.php";
    $conn = new Conn();
    $conexion = $conn->conectar();

    $stmt = $conexion->prepare("SELECT password FROM usuario WHERE username = ?");
    $stmt->execute([$username]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || $password !== $usuario["password"]) {
        echo "usuario y/o contraseña invalidos";
    } else {
        echo "acceso concedido";
    }
    $conn->cerrar();
}