<?php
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