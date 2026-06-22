<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-book-half me-2"></i>Biblioteca UPEM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if(isset($_SESSION['user_id'])): ?>
                <form action="index.php" method="GET" class="d-flex mx-auto my-2 my-lg-0 search-nav-form" style="max-width: 400px; width: 100%;">
                    <input type="hidden" name="action" value="librarian_search_books">
                    <div class="input-group search-nav-input-group">
                        <input type="text" name="q" class="form-control bg-light border-0 ps-3" placeholder="Buscar libros (título, autor, ISBN)..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                        <button class="btn btn-light border-0 px-3 text-primary" type="submit" title="Buscar libro">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            <?php endif; ?>
            <ul class="navbar-nav ms-auto">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <span class="nav-link"><i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['username']) ?> (<?= $_SESSION['rol_id'] == 1 ? 'Admin' : 'Bibliotecario' ?>)</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white bg-danger fw-bold rounded px-3 ms-2" href="index.php?action=logout"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
