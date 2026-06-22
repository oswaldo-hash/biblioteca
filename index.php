<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Autocarga de controladores
spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

$action = $_GET['action'] ?? 'login';

$authController = new AuthController();
$adminController = new AdminController();
$librarianController = new LibrarianController();

switch ($action) {
    case 'login':
        $authController->login();
        break;
    case 'authenticate':
        $authController->authenticate();
        break;
    case 'logout':
        $authController->logout();
        break;
    // Rutas Admin
    case 'admin_dashboard':
        $adminController->dashboard();
        break;
    case 'admin_users':
        $adminController->users();
        break;
    case 'admin_create_user':
        $adminController->createUser();
        break;
    case 'admin_edit_user':
        $adminController->editUser();
        break;
    case 'admin_delete_user':
        $adminController->deleteUser();
        break;
    // Rutas Bibliotecario
    case 'librarian_dashboard':
        $librarianController->dashboard();
        break;
    case 'librarian_books':
        $librarianController->books();
        break;
    case 'librarian_search_books':
        $librarianController->searchBooks();
        break;
    case 'librarian_edit_book':
        $librarianController->editBook();
        break;
    case 'librarian_delete_book':
        $librarianController->deleteBook();
        break;
    case 'librarian_members':
        $librarianController->members();
        break;
    case 'librarian_edit_member':
        $librarianController->editMember();
        break;
    case 'librarian_delete_member':
        $librarianController->deleteMember();
        break;
    case 'librarian_loans':
        $librarianController->loans();
        break;
    default:
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['rol_id'] == 1) {
                header('Location: index.php?action=admin_dashboard');
            } else {
                header('Location: index.php?action=librarian_dashboard');
            }
        } else {
            header('Location: index.php?action=login');
        }
        exit;
}
