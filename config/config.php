<?php
// ─── InternHub Configuration ───────────────────────────────────────────────
define('APP_NAME', 'InternHub');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost:8000');
define('APP_ENV', 'development');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Session
define('SESSION_LIFETIME', 3600 * 24); // 24 hours
define('SESSION_NAME', 'internhub_session');

// Pagination
define('ITEMS_PER_PAGE', 10);

// MySQL (future ShaktiDB integration placeholder)
define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_NAME', 'internhub');
define('DB_USER', 'root');
define('DB_PASS', 'Openme@1233');

// Roles
define('ROLE_STUDENT', 'student');
define('ROLE_COMPANY', 'company');
define('ROLE_FACULTY', 'faculty');
define('ROLE_ADMIN', 'admin');

// Application statuses
define('STATUS_PENDING', 'pending');
define('STATUS_UNDER_REVIEW', 'under_review');
define('STATUS_APPROVED', 'approved');
define('STATUS_REJECTED', 'rejected');
define('STATUS_WITHDRAWN', 'withdrawn');

// Internship statuses
define('INTERNSHIP_ACTIVE', 'active');
define('INTERNSHIP_CLOSED', 'closed');
define('INTERNSHIP_DRAFT', 'draft');
