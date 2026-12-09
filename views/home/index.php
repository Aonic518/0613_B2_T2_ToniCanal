<?php $pageTitle = 'Inici'; require __DIR__ . '/../layouts/header.php'; ?>
<div class="hero-card text-center">
    <div class="hero-icon"><i class="bi bi-check2-square"></i></div>
    <span class="eyebrow">ORGANITZA EL TEU DIA</span>
    <h1 class="display-5 fw-bold mt-2">Mini MVC</h1>
    <p class="lead text-secondary">El teu gestor de tasques senzill, clar i pràctic.</p>
    <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
        <a class="btn btn-primary btn-lg" href="<?= htmlspecialchars(Router::url('/tasques')) ?>"><i class="bi bi-list-task me-2"></i>Veure tasques</a>
        <a class="btn btn-success btn-lg" href="<?= htmlspecialchars(Router::url('/tasques/create')) ?>"><i class="bi bi-plus-lg me-2"></i>Nova tasca</a>
    </div>
</div>
<div class="row g-3 mt-3">
    <div class="col-md-4"><div class="feature-card"><i class="bi bi-plus-circle"></i><h5>Crear</h5><p>Afegeix les tasques pendents.</p></div></div>
    <div class="col-md-4"><div class="feature-card"><i class="bi bi-pencil-square"></i><h5>Modificar</h5><p>Edita el nom quan ho necessitis.</p></div></div>
    <div class="col-md-4"><div class="feature-card"><i class="bi bi-trash3"></i><h5>Eliminar</h5><p>Esborra les tasques completades.</p></div></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
