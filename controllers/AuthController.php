<?php
// controllers/AuthController.php
require_once 'config/database.php';
require_once 'models/User.php';

class AuthController {
    
    public function showLogin() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }
        require_once 'views/login.php';
    }

    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $_SESSION['error_message'] = "Por favor, complete todos los campos.";
                header('Location: /login');
                exit;
            }

            try {
                $db = getDBConnection();
                $userModel = new User($db);
                $user = $userModel->findByEmail($email);

                // Verificando contraseña (asume password_hash en BD)
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    header('Location: /dashboard');
                    exit;
                } else {
                    $_SESSION['error_message'] = "Credenciales incorrectas.";
                    header('Location: /login');
                    exit;
                }

            } catch (Exception $e) {
                $_SESSION['error_message'] = "Error del servidor: " . $e->getMessage();
                header('Location: /login');
                exit;
            }
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: /login');
        exit;
    }
}
?>
