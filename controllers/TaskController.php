<?php
/** Controlador: coordina el model Tasca i les vistes. */
class TaskController
{
    private Tasca $tascaModel;
    private Validator $validator;

    public function __construct(Tasca $tascaModel)
    {
        $this->tascaModel = $tascaModel;
        $this->validator = new Validator();
    }

    /** Mostra el llistat i el total de tasques. */
    public function index(): void
    {
        $tasques = $this->tascaModel->getAll();
        $total = count($tasques);
        require __DIR__ . '/../views/tasques/index.php';
    }

    public function create(): void
    {
        $old = $_SESSION['old'] ?? ['nom' => ''];
        unset($_SESSION['old']);
        require __DIR__ . '/../views/tasques/create.php';
    }

    public function store(): void
    {
        $nom = trim((string) ($_POST['nom'] ?? ''));
        if (!$this->validator->validateNom($nom)) {
            $_SESSION['old'] = ['nom' => $nom];
            FlashMessages::add('error', $this->validator->getErrors()['nom']);
            $this->redirect('/tasques/create');
        }

        if ($this->tascaModel->create($nom)) {
            FlashMessages::add('success', 'La tasca s’ha creat correctament.');
        } else {
            FlashMessages::add('error', 'No s’ha pogut crear la tasca.');
        }
        $this->redirect('/tasques');
    }

    public function edit(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) return;
        $old = $_SESSION['old'] ?? ['nom' => $tasca['nom']];
        unset($_SESSION['old']);
        require __DIR__ . '/../views/tasques/edit.php';
    }

    public function update(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) return;
        $nom = trim((string) ($_POST['nom'] ?? ''));
        if (!$this->validator->validateNom($nom)) {
            $_SESSION['old'] = ['nom' => $nom];
            FlashMessages::add('error', $this->validator->getErrors()['nom']);
            $this->redirect('/tasques/' . (int) $id . '/edit');
        }

        if ($this->tascaModel->update((int) $id, $nom)) {
            FlashMessages::add('success', 'La tasca s’ha actualitzat correctament.');
        } else {
            FlashMessages::add('error', 'No s’ha pogut actualitzar la tasca.');
        }
        $this->redirect('/tasques');
    }

    public function delete(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) return;

        if ($this->tascaModel->delete((int) $id)) {
            FlashMessages::add('success', 'La tasca s’ha eliminat correctament.');
        } else {
            FlashMessages::add('error', 'No s’ha pogut eliminar la tasca.');
        }
        $this->redirect('/tasques');
    }

    /** Valida l'ID i comprova que la tasca existeixi. */
    private function findOr404(string $id): ?array
    {
        if (!$this->validator->validateId($id)) {
            http_response_code(404);
            require __DIR__ . '/../views/home/404.php';
            return null;
        }
        $tasca = $this->tascaModel->find((int) $id);
        if ($tasca === null) {
            http_response_code(404);
            require __DIR__ . '/../views/home/404.php';
            return null;
        }
        return $tasca;
    }

    private function redirect(string $path): void
    {
        header('Location: ' . Router::url($path));
        exit;
    }
}
