<?php

require_once __DIR__ . '/../config/db.php';

class AuthModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function registrar($data)
    {
        $sql = "INSERT INTO cuidadoras (
        nombre_cuidadora, apellido_cuidadora, telefono_cuidadora, correo_cuidadora, 
        tipo_documento_cuidadora, documento_cuidadora, password_hash
        )  VALUES (?,?,?,?,?,?,?)";

        $preparar = $this->pdo->prepare($sql);
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

        $params = [
            $data['nombre'],
            $data['apellido'],
            $data['telefono'],
            $data['email'],
            $data['tipo_documento'],
            $data['documento'],
            $data['password']
        ];

        return $preparar->execute($params);
    }

    public function login($email, $password)
    {
        $sql = "SELECT * FROM cuidadoras WHERE correo_cuidadora = ?";
        $preparar = $this->pdo->prepare($sql);
        $preparar->execute([$email]);
        $usuario = $preparar->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            unset($user['contraseña']); // No guardar nunca el hash en sesión
            return $usuario;
        }
        return false;
    }

}
