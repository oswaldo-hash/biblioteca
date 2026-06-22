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
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_search_books"><i class="bi bi-search me-2"></i> Buscar Libros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_members"><i class="bi bi-person-badge me-2"></i> Miembros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_loans"><i class="bi bi-journal-arrow-up me-2"></i> Préstamos</a></li>
                </ul>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h2 class="page-title mb-0 border-0">Gestión de Libros</h2>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-tags"></i> Agregar Categoría
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">
                        <i class="bi bi-plus-circle"></i> Agregar Libro
                    </button>
                </div>
            </div>

            <div class="table-responsive bg-white p-3 rounded shadow-sm">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>ISBN</th>
                            <th>Año</th>
                            <th>Categoría</th>
                            <th>Copias Totales</th>
                            <?php if ($_SESSION['rol_id'] == 1): ?>
                            <th>Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($libros as $libro): ?>
                        <tr>
                            <td><?= $libro['id'] ?></td>
                            <td><strong><?= htmlspecialchars($libro['titulo']) ?></strong></td>
                            <td><?= htmlspecialchars($libro['isbn']) ?></td>
                            <td><?= $libro['anio_publicacion'] ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($libro['categoria']) ?></span></td>
                            <td><?= $libro['copias_totales'] ?></td>
                            <?php if ($_SESSION['rol_id'] == 1): ?>
                            <td>
                                <a href="index.php?action=librarian_edit_book&id=<?= $libro['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                                <form action="index.php?action=librarian_delete_book&id=<?= $libro['id'] ?>" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este libro del catálogo?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($libros)): ?>
                        <tr><td colspan="<?= $_SESSION['rol_id'] == 1 ? 7 : 6 ?>" class="text-center text-muted">No hay libros registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Add Book Modal -->
<div class="modal fade" id="addBookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-top border-primary border-4">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Nuevo Libro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php?action=librarian_books" method="POST">
          <div class="modal-body">
              <input type="hidden" name="action_type" value="create_book">
              <div class="mb-3">
                  <label class="form-label">Título</label>
                  <input type="text" name="titulo" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">ISBN</label>
                  <input type="text" name="isbn" class="form-control">
              </div>
              <div class="row mb-3">
                  <div class="col-md-6">
                      <label class="form-label">Año de Publicación</label>
                      <input type="number" name="anio" class="form-control">
                  </div>
                  <div class="col-md-6">
                      <label class="form-label">Copias Totales</label>
                      <input type="number" name="copias" class="form-control" value="1" min="1" required>
                  </div>
              </div>
              <div class="mb-3">
                  <label class="form-label">Categoría</label>
                  <select name="categoria_id" class="form-select">
                      <option value="">Seleccione...</option>
                      <?php foreach($categorias as $cat): ?>
                      <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                      <?php endforeach; ?>
                  </select>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary">Guardar Libro</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-top border-primary border-4">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Nueva Categoría</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php?action=librarian_books" method="POST">
          <div class="modal-body">
              <input type="hidden" name="action_type" value="create_category">
              <div class="mb-3">
                  <label class="form-label">Nombre de la Categoría</label>
                  <input type="text" name="nombre" class="form-control" required placeholder="Ej. Historia, Novela, Arte...">
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary">Guardar Categoría</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
