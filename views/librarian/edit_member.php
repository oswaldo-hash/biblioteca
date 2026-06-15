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
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_books"><i class="bi bi-book me-2"></i> Libros</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?action=librarian_members"><i class="bi bi-person-badge me-2"></i> Miembros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_loans"><i class="bi bi-journal-arrow-up me-2"></i> Préstamos</a></li>
                </ul>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <h2 class="page-title">Editar Miembro</h2>

            <div class="card shadow-sm border-0" style="max-width: 500px;">
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="index.php?action=librarian_edit_member&id=<?= $miembro['id'] ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="nombre_completo" class="form-control" value="<?= htmlspecialchars($miembro['nombre_completo']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Matrícula Universitaria (Solo números, máx. 11 dígitos)</label>
                            <input type="text" name="matricula" class="form-control" value="<?= htmlspecialchars($miembro['matricula']) ?>" required pattern="\d{1,11}" maxlength="11" oninput="this.value = this.value.replace(/[^0-9]/g, '');" title="La matrícula debe contener solo números y un máximo de 11 caracteres.">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Carrera</label>
                            <input type="text" name="carrera" class="form-control" value="<?= htmlspecialchars($miembro['carrera']) ?>" placeholder="Ej. Ingeniería de Sistemas">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($miembro['email']) ?>">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cambios</button>
                            <a href="index.php?action=librarian_members" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
