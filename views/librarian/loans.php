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
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_members"><i class="bi bi-person-badge me-2"></i> Miembros</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?action=librarian_loans"><i class="bi bi-journal-arrow-up me-2"></i> Préstamos</a></li>
                </ul>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h2 class="page-title mb-0 border-0">Gestión de Préstamos</h2>
                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#addLoanModal">
                    <i class="bi bi-plus-circle"></i> Registrar Préstamo
                </button>
            </div>

            <div class="table-responsive bg-white p-3 rounded shadow-sm">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Libro</th>
                            <th>Miembro</th>
                            <th>Fecha Préstamo</th>
                            <th>Devolución Esperada</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($prestamos as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['libro']) ?></strong></td>
                            <td><?= htmlspecialchars($p['miembro']) ?></td>
                            <td><?= $p['fecha_prestamo'] ?></td>
                            <td><?= $p['fecha_devolucion_esperada'] ?></td>
                            <td>
                                <?php if($p['estado'] == 'activo'): ?>
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Activo</span>
                                <?php elseif($p['estado'] == 'devuelto'): ?>
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Devuelto (<?= $p['fecha_devuelto'] ?>)</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Atrasado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($p['estado'] == 'activo'): ?>
                                <form action="index.php?action=librarian_loans" method="POST" style="display:inline;">
                                    <input type="hidden" name="action_type" value="return_loan">
                                    <input type="hidden" name="prestamo_id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-success">Registrar Devolución</button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($prestamos)): ?>
                        <tr><td colspan="6" class="text-center text-muted">No hay préstamos registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Add Loan Modal -->
<div class="modal fade" id="addLoanModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-top border-danger border-4">
      <div class="modal-header">
        <h5 class="modal-title">Registrar Nuevo Préstamo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php?action=librarian_loans" method="POST">
          <div class="modal-body">
              <input type="hidden" name="action_type" value="create_loan">
              <div class="mb-3">
                  <label class="form-label">Seleccionar Libro</label>
                  <select name="libro_id" class="form-select" required>
                      <option value="">Buscar libro...</option>
                      <?php foreach($libros as $l): ?>
                      <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['titulo']) ?></option>
                      <?php endforeach; ?>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Seleccionar Miembro</label>
                  <select name="miembro_id" class="form-select" required>
                      <option value="">Buscar miembro...</option>
                      <?php foreach($miembros as $m): ?>
                      <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre_completo']) ?> (<?= htmlspecialchars($m['matricula']) ?>)</option>
                      <?php endforeach; ?>
                  </select>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger">Confirmar Préstamo</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
