<?php $pageTitle = 'Editar tasca'; require __DIR__ . '/../layouts/header.php'; ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= htmlspecialchars(Router::url('/')) ?>">Inici</a></li><li class="breadcrumb-item"><a href="<?= htmlspecialchars(Router::url('/tasques')) ?>">Tasques</a></li><li class="breadcrumb-item active">Editar tasca</li></ol></nav>
<div class="form-card"><div class="form-heading"><span class="badge text-bg-warning">EDITAR TASCA #<?= (int) $tasca['id'] ?></span><h1 class="h3 fw-bold mt-3">Modifica la tasca</h1><p class="text-secondary">Canvia el text i guarda els canvis.</p></div>
<form method="post" action="<?= htmlspecialchars(Router::url('/tasques/' . (int) $tasca['id'])) ?>">
    <label for="nom" class="form-label fw-semibold">Nom de la tasca</label>
    <input type="text" class="form-control form-control-lg" id="nom" name="nom" maxlength="255" required value="<?= htmlspecialchars($old['nom'] ?? $tasca['nom']) ?>">
    <div class="form-text">Màxim 255 caràcters.</div>
    <div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-light" href="<?= htmlspecialchars(Router::url('/tasques')) ?>">Cancel·lar</a><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i>Actualitzar tasca</button></div>
</form></div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
