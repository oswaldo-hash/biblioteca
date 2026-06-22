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
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_search_books"><i class="bi bi-search me-2"></i> Buscar Libros</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?action=librarian_members"><i class="bi bi-person-badge me-2"></i> Miembros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_loans"><i class="bi bi-journal-arrow-up me-2"></i> Préstamos</a></li>
                </ul>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h2 class="page-title mb-0 border-0">Gestión de Miembros</h2>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                    <i class="bi bi-plus-circle"></i> Registrar Miembro
                </button>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="table-responsive bg-white p-3 rounded shadow-sm">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Matrícula</th>
                            <th>Carrera</th>
                            <th>Email</th>
                            <?php if ($_SESSION['rol_id'] == 1): ?>
                            <th>Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($miembros as $miembro): ?>
                        <tr>
                            <td><?= $miembro['id'] ?></td>
                            <td><strong><?= htmlspecialchars($miembro['nombre_completo']) ?></strong></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($miembro['matricula']) ?></span></td>
                            <td><?= htmlspecialchars($miembro['carrera']) ?></td>
                            <td><?= htmlspecialchars($miembro['email']) ?></td>
                            <?php if ($_SESSION['rol_id'] == 1): ?>
                            <td>
                                <a href="index.php?action=librarian_edit_member&id=<?= $miembro['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                                <form action="index.php?action=librarian_delete_member&id=<?= $miembro['id'] ?>" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este miembro?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($miembros)): ?>
                        <tr><td colspan="<?= $_SESSION['rol_id'] == 1 ? 6 : 5 ?>" class="text-center text-muted">No hay miembros registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-top border-primary border-4">
      <div class="modal-header">
        <h5 class="modal-title">Registrar Nuevo Miembro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php?action=librarian_members" method="POST">
          <div class="modal-body">
              <input type="hidden" name="action_type" value="create_member">
              <div class="mb-3">
                  <label class="form-label">Nombre Completo</label>
                  <input type="text" name="nombre_completo" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Matrícula Universitaria (Solo números, máx. 11 dígitos)</label>
                  <input type="text" name="matricula" class="form-control" required pattern="\d{1,11}" maxlength="11" oninput="this.value = this.value.replace(/[^0-9]/g, '');" title="La matrícula debe contener solo números y un máximo de 11 caracteres.">
              </div>
              <div class="mb-3">
                  <label class="form-label">Carrera</label>
                  <input type="text" name="carrera" class="form-control" placeholder="Ej. Ingeniería de Sistemas">
              </div>
              <div class="mb-3">
                  <label class="form-label">Correo Electrónico</label>
                  <input type="email" name="email" class="form-control">
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary">Guardar Miembro</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
