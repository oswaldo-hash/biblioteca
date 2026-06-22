<?php
class LibrarianController {
    public function dashboard() {
        $this->checkLibrarianOrAdmin();
        require_once __DIR__ . '/../views/librarian/dashboard.php';
    }

    public function books() {
        $this->checkLibrarianOrAdmin();
        $pdo = getDB();
        $libros = $pdo->query("SELECT l.*, c.nombre as categoria FROM libros l LEFT JOIN categorias c ON l.categoria_id = c.id")->fetchAll();
        $categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type'])) {
            if ($_POST['action_type'] == 'create_book') {
                $titulo = $_POST['titulo'];
                $isbn = $_POST['isbn'];
                $anio = $_POST['anio'];
                $categoria_id = $_POST['categoria_id'] ? $_POST['categoria_id'] : null;
                $copias = $_POST['copias'];
                
                $stmt = $pdo->prepare("INSERT INTO libros (titulo, isbn, anio_publicacion, categoria_id, copias_totales) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$titulo, $isbn, $anio, $categoria_id, $copias]);
                header("Location: index.php?action=librarian_books");
                exit;
            } elseif ($_POST['action_type'] == 'create_category') {
                $nombre = trim($_POST['nombre']);
                if ($nombre !== '') {
                    $stmt = $pdo->prepare("INSERT INTO categorias (nombre) VALUES (?)");
                    $stmt->execute([$nombre]);
                }
                header("Location: index.php?action=librarian_books");
                exit;
            }
        }

        require_once __DIR__ . '/../views/librarian/books.php';
    }

    public function searchBooks() {
        $this->checkLibrarianOrAdmin();
        $pdo = getDB();
        
        $query = isset($_GET['q']) ? trim($_GET['q']) : '';
        $categoria_id = isset($_GET['categoria_id']) ? trim($_GET['categoria_id']) : '';
        
        $sql = "SELECT l.id, l.titulo, l.isbn, l.anio_publicacion, l.copias_totales,
                       c.nombre as categoria,
                       (SELECT GROUP_CONCAT(a2.nombre SEPARATOR ', ') 
                        FROM libro_autores la2 
                        JOIN autores a2 ON la2.autor_id = a2.id 
                        WHERE la2.libro_id = l.id) as autores,
                       (SELECT COUNT(*) FROM prestamos p WHERE p.libro_id = l.id AND p.fecha_devuelto IS NULL) as copias_prestadas
                FROM libros l
                LEFT JOIN categorias c ON l.categoria_id = c.id
                WHERE 1=1";
        
        $params = [];
        
        if ($query !== '') {
            $sql .= " AND (l.titulo LIKE ? 
                        OR l.isbn LIKE ? 
                        OR c.nombre LIKE ? 
                        OR l.id IN (
                            SELECT la.libro_id 
                            FROM libro_autores la 
                            JOIN autores a ON la.autor_id = a.id 
                            WHERE a.nombre LIKE ?
                        ))";
            $searchVal = "%$query%";
            $params[] = $searchVal;
            $params[] = $searchVal;
            $params[] = $searchVal;
            $params[] = $searchVal;
        }
        
        if ($categoria_id !== '') {
            $sql .= " AND l.categoria_id = ?";
            $params[] = (int)$categoria_id;
        }
        
        $sql .= " ORDER BY l.titulo ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $libros = $stmt->fetchAll();
        
        $categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC")->fetchAll();
        
        require_once __DIR__ . '/../views/librarian/search.php';
    }

    public function members() {
        $this->checkLibrarianOrAdmin();
        $pdo = getDB();
        $miembros = $pdo->query("SELECT * FROM miembros")->fetchAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type']) && $_POST['action_type'] == 'create_member') {
            $nombre = $_POST['nombre_completo'];
            $matricula = $_POST['matricula'];
            $carrera = $_POST['carrera'] ?? '';
            $email = $_POST['email'];
            
            if (!preg_match('/^\d{1,11}$/', $matricula)) {
                $error = "La matrícula debe contener solo números y un máximo de 11 caracteres.";
            } else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO miembros (nombre_completo, matricula, carrera, email) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$nombre, $matricula, $carrera, $email]);
                    header("Location: index.php?action=librarian_members");
                    exit;
                } catch (\PDOException $e) {
                    $error = "Error al crear miembro (quizás la matrícula ya está en uso).";
                }
            }
        }

        require_once __DIR__ . '/../views/librarian/members.php';
    }

    public function loans() {
        $this->checkLibrarianOrAdmin();
        $pdo = getDB();
        $prestamos = $pdo->query("
            SELECT p.*, l.titulo as libro, m.nombre_completo as miembro, u.username as bibliotecario
            FROM prestamos p
            JOIN libros l ON p.libro_id = l.id
            JOIN miembros m ON p.miembro_id = m.id
            JOIN usuarios u ON p.usuario_id = u.id
            ORDER BY p.fecha_prestamo DESC
        ")->fetchAll();
        
        $libros = $pdo->query("SELECT id, titulo FROM libros")->fetchAll();
        $miembros = $pdo->query("SELECT id, nombre_completo, matricula FROM miembros")->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type'])) {
            if ($_POST['action_type'] == 'create_loan') {
                $libro_id = $_POST['libro_id'];
                $miembro_id = $_POST['miembro_id'];
                $fecha_prestamo = date('Y-m-d');
                $fecha_devolucion_esperada = date('Y-m-d', strtotime('+14 days')); // 14 days loan
                
                $stmt = $pdo->prepare("INSERT INTO prestamos (libro_id, miembro_id, usuario_id, fecha_prestamo, fecha_devolucion_esperada, estado) VALUES (?, ?, ?, ?, ?, 'activo')");
                $stmt->execute([$libro_id, $miembro_id, $_SESSION['user_id'], $fecha_prestamo, $fecha_devolucion_esperada]);
                header("Location: index.php?action=librarian_loans");
                exit;
            } elseif ($_POST['action_type'] == 'return_loan') {
                $prestamo_id = $_POST['prestamo_id'];
                $stmt = $pdo->prepare("UPDATE prestamos SET estado = 'devuelto', fecha_devuelto = ? WHERE id = ?");
                $stmt->execute([date('Y-m-d'), $prestamo_id]);
                header("Location: index.php?action=librarian_loans");
                exit;
            }
        }

        require_once __DIR__ . '/../views/librarian/loans.php';
    }

    public function editMember() {
        $this->checkAdminOnly();
        $pdo = getDB();
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=librarian_members");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre_completo'] ?? '';
            $matricula = $_POST['matricula'] ?? '';
            $carrera = $_POST['carrera'] ?? '';
            $email = $_POST['email'] ?? '';

            if ($nombre && $matricula) {
                if (!preg_match('/^\d{1,11}$/', $matricula)) {
                    $error = "La matrícula debe contener solo números y un máximo de 11 caracteres.";
                } else {
                    try {
                        $stmt = $pdo->prepare("UPDATE miembros SET nombre_completo = ?, matricula = ?, carrera = ?, email = ? WHERE id = ?");
                        $stmt->execute([$nombre, $matricula, $carrera, $email, $id]);
                        header("Location: index.php?action=librarian_members");
                        exit;
                    } catch (\PDOException $e) {
                        $error = "Error al actualizar miembro (quizás la matrícula ya está en uso).";
                    }
                }
            }
        }

        $stmt = $pdo->prepare("SELECT * FROM miembros WHERE id = ?");
        $stmt->execute([$id]);
        $miembro = $stmt->fetch();

        if (!$miembro) {
            header("Location: index.php?action=librarian_members");
            exit;
        }

        require_once __DIR__ . '/../views/librarian/edit_member.php';
    }

    public function editBook() {
        $this->checkAdminOnly();
        $pdo = getDB();
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=librarian_books");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = $_POST['titulo'] ?? '';
            $isbn = $_POST['isbn'] ?? '';
            $anio = $_POST['anio'] ?? '';
            $categoria_id = $_POST['categoria_id'] ?? '';
            $copias = $_POST['copias'] ?? 1;

            if ($titulo) {
                try {
                    $stmt = $pdo->prepare("UPDATE libros SET titulo = ?, isbn = ?, anio_publicacion = ?, categoria_id = ?, copias_totales = ? WHERE id = ?");
                    $stmt->execute([$titulo, $isbn, $anio, $categoria_id ? $categoria_id : null, $copias, $id]);
                    header("Location: index.php?action=librarian_books");
                    exit;
                } catch (\PDOException $e) {
                    $error = "Error al actualizar el libro (quizás el ISBN ya está registrado).";
                }
            }
        }

        $stmt = $pdo->prepare("SELECT * FROM libros WHERE id = ?");
        $stmt->execute([$id]);
        $libro = $stmt->fetch();

        if (!$libro) {
            header("Location: index.php?action=librarian_books");
            exit;
        }

        $categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
        require_once __DIR__ . '/../views/librarian/edit_book.php';
    }

    public function deleteBook() {
        $this->checkAdminOnly();
        $pdo = getDB();
        $id = $_GET['id'] ?? null;

        if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $stmt = $pdo->prepare("DELETE FROM libros WHERE id = ?");
                $stmt->execute([$id]);
            } catch (\PDOException $e) {
                // Silently redirect if deletion fails (e.g. if the book has active loans)
            }
        }
        header("Location: index.php?action=librarian_books");
        exit;
    }

    public function deleteMember() {
        $this->checkAdminOnly();
        $pdo = getDB();
        $id = $_GET['id'] ?? null;

        if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $stmt = $pdo->prepare("DELETE FROM miembros WHERE id = ?");
                $stmt->execute([$id]);
            } catch (\PDOException $e) {
                // Silently redirect if deletion fails (e.g. if the member has active/past loans)
            }
        }
        header("Location: index.php?action=librarian_members");
        exit;
    }

    private function checkLibrarianOrAdmin() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    private function checkAdminOnly() {
        if (!isset($_SESSION['user_id']) || $_SESSION['rol_id'] != 1) {
            header("Location: index.php?action=login");
            exit;
        }
    }
}
