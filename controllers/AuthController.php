<?php
class AuthController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_level'] = $user['level'];
                
                redirect('?route=dashboard');
            } else {
                $error = "Credenciais inválidas ou usuário inativo.";
                require '../views/auth/login.php';
            }
        } else {
            require '../views/auth/login.php';
        }
    }

    public function logout() {
        session_destroy();
        redirect('?route=login');
    }
}
