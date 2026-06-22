<?php
require_once __DIR__ . '/config.php';

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

/**
 * Check if user is logged in
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user role
 */
function getUserRole(): ?string {
    return $_SESSION['role'] ?? null;
}

/**
 * Get current user data
 */
function getCurrentUser(): ?array {
    if (!isLoggedIn()) return null;
    return [
        'id'     => $_SESSION['user_id'],
        'name'   => $_SESSION['user_name'],
        'email'  => $_SESSION['user_email'],
        'role'   => $_SESSION['role'],
        'avatar' => $_SESSION['avatar'] ?? null,
    ];
}

/**
 * Require login – redirect to login page if not authenticated
 */
function requireLogin(string $redirectTo = '/internhub/public/login.php'): void {
    if (!isLoggedIn()) {
        header("Location: $redirectTo");
        exit;
    }
}

/**
 * Require a specific role
 */
function requireRole(string $role, string $redirectTo = '/internhub/public/login.php'): void {
    requireLogin($redirectTo);
    if (getUserRole() !== $role) {
        header("Location: /internhub/public/dashboard.php");
        exit;
    }
}

/**
 * Simulate login – sets session variables
 */
function loginUser(array $user): void {
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role']       = $user['role'];
    $_SESSION['avatar']     = $user['avatar'] ?? null;
}

/**
 * Logout user
 */
function logoutUser(): void {
    session_destroy();
    session_start();
    header("Location: /internhub/public/login.php");
    exit;
}

/**
 * Check role helpers
 */
function isStudent(): bool   { return getUserRole() === ROLE_STUDENT; }
function isCompany(): bool   { return getUserRole() === ROLE_COMPANY; }
function isFaculty(): bool   { return getUserRole() === ROLE_FACULTY; }
function isAdmin(): bool     { return getUserRole() === ROLE_ADMIN; }

/**
 * CSRF token
 */
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(string $token): bool {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
