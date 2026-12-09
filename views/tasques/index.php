<?php $pageTitle = 'Llistat de tasques'; require __DIR__ . '/../layouts/header.php'; ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= htmlspecialchars(Router::url('/')) ?>">Inici</a></li><li class="breadcrumb-item active">Tasques</li></ol></nav>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"><div><span class="eyebrow">EL TEU ESPAI DE TREBALL</span><h1 class="h2 fw-bold mb-1">Llistat de tasques</h1><p class="text-secondary mb-0">Tens <?= $total ?> tasca<?= $total === 1 ? '' : 'ques' ?> registrada<?= $total === 1 ? '' : 's' ?>.</p></div><a class="btn btn-success" href="<?= htmlspecialchars(Router::url('/tasques/create')) ?>"><i class="bi bi-plus-lg me-1"></i>Nova tasca</a></div>
<?php if (empty($tasques)): ?>
    <div class="empty-state"><div class="empty-icon"><i class="bi bi-clipboard2-check"></i></div><h3>Encara no hi ha tasques</h3><p class="text-secondary">Comença afegint la primera tasca.</p><a class="btn btn-primary" href="<?= htmlspecialchars(Router::url('/tasques/create')) ?>">Crear una tasca</a></div>
<?php else: ?>
<div class="table-card table-responsive"><table class="table align-middle mb-0"><thead><tr><th class="ps-4">#</th><th>Nom de la tasca</th><th class="text-end pe-4">Accions</th></tr></thead><tbody>
<?php foreach ($tasques as $tasca): ?>
<tr><td class="ps-4 text-secondary">#<?= (int) $tasca['id'] ?></td><td><i class="bi bi-check-circle text-success me-2"></i><?= htmlspecialchars($tasca['nom']) ?></td><td class="text-end pe-4"><div class="d-inline-flex gap-2"><a class="btn btn-sm btn-outline-primary" title="Editar" href="<?= htmlspecialchars(Router::url('/tasques/' . (int) $tasca['id'] . '/edit')) ?>"><i class="bi bi-pencil-square"></i></a><form method="post" action="<?= htmlspecialchars(Router::url('/tasques/' . (int) $tasca['id'] . '/delete')) ?>" data-confirm><button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash3"></i></button></form></div></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
