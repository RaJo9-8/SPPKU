<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function get_app_base_url(): string
{
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $projRoot = realpath(__DIR__ . '/..');

    if ($docRoot === false || $projRoot === false) {
        return '';
    }

    $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
    $projRoot = str_replace('\\', '/', $projRoot);

    if (stripos($projRoot, $docRoot) === 0) {
        return substr($projRoot, strlen($docRoot));
    }

    return '';
}

function get_dashboard_page(int $level): string
{
    $dashboards = [
        1 => 'dashboard',
        2 => 'dashboard_bendahara',
        3 => 'dashboard_ortu',
    ];

    return $dashboards[$level] ?? 'login';
}

function require_role(array $allowedLevels): void
{
    $baseUrl = get_app_base_url();

    if (empty($_SESSION['id_user']) || !isset($_SESSION['level'])) {
        header('Location: ' . $baseUrl . '/routes/index.php?page=login');
        exit;
    }

    $level = (int) $_SESSION['level'];
    if (!in_array($level, $allowedLevels, true)) {
        http_response_code(403);
        $dashboardUrl = htmlspecialchars($baseUrl . '/routes/index.php?page=' . get_dashboard_page($level), ENT_QUOTES, 'UTF-8');
        echo 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini. ';
        echo '<a href="' . $dashboardUrl . '">Kembali ke Dashboard</a>';
        exit;
    }
}
