<?php

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah(float|int|string|null $value): string
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function redirect_to(string $page, array $params = []): void
{
    $query = http_build_query(array_merge(['page' => $page], $params));
    header("Location: ?{$query}");
    exit;
}

function is_admin(): bool
{
    return isset($_SESSION['admin']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect_to('login');
    }
}

function flash(?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function generate_id(PDO $db, string $table, string $column, string $prefix): string
{
    $stmt = $db->prepare("SELECT {$column} FROM {$table} WHERE {$column} LIKE ? ORDER BY {$column} DESC LIMIT 1");
    $stmt->execute([$prefix . '%']);
    $last = $stmt->fetchColumn();
    $number = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

    return $prefix . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
}

function status_options(): array
{
    return ['Antrean', 'Diproses', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Selesai', 'Diambil'];
}
