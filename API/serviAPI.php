<?php

require_once "modelos/Conn.php";
require_once "controladores/UsuarioController.php";
$metodo = $_SERVER["REQUEST_METHOD"];

switch ($metodo) {
    case 'GET':
        $conn = new Conn();
        $conexion = $conn->conectar();
        $sql = "SELECT username, nombres, apellidos FROM usuario";
        $resultado = $conexion->query($sql);
        $conn->cerrar();
        echo json_encode([
            "mensaje" => "Método GET recibido",
            "datos" => $resultado->fetchAll(PDO::FETCH_ASSOC)]);
        break;
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';
        $nombres = $data['nombres'] ?? '';
        $apellidos = $data['apellidos'] ?? '';
        $tipo = $data['tipo'] ?? '';
        $idEscuela = $data['id_escuela'] ?? '';
        $uc = new UsuarioController();
        $mensaje = $uc->registrar($username, $password, $nombres, $apellidos, $tipo, $data['email'] ?? '', $idEscuela);
        echo json_encode([
            "mensaje" => "Método POST recibido",
            "mensaje_registro" => $mensaje]);
        break;
    default:
        http_response_code(405);
        echo json_encode(["mensaje" => "Método no permitido"]);
        break;
}