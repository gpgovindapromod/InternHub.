<?php
/**
 * Role definitions and permissions map
 */

define('ROLES', [
    ROLE_STUDENT => [
        'label'       => 'Student',
        'color'       => 'blue',
        'icon'        => 'academic-cap',
        'dashboard'   => '/public/dashboard.php',
        'permissions' => ['view_internships', 'apply_internship', 'view_own_applications', 'manage_own_profile'],
    ],
    ROLE_COMPANY => [
        'label'       => 'Company',
        'color'       => 'purple',
        'icon'        => 'building-office',
        'dashboard'   => '/public/dashboard.php',
        'permissions' => ['post_internship', 'manage_own_internships', 'view_applicants', 'manage_applicants'],
    ],
    ROLE_FACULTY => [
        'label'       => 'Faculty',
        'color'       => 'green',
        'icon'        => 'user-group',
        'dashboard'   => '/public/dashboard.php',
        'permissions' => ['review_applications', 'monitor_students', 'view_reports', 'approve_records'],
    ],
    ROLE_ADMIN => [
        'label'       => 'Admin',
        'color'       => 'red',
        'icon'        => 'shield-check',
        'dashboard'   => '/public/dashboard.php',
        'permissions' => ['manage_users', 'manage_companies', 'manage_internships', 'view_all_reports', 'platform_settings'],
    ],
]);

/**
 * Check if a role has a specific permission
 */
function hasPermission(string $role, string $permission): bool {
    return in_array($permission, ROLES[$role]['permissions'] ?? []);
}

/**
 * Get role label
 */
function getRoleLabel(string $role): string {
    return ROLES[$role]['label'] ?? ucfirst($role);
}

/**
 * Get role badge color class
 */
function getRoleBadgeClass(string $role): string {
    $map = [
        ROLE_STUDENT => 'badge-blue',
        ROLE_COMPANY => 'badge bg-purple-100 text-purple-700',
        ROLE_FACULTY => 'badge-green',
        ROLE_ADMIN   => 'badge-red',
    ];
    return $map[$role] ?? 'badge-gray';
}
