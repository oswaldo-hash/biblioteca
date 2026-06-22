<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Dinámico -->
        <div class="col-md-3 col-lg-2 sidebar d-md-block collapse" id="sidebarMenu">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <?php if($_SESSION['rol_id'] == 1): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=admin_dashboard">
                                <i class="bi bi-speedometer2 me-2"></i> Admin Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=admin_users">
                                <i class="bi bi-people me-2"></i> Usuarios
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=librarian_dashboard">
                                <i class="bi bi-house me-2"></i> Inicio
                            </a>
                        </li>
                    <?php endif; ?>
                    <h6 class="sidebar-heading px-3 mt-2 mb-1 text-muted"><span>Librería</span></h6>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_books"><i class="bi bi-book me-2"></i> Libros</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?action=librarian_search_books"><i class="bi bi-search me-2"></i> Buscar Libros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_members"><i class="bi bi-person-badge me-2"></i> Miembros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=librarian_loans"><i class="bi bi-journal-arrow-up me-2"></i> Préstamos</a></li>
                </ul>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content-wrapper">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h2 class="page-title mb-0 border-0">Buscador de Libros</h2>
            </div>

            <!-- Filtro de Categorías Ligero -->
            <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white rounded shadow-sm">
                <form action="index.php" method="GET" class="d-flex align-items-center gap-3 w-100" id="categoryFilterForm">
                    <input type="hidden" name="action" value="librarian_search_books">
                    <input type="hidden" name="q" value="<?= htmlspecialchars($query) ?>">
                    
                    <div class="d-flex align-items-center gap-2">
                        <label for="category-select" class="text-nowrap mb-0 fw-semibold"><i class="bi bi-funnel text-primary me-1"></i> Filtrar por Categoría:</label>
                        <select id="category-select" name="categoria_id" class="form-select form-select-sm" onchange="document.getElementById('categoryFilterForm').submit();" style="width: auto; min-width: 200px;">
                            <option value="">Todas las categorías</option>
                            <?php foreach($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $categoria_id == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if ($query !== '' || $categoria_id !== ''): ?>
                        <div class="ms-auto d-flex align-items-center gap-2">
                            <?php if ($query !== ''): ?>
                                <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">
                                    Buscando: "<?= htmlspecialchars($query) ?>"
                                </span>
                            <?php endif; ?>
                            <a href="index.php?action=librarian_search_books" class="btn btn-sm btn-outline-danger" title="Limpiar todos los filtros y búsqueda">
                                <i class="bi bi-x-circle me-1"></i> Limpiar Todo
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Resultados -->
            <?php if (!empty($query) || !empty($categoria_id)): ?>
                <div class="mb-3 text-muted">
                    Se encontraron <strong><?= count($libros) ?></strong> resultado(s) para tu búsqueda.
                </div>
            <?php endif; ?>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach($libros as $libro): 
                    $prestadas = (int)$libro['copias_prestadas'];
                    $totales = (int)$libro['copias_totales'];
                    $disponibles = $totales - $prestadas;
                    $isAvailable = $disponibles > 0;
                ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 search-book-card <?= $isAvailable ? 'available' : 'borrowed' ?>">
                            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-3 px-3 pb-0">
                                <span class="badge bg-light text-dark border"><?= htmlspecialchars($libro['categoria'] ?? 'Sin Categoría') ?></span>
                                <small class="text-muted"><i class="bi bi-calendar-event me-1"></i><?= $libro['anio_publicacion'] ? htmlspecialchars($libro['anio_publicacion']) : 'N/A' ?></small>
                            </div>
                            <div class="card-body px-3 py-3 d-flex flex-column">
                                <h5 class="card-title fw-bold text-dark mb-2"><?= htmlspecialchars($libro['titulo']) ?></h5>
                                
                                <p class="card-text text-muted mb-2 small">
                                    <i class="bi bi-person-fill me-1"></i> 
                                    <strong>Autores:</strong> <?= htmlspecialchars($libro['autores'] ? $libro['autores'] : 'No registrado') ?>
                                </p>
                                
                                <p class="card-text text-muted mb-3 small">
                                    <i class="bi bi-upc-scan me-1"></i> 
                                    <strong>ISBN:</strong> <?= htmlspecialchars($libro['isbn'] ? $libro['isbn'] : 'N/A') ?>
                                </p>
                                
                                <div class="mt-auto">
                                    <?php if ($isAvailable): ?>
                                        <div class="status-box status-available p-2 rounded d-flex align-items-center gap-2">
                                            <span class="status-indicator-dot bg-success"></span>
                                            <div>
                                                <div class="fw-bold text-success small">Disponible</div>
                                                <div class="text-muted extra-small"><?= $disponibles ?> de <?= $totales ?> copias libres</div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="status-box status-borrowed p-2 rounded d-flex align-items-center gap-2">
                                            <span class="status-indicator-dot bg-danger"></span>
                                            <div>
                                                <div class="fw-bold text-danger small">Prestado</div>
                                                <div class="text-muted extra-small">Todas las copias en préstamo (<?= $totales ?>)</div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($libros)): ?>
                    <div class="col-12 w-100 text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-journal-x display-1"></i>
                            <h4 class="mt-3">No se encontraron libros</h4>
                            <p>Intenta con otros términos de búsqueda o filtros.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
