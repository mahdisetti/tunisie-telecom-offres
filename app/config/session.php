<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]); session_start(); }
function auth_user(): ?array { return $_SESSION['user'] ?? null; }
function flash(string $key, ?string $value = null): ?string { if ($value !== null) { $_SESSION['flash'][$key] = $value; return null; } $message = $_SESSION['flash'][$key] ?? null; unset($_SESSION['flash'][$key]); return $message; }
