<?php

require_once __DIR__ . "/../modelos/Usuario.php";

class UsuarioController{
    public function mostrar(){
        $usuario = new Usuario();
        return $usuario->mostrar();
    }
    public function registrar($username, $password, $nombres, $apellidos, $tipo, $email, $id_escuela){
        $usuario = new Usuario();
        $resultado = $usuario->registrar($username, $password, $nombres, $apellidos, $tipo, $email, $id_escuela);
        return $resultado->rowCount() > 0 ? "Registro guardado" : "No se pudo guardar";
    }
}