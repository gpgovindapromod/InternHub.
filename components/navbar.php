<?php
/**
 * Public Navbar – used on landing, login, register pages
 */
require_once __DIR__ . '/../config/auth.php';
$rootPath   = $rootPath ?? '';
$activeNav  = $activeNav ?? '';
$user       = isLoggedIn() ? getCurrentUser() : null;
?>
<nav class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">

      <!-- Logo -->
      <a href="<?= $rootPath ?>/public/index.php" class="flex items-center gap-2.5 group">
        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center shadow-sm group-hover:bg-primary-700 transition-colors">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
        </div>
        <span class="font-bold text-xl text-gray-900">Intern<span class="text-primary">Hub</span></span>
      </a>

      <!-- Desktop Nav Links -->
      <div class="hidden md:flex items-center gap-6 text-sm font-medium">
        <a href="<?= $rootPath ?>/public/index.php#how-it-works"
           class="text-gray-600 hover:text-primary transition-colors <?= $activeNav === 'how' ? 'text-primary' : '' ?>">
          How It Works
        </a>
        <a href="<?= $rootPath ?>/public/index.php#opportunities"
           class="text-gray-600 hover:text-primary transition-colors <?= $activeNav === 'opps' ? 'text-primary' : '' ?>">
          Internships
        </a>
        <a href="<?= $rootPath ?>/public/index.php#about"
           class="text-gray-600 hover:text-primary transition-colors">
          About
        </a>
      </div>

      <!-- Auth Buttons -->
      <div class="flex items-center gap-3">
        <?php if ($user): ?>
          <a href="<?= $rootPath ?>/public/dashboard.php"
             class="btn-primary btn-sm">
            Dashboard
          </a>
        <?php else: ?>
          <a href="<?= $rootPath ?>/public/login.php" class="btn-ghost btn-sm text-gray-700">
            Sign In
          </a>
          <a href="<?= $rootPath ?>/public/register.php" class="btn-primary btn-sm">
            Get Started
          </a>
        <?php endif; ?>

        <!-- Mobile menu toggle -->
        <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors" aria-label="Menu">
          <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden border-t border-gray-100 py-3 space-y-1">
      <a href="<?= $rootPath ?>/public/index.php#how-it-works" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg">How It Works</a>
      <a href="<?= $rootPath ?>/public/index.php#opportunities" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg">Internships</a>
      <a href="<?= $rootPath ?>/public/index.php#about" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg">About</a>
      <div class="pt-2 border-t border-gray-100 flex flex-col gap-2 px-4">
        <a href="<?= $rootPath ?>/public/login.php" class="btn-secondary btn-sm text-center">Sign In</a>
        <a href="<?= $rootPath ?>/public/register.php" class="btn-primary btn-sm text-center">Get Started</a>
      </div>
    </div>
  </div>
</nav>

<script>
document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
  document.getElementById('mobile-menu')?.classList.toggle('hidden');
});
</script>
