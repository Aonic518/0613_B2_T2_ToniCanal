</main>
<footer class="app-footer mt-auto"><div class="container d-flex justify-content-between flex-wrap gap-2"><span>© <?= date('Y') ?> Gestor de Tasques</span><span>Aplicació PHP · POO · MVC</span></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm('Segur que vols eliminar aquesta tasca?')) event.preventDefault();
    });
});
</script>
</body>
</html>
