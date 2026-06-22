<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar (Omitted for brevity, assume included via a component later or duplicate for now) -->
        <div class="col-md-3 col-lg-2 sidebar d-md-block collapse" id="sidebarMenu">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="index.php?action=admin_dashboard"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?action=admin_users"><i class="bi bi-people me-2"></i> Usuarios</a></li>
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span>Librería</span>
                    </h6>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_books"><i class="bi bi-book me-2"></i> Libros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_search_books"><i class="bi bi-search me-2"></i> Buscar Libros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_members"><i class="bi bi-person-badge me-2"></i> Miembros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_loans"><i class="bi bi-journal-arrow-up me-2"></i> Préstamos</a></li>
                </ul>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                <h2 class="page-title">Gestión de Usuarios</h2>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="index.php?action=admin_create_user" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle"></i> Nuevo Usuario
                    </a>
                </div>
            </div>

            <div class="table-responsive bg-white p-3 rounded shadow-sm">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($usuarios as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><span class="fw-bold"><?= htmlspecialchars($u['username']) ?></span></td>
                            <td><span class="badge <?= $u['rol'] == 'Admin' ? 'bg-danger' : 'bg-primary' ?>"><?= htmlspecialchars($u['rol']) ?></span></td>
                            <td>
                                <a href="index.php?action=admin_edit_user&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <form action="index.php?action=admin_delete_user&id=<?= $u['id'] ?>" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
