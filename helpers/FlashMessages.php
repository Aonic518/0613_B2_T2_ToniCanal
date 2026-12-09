<?php
/** Gestiona notificacions de sessió que només es mostren una vegada. */
class FlashMessages
{
    public static function add(string $type, string $message): void
    {
        $types = ['success', 'error', 'warning', 'info'];
        if (!in_array($type, $types, true)) {
            $type = 'info';
        }
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /** Recupera i esborra els missatges pendents. */
    public static function getAll(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }
}
