<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar d-md-block collapse" id="sidebarMenu">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php?action=admin_dashboard">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=admin_users">
                            <i class="bi bi-people me-2"></i> Usuarios
                        </a>
                    </li>
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span>Librería</span>
                    </h6>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=librarian_books">
                            <i class="bi bi-book me-2"></i> Libros
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=librarian_search_books">
                            <i class="bi bi-search me-2"></i> Buscar Libros
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=librarian_members">
                            <i class="bi bi-person-badge me-2"></i> Miembros
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=librarian_loans">
                            <i class="bi bi-journal-arrow-up me-2"></i> Préstamos
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <h2 class="page-title">Dashboard Administrador</h2>
            
            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h1 class="display-4 text-primary"><i class="bi bi-people-fill"></i></h1>
                            <h5 class="card-title">Gestión de Usuarios</h5>
                            <p class="card-text text-muted">Administra administradores y bibliotecarios.</p>
                            <a href="index.php?action=admin_users" class="btn btn-primary">Ir a Usuarios</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h1 class="display-4 text-danger"><i class="bi bi-book-half"></i></h1>
                            <h5 class="card-title">Gestión de Libros</h5>
                            <p class="card-text text-muted">Añade y administra el catálogo.</p>
                            <a href="index.php?action=librarian_books" class="btn btn-outline-danger">Ir a Libros</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
