<?php
// controllers/AuthController.php

class AuthController {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validamos que los campos existan y no estén vacíos
            if (!isset($_POST['username']) || !isset($_POST['password']) || 
                empty(trim($_POST['username'])) || empty(trim($_POST['password']))) {
                
                $error = "Por favor, complete todos los campos.";
                require_once 'views/auth/login.php';
                return;
            }

            // Aplicamos trim para limpiar espacios en blanco, manteniendo tus variables
            $user = trim($_POST['username']);
            $pass = $_POST['password'];

            // 1. Buscamos al usuario en la base de datos
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE username = :user");
            $stmt->execute([':user' => $user]);
            $usuario = $stmt->fetch();

            // 2. Verificamos si existe y si la contraseña es correcta (usando el hash)
            if ($usuario && password_verify($pass, $usuario['password_hash'])) {
                // Validación de sesión activa para evitar duplicidad
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION['user_id'] = $usuario['id_usuario'];
                $_SESSION['username'] = $usuario['username'];
                $_SESSION['nombre'] = $usuario['nombre_completo'];
                $_SESSION['rol'] = $usuario['id_rol'];
                
                // Redirección limpia al dashboard
                header("Location: dashboard");
                exit();
            } else {
                $error = "Usuario o contraseña incorrectos";
                require_once 'views/auth/login.php';
            }
        } else {
            require_once 'views/auth/login.php';
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset(); // Limpia las variables de sesión
        session_destroy();
        // Redirección limpia al login
        header("Location: login");
        exit();
    }
}
?>