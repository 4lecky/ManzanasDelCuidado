<?php
require_once __DIR__ . '/../model/AuthModel.php';
require_once __DIR__ . '/../config/db.php';
class AuthController
{
    private $Auth;

    public function __construct($pdo)
    {
        $this->Auth = new AuthModel($pdo);
        session_start();
    }

    public function registrar()
    {

        $data = [
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'],
            'telefono' => $_POST['telefono'],
            'email' => $_POST['email'],
            'tipo_documento' => $_POST['tipo_documento'],
            'documento' => $_POST['documento'],
            'password' => $_POST['password'],

        ];

        $this->Auth->registrar($data);
        header('Location: ../views/login.php'); 
        exit();

    }

    // POST: email, password
    public function login()
    {
        $usuarioC = $this->Auth->login($_POST['correo'], $_POST['contrasena']);

        if ($usuarioC){
            $_SESSION['usuario'] = $usuarioC;
            header('Location: ../views/home.php');
            exit();
        } else {
            $_SESSION['error'] = 'Credenciales inválidas.';
            header('Location: ../views/login.php');
            exit();

        }
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: ../views/login.php');
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../config/db.php';
    $controller = new AuthController($pdo);

    $action = $_GET['action'] ?? '';

    if ($action === 'registrar') {
        $controller->registrar();
    } elseif ($action === 'login') {
        $controller->login();
    } elseif ($action === 'logout') {
        $controller->logout();
    } else {
        http_response_code(400);
        echo "Acción no válida.";
    }
}