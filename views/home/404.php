<?php $pageTitle = '404 - Pàgina no trobada'; require __DIR__ . '/../layouts/header.php'; ?>
<div class="empty-state error-state">
    <div class="empty-icon text-danger"><i class="bi bi-exclamation-circle"></i></div>
    <span class="badge text-bg-danger mb-3">ERROR 404</span>
    <h1 class="fw-bold">Pàgina no trobada</h1>
    <p class="text-secondary">Ups! Aquesta pàgina o tasca no existeix.</p>
    <div class="d-flex justify-content-center gap-2"><a class="btn btn-primary" href="<?= htmlspecialchars(Router::url('/')) ?>"><i class="bi bi-house me-1"></i>Tornar a l’inici</a><a class="btn btn-outline-secondary" href="<?= htmlspecialchars(Router::url('/tasques')) ?>">Veure tasques</a></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
