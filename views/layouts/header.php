<?php
$pageTitle = $pageTitle ?? 'Gestor de tasques';
$baseUrl = Router::url('/');
?>
<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> · Mini MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= htmlspecialchars(Router::url('/assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= htmlspecialchars($baseUrl) ?>"><i class="bi bi-check2-square me-2"></i>Gestió de Tasques</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu"><div class="navbar-nav ms-auto"><a class="nav-link" href="<?= htmlspecialchars(Router::url('/')) ?>">Inici</a><a class="nav-link" href="<?= htmlspecialchars(Router::url('/tasques')) ?>">Tasques</a></div></div>
    </div>
</nav>
<main class="container py-4 flex-grow-1">
<?php foreach (FlashMessages::getAll() as $flash): ?>
    <?php $class = $flash['type'] === 'error' ? 'danger' : $flash['type']; ?>
    <div class="alert alert-<?= htmlspecialchars($class) ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tanca"></button>
    </div>
<?php endforeach; ?>
