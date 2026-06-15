<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-book-half me-2"></i>Biblioteca UPEM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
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
