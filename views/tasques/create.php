<?php $pageTitle = 'Nova tasca'; require __DIR__ . '/../layouts/header.php'; ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= htmlspecialchars(Router::url('/')) ?>">Inici</a></li><li class="breadcrumb-item"><a href="<?= htmlspecialchars(Router::url('/tasques')) ?>">Tasques</a></li><li class="breadcrumb-item active">Nova tasca</li></ol></nav>
<div class="form-card"><div class="form-heading"><span class="badge text-bg-success">NOVA TASCA</span><h1 class="h3 fw-bold mt-3">Afegeix una tasca</h1><p class="text-secondary">Escriu el nom de la nova tasca que vols recordar.</p></div>
<form method="post" action="<?= htmlspecialchars(Router::url('/tasques')) ?>">
    <label for="nom" class="form-label fw-semibold">Nom de la tasca</label>
    <input type="text" class="form-control form-control-lg" id="nom" name="nom" maxlength="255" required value="<?= htmlspecialchars($old['nom'] ?? '') ?>" placeholder="Ex. Estudiar PHP">
    <div class="form-text">Màxim 255 caràcters.</div>
    <div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-light" href="<?= htmlspecialchars(Router::url('/tasques')) ?>">Cancel·lar</a><button class="btn btn-success" type="submit"><i class="bi bi-check-lg me-1"></i>Guardar tasca</button></div>
</form></div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
