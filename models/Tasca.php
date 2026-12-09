<?php
/** Model: conté les dades i la lògica d'accés a les tasques. */
class Tasca
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Obté totes les tasques ordenades per identificador. */
    public function getAll(): array
    {
        try {
            $stmt = $this->db->query('SELECT id, nom FROM tasques ORDER BY id DESC');
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [];
        }
    }

    /** Busca una tasca per ID; retorna null si no existeix. */
    public function find(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare('SELECT id, nom FROM tasques WHERE id = :id');
            $stmt->execute(['id' => $id]);
            $tasca = $stmt->fetch();
            return $tasca ?: null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    /** Insereix una tasca nova i retorna el seu identificador. */
    public function create(string $nom): bool
    {
        try {
            $stmt = $this->db->prepare('INSERT INTO tasques (nom) VALUES (:nom)');
            return $stmt->execute(['nom' => $nom]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    /** Actualitza el nom d'una tasca existent. */
    public function update(int $id, string $nom): bool
    {
        try {
            $stmt = $this->db->prepare('UPDATE tasques SET nom = :nom WHERE id = :id');
            $stmt->execute(['nom' => $nom, 'id' => $id]);
            return $stmt->rowCount() > 0 || $this->find($id) !== null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    /** Elimina una tasca per ID. */
    public function delete(int $id): bool
    {
        try {
            $stmt = $this->db->prepare('DELETE FROM tasques WHERE id = :id');
            $stmt->execute(['id' => $id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }
}
