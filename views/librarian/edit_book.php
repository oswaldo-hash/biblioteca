<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar d-md-block collapse" id="sidebarMenu">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <?php if($_SESSION['rol_id'] == 1): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=admin_dashboard"><i class="bi bi-speedometer2 me-2"></i> Admin Dashboard</a></li>
                    <?php endif; ?>
                    <h6 class="sidebar-heading px-3 mt-2 mb-1 text-muted"><span>Librería</span></h6>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_dashboard"><i class="bi bi-house me-2"></i> Inicio</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?action=librarian_books"><i class="bi bi-book me-2"></i> Libros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_members"><i class="bi bi-person-badge me-2"></i> Miembros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_loans"><i class="bi bi-journal-arrow-up me-2"></i> Préstamos</a></li>
                </ul>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <h2 class="page-title">Editar Libro</h2>

            <div class="card shadow-sm border-0" style="max-width: 600px;">
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="index.php?action=librarian_edit_book&id=<?= $libro['id'] ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ISBN</label>
                            <input type="text" name="isbn" class="form-control" value="<?= htmlspecialchars($libro['isbn']) ?>">
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Año de Publicación</label>
                                <input type="number" name="anio" class="form-control" value="<?= htmlspecialchars($libro['anio_publicacion']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Copias Totales</label>
                                <input type="number" name="copias" class="form-control" value="<?= htmlspecialchars($libro['copias_totales']) ?>" min="1" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="categoria_id" class="form-select">
                                <option value="">Seleccione...</option>
                                <?php foreach($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $libro['categoria_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cambios</button>
                            <a href="index.php?action=librarian_books" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
