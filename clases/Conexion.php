<?php
class Conexion {
    public function conectar(){
        $host = "localhost";
        $usuario = "root";   // en XAMPP por defecto
        $password = "";      // vacío
        $base = "agenda";

        $conexion = mysqli_connect(
            $host,
            $usuario,
            $password,
            $base
        );

        return $conexion;
    }
}
