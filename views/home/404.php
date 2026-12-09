<?php

/**
 * Vista de la pàgina d'error 404.
 *
 * Es mostra quan l'usuari accedeix a una ruta
 * inexistent o intenta consultar una tasca que no existeix.
 */

$pageTitle = '404 - Pàgina no trobada';

require __DIR__ . '/../layouts/header.php';

?>

<!-- Breadcrumb de navegació -->
<nav aria-label="Fil d'Ariadna">
    <ol class="breadcrumb mb-4">

        <li class="breadcrumb-item">
            <a href="<?= htmlspecialchars(Router::url('/')) ?>">
                <i class="bi bi-house-door me-1" aria-hidden="true"></i>
                Inici
            </a>
        </li>

        <li class="breadcrumb-item active" aria-current="page">
            Pàgina no trobada
        </li>

    </ol>
</nav>

<!-- Contingut de la pàgina 404 -->
<div class="empty-state error-state">

    <div class="empty-icon text-danger">
        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
    </div>

    <span class="badge text-bg-danger mb-3">
        ERROR 404
    </span>

    <h1 class="fw-bold">
        Pàgina no trobada
    </h1>

    <p class="text-secondary">
        Ups! Aquesta pàgina o tasca no existeix.
    </p>

    <!-- Botons de navegació -->
    <div class="d-flex justify-content-center gap-2 flex-wrap">

        <a
            class="btn btn-primary"
            href="<?= htmlspecialchars(Router::url('/')) ?>"
        >
            <i class="bi bi-house me-1" aria-hidden="true"></i>
            Tornar a l'inici
        </a>

        <a
            class="btn btn-outline-secondary"
            href="<?= htmlspecialchars(Router::url('/tasques')) ?>"
        >
            <i class="bi bi-list-task me-1" aria-hidden="true"></i>
            Veure tasques
        </a>

    </div>

</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>