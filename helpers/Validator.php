<?php
/** Centralitza la validació de formularis i paràmetres de ruta. */
class Validator
{
    private array $errors = [];

    /** Valida el nom: obligatori i amb un màxim de 255 caràcters. */
    public function validateNom(?string $nom): bool
    {
        $this->errors = [];
        $nom = trim((string) $nom);
        if ($nom === '') {
            $this->errors['nom'] = 'El nom de la tasca és obligatori.';
        } elseif (mb_strlen($nom) > 255) {
            $this->errors['nom'] = 'El nom no pot superar els 255 caràcters.';
        }
        return empty($this->errors);
    }

    /** Comprova que l'ID sigui un enter positiu. */
    public function validateId(string $id): bool
    {
        return ctype_digit($id) && (int) $id > 0;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
