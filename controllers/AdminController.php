<?php
class AdminController {
    public function dashboard() {
        $this->checkAdmin();
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function users() {
        $this->checkAdmin();
        $pdo = getDB();
        $stmt = $pdo->query("SELECT u.id, u.username, r.nombre as rol FROM usuarios u JOIN roles r ON u.rol_id = r.id");
        $usuarios = $stmt->fetchAll();
        require_once __DIR__ . '/../views/admin/users.php';
    }

    public function createUser() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $rol_id = $_POST['rol_id'] ?? 2; // Default to Bibliotecario

            if ($username && $password) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pdo = getDB();
                try {
                    $stmt = $pdo->prepare("INSERT INTO usuarios (username, password_hash, rol_id) VALUES (?, ?, ?)");
                    $stmt->execute([$username, $hash, $rol_id]);
                    header("Location: index.php?action=admin_users");
                    exit;
                } catch (\PDOException $e) {
                    $error = "Error al crear usuario (quizás el nombre de usuario ya existe).";
                }
            }
        }
        $pdo = getDB();
        $roles = $pdo->query("SELECT * FROM roles")->fetchAll();
        require_once __DIR__ . '/../views/admin/create_user.php';
    }

    public function editUser() {
        $this->checkAdmin();
        $pdo = getDB();
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=admin_users");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $rol_id = $_POST['rol_id'] ?? 2;

            if ($username) {
                try {
                    if ($password) {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE usuarios SET username = ?, password_hash = ?, rol_id = ? WHERE id = ?");
                        $stmt->execute([$username, $hash, $rol_id, $id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE usuarios SET username = ?, rol_id = ? WHERE id = ?");
                        $stmt->execute([$username, $rol_id, $id]);
                    }
                    header("Location: index.php?action=admin_users");
                    exit;
                } catch (\PDOException $e) {
                    $error = "Error al actualizar usuario (quizás el nombre de usuario ya existe).";
                }
            }
        }

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if (!$user) {
            header("Location: index.php?action=admin_users");
            exit;
        }

        $roles = $pdo->query("SELECT * FROM roles")->fetchAll();
        require_once __DIR__ . '/../views/admin/edit_user.php';
    }

    public function deleteUser() {
        $this->checkAdmin();
        $pdo = getDB();
        $id = $_GET['id'] ?? null;

        if ($id && $id != $_SESSION['user_id'] && $_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
                $stmt->execute([$id]);
            } catch (\PDOException $e) {
                // Silently redirect if deletion fails (e.g., integrity constraint)
            }
        }
        header("Location: index.php?action=admin_users");
        exit;
    }

    private function checkAdmin() {
        if (!isset($_SESSION['user_id']) || $_SESSION['rol_id'] != 1) {
            header("Location: index.php?action=login");
            exit;
        }
    }
}
