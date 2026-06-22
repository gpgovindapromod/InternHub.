<?php
/**
 * Sidebar component – role-aware navigation
 * Requires: $userRole, $rootPath, $currentPage
 */
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/roles.php';

$user        = getCurrentUser();
$userRole    = $userRole    ?? getUserRole();
$rootPath    = $rootPath    ?? '';
$currentPage = $currentPage ?? '';

// Define nav items per role
$navItems = [
    ROLE_STUDENT => [
        ['label' => 'Dashboard',      'href' => '/public/dashboard.php',       'icon' => 'home', 'page' => 'dashboard'],
        ['label' => 'Find Internships','href' => '/student/internships.php',    'icon' => 'magnifying-glass', 'page' => 'internships'],
        ['label' => 'My Applications','href' => '/student/status.php',          'icon' => 'document-text', 'page' => 'status'],
        ['label' => 'Apply Now',      'href' => '/student/apply.php',           'icon' => 'paper-airplane', 'page' => 'apply'],
        ['label' => 'My Profile',     'href' => '/student/profile.php',         'icon' => 'user-circle', 'page' => 'profile'],
    ],
    ROLE_COMPANY => [
        ['label' => 'Dashboard',      'href' => '/public/dashboard.php',        'icon' => 'home', 'page' => 'dashboard'],
        ['label' => 'My Internships', 'href' => '/company/internships.php',     'icon' => 'briefcase', 'page' => 'internships'],
        ['label' => 'Post Internship','href' => '/company/post_internship.php', 'icon' => 'plus-circle', 'page' => 'post_internship'],
        ['label' => 'Applicants',     'href' => '/company/applicants.php',      'icon' => 'users', 'page' => 'applicants'],
        ['label' => 'Company Profile','href' => '/company/profile.php',         'icon' => 'building-office', 'page' => 'profile'],
    ],
    ROLE_FACULTY => [
        ['label' => 'Dashboard',      'href' => '/public/dashboard.php',        'icon' => 'home', 'page' => 'dashboard'],
        ['label' => 'Applications',   'href' => '/faculty/applications.php',    'icon' => 'document-check', 'page' => 'applications'],
        ['label' => 'Students',       'href' => '/faculty/students.php',        'icon' => 'academic-cap', 'page' => 'students'],
        ['label' => 'Reports',        'href' => '/faculty/reports.php',         'icon' => 'chart-bar', 'page' => 'reports'],
        ['label' => 'My Profile',     'href' => '/faculty/profile.php',         'icon' => 'user-circle', 'page' => 'profile'],
    ],
    ROLE_ADMIN => [
        ['label' => 'Dashboard',      'href' => '/public/dashboard.php',        'icon' => 'home', 'page' => 'dashboard'],
        ['label' => 'Users',          'href' => '/admin/users.php',             'icon' => 'users', 'page' => 'users'],
        ['label' => 'Companies',      'href' => '/admin/companies.php',         'icon' => 'building-office-2', 'page' => 'companies'],
        ['label' => 'Internships',    'href' => '/admin/internships.php',       'icon' => 'briefcase', 'page' => 'internships'],
        ['label' => 'Reports',        'href' => '/admin/reports.php',           'icon' => 'chart-pie', 'page' => 'reports'],
        ['label' => 'Settings',       'href' => '/admin/settings.php',          'icon' => 'cog-6-tooth', 'page' => 'settings'],
    ],
];

$roleColors = [
    ROLE_STUDENT => 'bg-blue-100 text-blue-700',
    ROLE_COMPANY => 'bg-purple-100 text-purple-700',
    ROLE_FACULTY => 'bg-green-100 text-green-700',
    ROLE_ADMIN   => 'bg-red-100 text-red-700',
];

$items = $navItems[$userRole] ?? [];

// SVG icon map (inline Heroicons)
function sidebarIcon(string $name): string {
    $icons = [
        'home'               => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        'magnifying-glass'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
        'document-text'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        'paper-airplane'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>',
        'user-circle'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'briefcase'          => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'plus-circle'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'users'              => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>',
        'building-office'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',
        'building-office-2'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>',
        'document-check'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
        'academic-cap'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>',
        'chart-bar'          => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        'chart-pie'          => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>',
        'cog-6-tooth'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
    ];
    return $icons[$name] ?? '';
}
?>

<!-- Sidebar Overlay (mobile) -->
<div id="sidebar-overlay" class="overlay"></div>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar">
  <!-- Logo -->
  <div class="flex items-center gap-2.5 px-5 py-4 border-b border-gray-100">
    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center shadow-sm flex-shrink-0">
      <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
      </svg>
    </div>
    <span class="font-bold text-lg text-gray-900">Intern<span class="text-primary">Hub</span></span>
    <!-- Close button (mobile) -->
    <button id="sidebar-close" class="ml-auto lg:hidden p-1 hover:bg-gray-100 rounded-lg">
      <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
  </div>

  <!-- User Info -->
  <div class="px-4 py-4 border-b border-gray-100">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-primary-100 flex items-center justify-center flex-shrink-0">
        <span class="text-primary font-bold text-sm">
          <?= strtoupper(substr($user['name'] ?? 'U', 0, 2)) ?>
        </span>
      </div>
      <div class="min-w-0">
        <p class="text-sm font-semibold text-gray-900 truncate"><?= htmlspecialchars($user['name'] ?? 'User') ?></p>
        <span class="inline-block text-xs px-2 py-0.5 rounded-full font-medium <?= $roleColors[$userRole] ?? 'bg-gray-100 text-gray-600' ?>">
          <?= getRoleLabel($userRole) ?>
        </span>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto scrollbar-hide">
    <?php foreach ($items as $item): ?>
      <a href="<?= $rootPath . $item['href'] ?>"
         class="sidebar-link <?= $currentPage === $item['page'] ? 'active' : '' ?>">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <?= sidebarIcon($item['icon']) ?>
        </svg>
        <span><?= htmlspecialchars($item['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- Logout -->
  <div class="px-3 py-4 border-t border-gray-100">
    <a href="<?= $rootPath ?>/public/logout.php"
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition-all duration-200">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
      </svg>
      Sign Out
    </a>
  </div>
</aside>
