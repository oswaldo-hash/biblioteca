<?php
class AuthController {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            $this->redirectBasedOnRole();
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT id, password_hash, rol_id FROM usuarios WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['rol_id'] = $user['rol_id'];
                $_SESSION['username'] = $username;
                $this->redirectBasedOnRole();
            } else {
                $error = "Usuario o contraseña incorrectos.";
                require_once __DIR__ . '/../views/auth/login.php';
            }
        } else {
            header("Location: index.php?action=login");
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }

    private function redirectBasedOnRole() {
        if ($_SESSION['rol_id'] == 1) { // Admin
            header("Location: index.php?action=admin_dashboard");
        } else { // Bibliotecario
            header("Location: index.php?action=librarian_dashboard");
        }
        exit;
    }
}
