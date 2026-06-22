<?php
/**
 * Dashboard Topbar – shown on all authenticated pages
 */
require_once __DIR__ . '/../config/auth.php';
$user      = getCurrentUser();
$rootPath  = $rootPath ?? '';
$pageHeading = $pageHeading ?? 'Dashboard';
?>
<header class="bg-white border-b border-gray-100 h-16 flex items-center px-4 sm:px-6 gap-4 sticky top-0 z-20">
  <!-- Mobile sidebar toggle -->
  <button data-sidebar-toggle
          class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors flex-shrink-0"
          aria-label="Open sidebar">
    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
  </button>

  <!-- Page heading -->
  <h1 class="text-lg font-semibold text-gray-900 hidden sm:block"><?= htmlspecialchars($pageHeading) ?></h1>

  <!-- Spacer -->
  <div class="flex-1"></div>

  <!-- Right actions -->
  <div class="flex items-center gap-2">
    <!-- Notifications -->
    <div class="relative">
      <button data-dropdown-toggle="notif-dropdown"
              class="relative p-2 rounded-lg hover:bg-gray-100 transition-colors" aria-label="Notifications">
        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
      </button>

      <!-- Notification dropdown -->
      <div id="notif-dropdown" data-dropdown
           class="hidden absolute right-0 mt-2 w-80 card shadow-xl z-50 py-2">
        <div class="px-4 py-2 border-b border-gray-100">
          <p class="font-semibold text-sm text-gray-900">Notifications</p>
        </div>
        <div class="max-h-64 overflow-y-auto">
          <a href="#" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-800">Application Approved!</p>
              <p class="text-xs text-gray-500 mt-0.5">TechNova Solutions approved your application</p>
              <p class="text-xs text-gray-400 mt-1">2 hours ago</p>
            </div>
          </a>
          <a href="#" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-800">New Internship Posted</p>
              <p class="text-xs text-gray-500 mt-0.5">DataMind AI posted a ML Intern role</p>
              <p class="text-xs text-gray-400 mt-1">5 hours ago</p>
            </div>
          </a>
          <a href="#" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-800">Deadline Reminder</p>
              <p class="text-xs text-gray-500 mt-0.5">Frontend Developer Intern closes in 3 days</p>
              <p class="text-xs text-gray-400 mt-1">1 day ago</p>
            </div>
          </a>
        </div>
        <div class="px-4 py-2 border-t border-gray-100">
          <a href="#" class="text-xs text-primary hover:underline font-medium">View all notifications</a>
        </div>
      </div>
    </div>

    <!-- User menu -->
    <div class="relative">
      <button data-dropdown-toggle="user-menu"
              class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-xl hover:bg-gray-100 transition-colors">
        <div class="w-8 h-8 rounded-lg bg-primary-100 flex items-center justify-center">
          <span class="text-primary font-bold text-xs">
            <?= strtoupper(substr($user['name'] ?? 'U', 0, 2)) ?>
          </span>
        </div>
        <span class="hidden sm:block text-sm font-medium text-gray-700">
          <?= htmlspecialchars(explode(' ', $user['name'] ?? 'User')[0]) ?>
        </span>
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>

      <!-- User dropdown -->
      <div id="user-menu" data-dropdown
           class="hidden absolute right-0 mt-2 w-52 card shadow-xl z-50 py-1">
        <div class="px-4 py-3 border-b border-gray-100">
          <p class="text-sm font-semibold text-gray-900"><?= htmlspecialchars($user['name'] ?? '') ?></p>
          <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($user['email'] ?? '') ?></p>
        </div>
        <a href="<?= $rootPath ?>/<?= $user['role'] ?>/profile.php"
           class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          My Profile
        </a>
        <a href="<?= $rootPath ?>/public/dashboard.php"
           class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          Dashboard
        </a>
        <div class="border-t border-gray-100 mt-1">
          <a href="<?= $rootPath ?>/public/logout.php"
             class="flex items-center gap-2 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Sign Out
          </a>
        </div>
      </div>
    </div>
  </div>
</header>
