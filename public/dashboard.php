<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/roles.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../data/companies.php';
require_once __DIR__ . '/../data/applications.php';
require_once __DIR__ . '/../components/stats_card.php';
require_once __DIR__ . '/../components/card.php';
require_once __DIR__ . '/../components/alert.php';

requireLogin('/public/login.php');

$user     = getCurrentUser();
$role     = getUserRole();
$rootPath = '..';
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';

// ─── Role-specific data ────────────────────────────────────────────────────
$stats      = [];
$recentData = [];

switch ($role) {
    case ROLE_STUDENT:
        $pageHeading = 'Student Dashboard';
        $myApps      = getApplicationsByStudent($user['id']);
        $featured    = array_slice(getActiveInternships(), 0, 4);
        $stats = [
            ['label' => 'Available Internships', 'value' => count(getActiveInternships()), 'color' => 'blue', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>', 'change' => '+12 new', 'trend' => 'up'],
            ['label' => 'My Applications', 'value' => count($myApps), 'color' => 'purple', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
            ['label' => 'Approved', 'value' => count(array_filter($myApps, fn($a) => $a['status'] === 'approved')), 'color' => 'green', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ['label' => 'Pending Review', 'value' => count(array_filter($myApps, fn($a) => $a['status'] === 'pending')), 'color' => 'amber', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
        ];
        break;

    case ROLE_COMPANY:
        $pageHeading  = 'Company Dashboard';
        $myInternships = getInternshipsByCompany($user['id']);
        $totalApps     = 0;
        $selected      = 0;
        foreach ($myInternships as $i) {
            $apps       = getApplicationsByInternship($i['id']);
            $totalApps += count($apps);
            $selected  += count(array_filter($apps, fn($a) => $a['status'] === 'approved'));
        }
        $stats = [
            ['label' => 'Active Internships', 'value' => count(array_filter($myInternships, fn($i) => $i['status'] === 'active')), 'color' => 'blue', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>'],
            ['label' => 'Total Applicants', 'value' => $totalApps, 'color' => 'purple', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>', 'change' => '+8 this week', 'trend' => 'up'],
            ['label' => 'Selected Students', 'value' => $selected, 'color' => 'green', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ['label' => 'Pending Review', 'value' => $totalApps - $selected, 'color' => 'amber', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
        ];
        break;

    case ROLE_FACULTY:
        $pageHeading  = 'Faculty Dashboard';
        $pendingApps  = getPendingFacultyApplications();
        $myStudents   = getStudentsByFaculty($user['id'] ?? 1);
        $stats = [
            ['label' => 'Pending Reviews', 'value' => count($pendingApps), 'color' => 'amber', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'],
            ['label' => 'My Students', 'value' => count($myStudents), 'color' => 'blue', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>'],
            ['label' => 'Approved This Month', 'value' => 8, 'color' => 'green', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'change' => '+3 vs last month', 'trend' => 'up'],
            ['label' => 'Active Internships', 'value' => 12, 'color' => 'purple', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>'],
        ];
        break;

    case ROLE_ADMIN:
        $pageHeading = 'Admin Dashboard';
        $appStats    = getApplicationStats();
        $stats = [
            ['label' => 'Total Students', 'value' => count(getAllStudents()), 'color' => 'blue', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>', 'change' => '+6 this month', 'trend' => 'up'],
            ['label' => 'Total Companies', 'value' => count(getAllCompanies()), 'color' => 'purple', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>', 'change' => '+2 this month', 'trend' => 'up'],
            ['label' => 'Total Internships', 'value' => count(getAllInternships()), 'color' => 'green', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>'],
            ['label' => 'Total Applications', 'value' => $appStats['total'], 'color' => 'amber', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
        ];
        break;
}

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Welcome banner -->
      <div class="bg-gradient-to-r from-primary to-primary-800 rounded-2xl p-6 mb-6 text-white relative overflow-hidden">
        <div class="absolute right-0 top-0 w-40 h-40 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
          <h2 class="text-xl font-bold">Welcome back, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>! 👋</h2>
          <p class="text-blue-100 text-sm mt-1">
            <?php if ($role === ROLE_STUDENT): ?>Here's what's happening with your internship search today.
            <?php elseif ($role === ROLE_COMPANY): ?>Manage your internship listings and applicants below.
            <?php elseif ($role === ROLE_FACULTY): ?>You have <?= count(getPendingFacultyApplications()) ?> pending reviews awaiting your attention.
            <?php else: ?>Platform overview and analytics for InternHub.
            <?php endif; ?>
          </p>
          <?php if ($role === ROLE_STUDENT): ?>
            <a href="<?= $rootPath ?>/student/internships.php" class="inline-flex items-center gap-1.5 mt-4 bg-white text-primary text-sm font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
              Browse Internships
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
          <?php elseif ($role === ROLE_COMPANY): ?>
            <a href="<?= $rootPath ?>/company/post_internship.php" class="inline-flex items-center gap-1.5 mt-4 bg-white text-primary text-sm font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
              Post New Internship
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </a>
          <?php elseif ($role === ROLE_FACULTY): ?>
            <a href="<?= $rootPath ?>/faculty/applications.php" class="inline-flex items-center gap-1.5 mt-4 bg-white text-primary text-sm font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
              Review Applications
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <?php foreach ($stats as $stat): echo renderStatCard($stat); endforeach; ?>
      </div>

      <!-- Role-specific content -->
      <?php if ($role === ROLE_STUDENT): ?>
        <div class="grid lg:grid-cols-3 gap-5">
          <!-- Featured Internships -->
          <div class="lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">Recent Opportunities</h3>
              <a href="<?= $rootPath ?>/student/internships.php" class="text-xs text-primary hover:underline font-medium">View all →</a>
            </div>
            <div class="space-y-3">
              <?php foreach ($featured as $i):
                echo renderInternshipCard($i, ['rootPath' => $rootPath, 'compact' => true]);
              endforeach; ?>
            </div>
          </div>

          <!-- My Applications Summary -->
          <div>
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">My Applications</h3>
              <a href="<?= $rootPath ?>/student/status.php" class="text-xs text-primary hover:underline font-medium">View all →</a>
            </div>
            <?php if (empty($myApps)): ?>
              <div class="card p-6 text-center">
                <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-sm text-gray-500">No applications yet</p>
                <a href="<?= $rootPath ?>/student/internships.php" class="btn-primary btn-sm mt-3">Browse Internships</a>
              </div>
            <?php else: ?>
              <div class="space-y-2">
                <?php
                require_once __DIR__ . '/../data/applications.php';
                foreach (array_slice($myApps, 0, 5) as $app):
                  $internship = getInternshipById($app['internship_id']);
                  $badgeClass = getStatusBadgeClass($app['status']);
                  $statusLabel = getStatusLabel($app['status']);
                ?>
                  <div class="card p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                      <p class="text-sm font-medium text-gray-900 truncate"><?= htmlspecialchars($internship['title'] ?? 'Internship') ?></p>
                      <p class="text-xs text-gray-500"><?= htmlspecialchars($internship['company'] ?? '') ?></p>
                    </div>
                    <span class="<?= $badgeClass ?> flex-shrink-0"><?= $statusLabel ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

      <?php elseif ($role === ROLE_COMPANY): ?>
        <div class="grid lg:grid-cols-3 gap-5">
          <div class="lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">My Internship Listings</h3>
              <a href="<?= $rootPath ?>/company/internships.php" class="text-xs text-primary hover:underline font-medium">View all →</a>
            </div>
            <div class="card overflow-hidden">
              <table class="data-table">
                <thead><tr><th>Title</th><th>Applications</th><th>Openings</th><th>Status</th><th></th></tr></thead>
                <tbody>
                  <?php foreach (array_slice(getInternshipsByCompany($user['id']), 0, 5) as $i): ?>
                    <tr>
                      <td class="font-medium text-gray-900"><?= htmlspecialchars($i['title']) ?></td>
                      <td><?= $i['applications'] ?></td>
                      <td><?= $i['openings'] ?></td>
                      <td><span class="badge-green capitalize"><?= $i['status'] ?></span></td>
                      <td><a href="<?= $rootPath ?>/company/applicants.php?id=<?= $i['id'] ?>" class="text-primary text-xs hover:underline">View →</a></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          <div>
            <h3 class="font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-3">
              <a href="<?= $rootPath ?>/company/post_internship.php" class="flex items-center gap-3 card p-4 hover:border-primary hover:shadow-card-hover transition-all">
                <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                  <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div>
                  <p class="text-sm font-semibold text-gray-900">Post Internship</p>
                  <p class="text-xs text-gray-500">Create a new listing</p>
                </div>
              </a>
              <a href="<?= $rootPath ?>/company/applicants.php" class="flex items-center gap-3 card p-4 hover:border-primary hover:shadow-card-hover transition-all">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                  <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/></svg>
                </div>
                <div>
                  <p class="text-sm font-semibold text-gray-900">View Applicants</p>
                  <p class="text-xs text-gray-500">Review and shortlist</p>
                </div>
              </a>
            </div>
          </div>
        </div>

      <?php elseif ($role === ROLE_FACULTY): ?>
        <div class="grid lg:grid-cols-3 gap-5">
          <div class="lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-900">Pending Applications</h3>
              <a href="<?= $rootPath ?>/faculty/applications.php" class="text-xs text-primary hover:underline font-medium">Review all →</a>
            </div>
            <div class="card overflow-hidden">
              <table class="data-table">
                <thead><tr><th>Student</th><th>Internship</th><th>Company</th><th>Action</th></tr></thead>
                <tbody>
                  <?php foreach (array_slice(getPendingFacultyApplications(), 0, 5) as $app):
                    $student    = getStudentById($app['student_id']);
                    $internship = getInternshipById($app['internship_id']);
                  ?>
                    <tr>
                      <td class="font-medium"><?= htmlspecialchars($student['name'] ?? '') ?></td>
                      <td class="text-gray-600 text-xs"><?= htmlspecialchars($internship['title'] ?? '') ?></td>
                      <td class="text-gray-500 text-xs"><?= htmlspecialchars($internship['company'] ?? '') ?></td>
                      <td>
                        <a href="<?= $rootPath ?>/faculty/applications.php?id=<?= $app['id'] ?>" class="btn-primary btn-sm">Review</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          <div>
            <h3 class="font-semibold text-gray-900 mb-4">My Students</h3>
            <div class="space-y-2">
              <?php foreach (array_slice(getStudentsByFaculty($user['id'] ?? 1), 0, 4) as $s): ?>
                <div class="card p-3 flex items-center gap-3">
                  <div class="w-9 h-9 bg-primary-100 rounded-xl flex items-center justify-center text-xs font-bold text-primary flex-shrink-0">
                    <?= strtoupper(substr($s['name'], 0, 2)) ?>
                  </div>
                  <div class="min-w-0">
                    <p class="text-sm font-medium truncate"><?= htmlspecialchars($s['name']) ?></p>
                    <p class="text-xs text-gray-500"><?= htmlspecialchars($s['college']) ?></p>
                  </div>
                  <span class="text-xs text-gray-400 ml-auto flex-shrink-0">CGPA: <?= $s['cgpa'] ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

      <?php elseif ($role === ROLE_ADMIN): ?>
        <?php $appStats = getApplicationStats(); ?>
        <div class="grid lg:grid-cols-3 gap-5">
          <div class="lg:col-span-2">
            <h3 class="font-semibold text-gray-900 mb-4">Platform Overview</h3>
            <div class="card p-5">
              <!-- Application funnel -->
              <h4 class="text-sm font-semibold text-gray-700 mb-4">Application Status Distribution</h4>
              <?php
              $funnelItems = [
                  ['label' => 'Pending',      'count' => $appStats['pending'],      'color' => 'bg-amber-400',  'pct' => round($appStats['pending'] / max($appStats['total'], 1) * 100)],
                  ['label' => 'Under Review', 'count' => $appStats['under_review'], 'color' => 'bg-primary',    'pct' => round($appStats['under_review'] / max($appStats['total'], 1) * 100)],
                  ['label' => 'Approved',     'count' => $appStats['approved'],     'color' => 'bg-green-400',  'pct' => round($appStats['approved'] / max($appStats['total'], 1) * 100)],
                  ['label' => 'Rejected',     'count' => $appStats['rejected'],     'color' => 'bg-red-400',    'pct' => round($appStats['rejected'] / max($appStats['total'], 1) * 100)],
              ];
              foreach ($funnelItems as $item): ?>
                <div class="mb-3">
                  <div class="flex justify-between text-xs mb-1">
                    <span class="text-gray-600"><?= $item['label'] ?></span>
                    <span class="font-semibold text-gray-900"><?= $item['count'] ?> (<?= $item['pct'] ?>%)</span>
                  </div>
                  <div class="progress-bar">
                    <div class="progress-fill <?= $item['color'] ?>" style="width: <?= $item['pct'] ?>%"></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div>
            <h3 class="font-semibold text-gray-900 mb-4">Quick Links</h3>
            <div class="space-y-2">
              <?php
              $adminLinks = [
                  ['href' => '/admin/users.php',       'label' => 'Manage Users',       'icon' => 'bg-blue-100 text-primary'],
                  ['href' => '/admin/companies.php',    'label' => 'Manage Companies',   'icon' => 'bg-purple-100 text-purple-600'],
                  ['href' => '/admin/internships.php',  'label' => 'All Internships',    'icon' => 'bg-green-100 text-green-600'],
                  ['href' => '/admin/reports.php',      'label' => 'View Reports',       'icon' => 'bg-amber-100 text-amber-600'],
                  ['href' => '/admin/settings.php',     'label' => 'Platform Settings',  'icon' => 'bg-gray-100 text-gray-600'],
              ];
              foreach ($adminLinks as $link): ?>
                <a href="<?= $rootPath . $link['href'] ?>"
                   class="flex items-center gap-3 card p-3 hover:border-primary hover:shadow-sm transition-all text-sm text-gray-700 hover:text-primary">
                  <div class="w-8 h-8 rounded-lg <?= $link['icon'] ?> flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                  </div>
                  <?= htmlspecialchars($link['label']) ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
