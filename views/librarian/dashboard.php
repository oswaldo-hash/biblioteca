<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar d-md-block collapse" id="sidebarMenu">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <?php if($_SESSION['rol_id'] == 1): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=admin_dashboard">
                            <i class="bi bi-speedometer2 me-2"></i> Admin Dashboard
                        </a>
                    </li>
                    <?php endif; ?>
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-2 mb-1 text-muted">
                        <span>Librería</span>
                    </h6>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?action=librarian_dashboard">
                            <i class="bi bi-house me-2"></i> Inicio Bibliotecario
                        </a>
                    </li>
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
            <h2 class="page-title">Dashboard Bibliotecario</h2>
            
            <div class="row mt-4">
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm border-0 border-top border-primary border-4">
                        <div class="card-body text-center">
                            <h1 class="display-4 text-primary"><i class="bi bi-book"></i></h1>
                            <h5 class="card-title">Catálogo</h5>
                            <a href="index.php?action=librarian_books" class="btn btn-outline-primary mt-2 w-100">Gestionar Libros</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm border-0 border-top border-info border-4">
                        <div class="card-body text-center">
                            <h1 class="display-4 text-info"><i class="bi bi-search"></i></h1>
                            <h5 class="card-title">Buscador</h5>
                            <a href="index.php?action=librarian_search_books" class="btn btn-outline-info mt-2 w-100">Buscar Libros</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm border-0 border-top border-danger border-4">
                        <div class="card-body text-center">
                            <h1 class="display-4 text-danger"><i class="bi bi-journal-arrow-up"></i></h1>
                            <h5 class="card-title">Préstamos</h5>
                            <a href="index.php?action=librarian_loans" class="btn btn-outline-danger mt-2 w-100">Gestionar Préstamos</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm border-0 border-top border-secondary border-4">
                        <div class="card-body text-center">
                            <h1 class="display-4 text-secondary"><i class="bi bi-people"></i></h1>
                            <h5 class="card-title">Miembros</h5>
                            <a href="index.php?action=librarian_members" class="btn btn-outline-secondary mt-2 w-100">Gestionar Miembros</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
