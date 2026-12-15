<?php
require_once __DIR__ . '/i18n.php';

function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function cls_invalid($errors, $field){ return ($errors[$field] ?? '') !== '' ? 'is-invalid' : ''; }
function init_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}
function setFlash($key, $message) {
    init_session();
    $_SESSION['flash'][$key] = $message;
}
function getFlash($key) {
    init_session();

    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }

    return null;
}

function logSimulatedMail(string $to, string $subject, string $body): void {
    $logDir = __DIR__ . '/../log';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0775, true);
    }

    $entry = sprintf(
        "[%s] TO: %s | SUBJECT: %s\n%s\n%s\n",
        gmdate('Y-m-d H:i:s') . ' UTC',
        $to,
        $subject,
        $body,
        str_repeat('-', 60)
    );

    file_put_contents($logDir . '/mail.log', $entry, FILE_APPEND | LOCK_EX);
}

function buildAppUrl(string $pathWithQuery): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
    return $scheme . '://' . $host . BASE_URL . $pathWithQuery;
}

function getPresenceStatus(): array {
    init_session();
    $role = $_SESSION['user']['role'] ?? 'visiteur';
    if ($role === 'visiteur' || empty($_SESSION['user']['id'])) {
        return ['label' => 'Hors ligne', 'class' => 'v-badge-red'];
    }
    return ['label' => 'En ligne', 'class' => 'v-badge-green'];
}

function estDateValide(string $date): bool {
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

    return $dt !== false && $dt->format('Y-m-d') === $date;
}