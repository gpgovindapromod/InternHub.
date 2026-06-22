<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../data/companies.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../data/applications.php';
require_once __DIR__ . '/../components/stats_card.php';

requireRole(ROLE_ADMIN);

$rootPath    = '..';
$pageTitle   = 'Reports';
$pageHeading = 'Platform Analytics';
$currentPage = 'reports';
$userRole    = ROLE_ADMIN;

$students    = getAllStudents();
$companies   = getAllCompanies();
$internships = getAllInternships();
$applications = getAllApplications();
$appStats    = getApplicationStats();

// Category distribution
$catMap = [];
foreach ($internships as $i) {
    $catMap[$i['category']] = ($catMap[$i['category']] ?? 0) + 1;
}
arsort($catMap);

// Stipend ranges
$stipendRanges = ['0-5K' => 0, '5K-10K' => 0, '10K-20K' => 0, '20K+' => 0];
foreach ($internships as $i) {
    if ($i['stipend'] === 0)          $stipendRanges['0-5K']++;
    elseif ($i['stipend'] < 10000)    $stipendRanges['5K-10K']++;
    elseif ($i['stipend'] < 20000)    $stipendRanges['10K-20K']++;
    else                              $stipendRanges['20K+']++;
}

// Type distribution
$typeMap = ['remote' => 0, 'hybrid' => 0, 'onsite' => 0];
foreach ($internships as $i) { $typeMap[$i['type']]++; }

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Key Metrics -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <?php
        $metrics = [
          ['label' => 'Total Students',      'value' => count($students),    'color' => 'blue',   'change' => '+6 this month',  'trend' => 'up', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>'],
          ['label' => 'Partner Companies',   'value' => count($companies),   'color' => 'purple', 'change' => '+2 this month',  'trend' => 'up', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/>'],
          ['label' => 'Active Internships',  'value' => count(array_filter($internships, fn($i) => $i['status'] === 'active')), 'color' => 'green', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>'],
          ['label' => 'Total Applications',  'value' => $appStats['total'], 'color' => 'amber',  'change' => '+18 this week',  'trend' => 'up', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
        ];
        foreach ($metrics as $m): echo renderStatCard($m); endforeach; ?>
      </div>

      <div class="grid lg:grid-cols-2 gap-5 mb-5">
        <!-- Application Status Funnel -->
        <div class="card p-5">
          <h3 class="font-semibold text-gray-900 mb-4">Application Status Distribution</h3>
          <?php
          $funnelData = [
            ['label' => 'Pending',      'count' => $appStats['pending'],      'color' => 'bg-amber-400',  'text' => 'text-amber-700'],
            ['label' => 'Under Review', 'count' => $appStats['under_review'], 'color' => 'bg-primary',    'text' => 'text-primary'],
            ['label' => 'Approved',     'count' => $appStats['approved'],     'color' => 'bg-green-400',  'text' => 'text-green-700'],
            ['label' => 'Rejected',     'count' => $appStats['rejected'],     'color' => 'bg-red-400',    'text' => 'text-red-600'],
          ];
          foreach ($funnelData as $fd):
            $pct = $appStats['total'] > 0 ? round($fd['count'] / $appStats['total'] * 100) : 0;
          ?>
            <div class="mb-3">
              <div class="flex justify-between text-xs mb-1">
                <span class="text-gray-600"><?= $fd['label'] ?></span>
                <span class="<?= $fd['text'] ?> font-semibold"><?= $fd['count'] ?> (<?= $pct ?>%)</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill <?= $fd['color'] ?>" style="width: <?= $pct ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>

          <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
            <span class="text-gray-500">Conversion Rate (Approved/Total)</span>
            <span class="font-bold text-green-600">
              <?= $appStats['total'] > 0 ? round($appStats['approved'] / $appStats['total'] * 100) : 0 ?>%
            </span>
          </div>
        </div>

        <!-- Internship Category Distribution -->
        <div class="card p-5">
          <h3 class="font-semibold text-gray-900 mb-4">Internships by Category</h3>
          <?php $maxCat = max(array_values($catMap)); ?>
          <?php foreach ($catMap as $cat => $cnt):
            $pct = round($cnt / $maxCat * 100);
            $totalCatApps = array_sum(array_column(array_filter($internships, fn($i) => $i['category'] === $cat), 'applications'));
          ?>
            <div class="flex items-center gap-3 mb-3">
              <div class="w-24 text-xs text-gray-600 flex-shrink-0"><?= htmlspecialchars($cat) ?></div>
              <div class="flex-1">
                <div class="progress-bar">
                  <div class="progress-fill bg-primary" style="width: <?= $pct ?>%"></div>
                </div>
              </div>
              <div class="text-xs text-right flex-shrink-0 w-16">
                <span class="font-semibold text-gray-900"><?= $cnt ?></span>
                <span class="text-gray-400"> listings</span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Work Type Breakdown -->
        <div class="card p-5">
          <h3 class="font-semibold text-gray-900 mb-4">Work Mode Distribution</h3>
          <div class="flex items-center justify-center gap-8">
            <?php
            $typeColors = ['remote' => ['bar' => 'bg-green-400', 'bg' => 'bg-green-50', 'text' => 'text-green-700'],
                           'hybrid' => ['bar' => 'bg-primary',   'bg' => 'bg-primary-50', 'text' => 'text-primary'],
                           'onsite' => ['bar' => 'bg-amber-400', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700']];
            $total = count($internships);
            foreach ($typeMap as $type => $cnt):
              $pct = $total > 0 ? round($cnt / $total * 100) : 0;
              $tc  = $typeColors[$type];
            ?>
              <div class="text-center">
                <div class="w-16 h-16 <?= $tc['bg'] ?> rounded-2xl flex items-center justify-center mx-auto mb-2">
                  <span class="text-xl font-bold <?= $tc['text'] ?>"><?= $pct ?>%</span>
                </div>
                <p class="text-sm font-semibold text-gray-800 capitalize"><?= $type ?></p>
                <p class="text-xs text-gray-500"><?= $cnt ?> listings</p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Stipend Distribution -->
        <div class="card p-5">
          <h3 class="font-semibold text-gray-900 mb-4">Stipend Distribution</h3>
          <?php $maxStipend = max(array_values($stipendRanges) ?: [1]); ?>
          <?php foreach ($stipendRanges as $range => $cnt):
            $pct = $maxStipend > 0 ? round($cnt / $maxStipend * 100) : 0;
          ?>
            <div class="mb-3">
              <div class="flex justify-between text-xs mb-1">
                <span class="text-gray-600">₹<?= $range ?>/mo</span>
                <span class="font-semibold text-gray-800"><?= $cnt ?> internship<?= $cnt !== 1 ? 's' : '' ?></span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill bg-purple-400" style="width: <?= $pct ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Recent Activity Log -->
      <div class="card p-5">
        <h3 class="font-semibold text-gray-900 mb-4">Recent Platform Activity</h3>
        <div class="space-y-3">
          <?php
          $activities = [
            ['icon' => '✅', 'text' => 'TechNova Solutions approved Arjun Sharma\'s application',     'time' => '2 hours ago',  'color' => 'bg-green-50'],
            ['icon' => '📋', 'text' => 'DataMind AI posted a new Machine Learning Intern role',        'time' => '4 hours ago',  'color' => 'bg-blue-50'],
            ['icon' => '👤', 'text' => 'New student registered: Priya Nair (NIT Trichy)',              'time' => '5 hours ago',  'color' => 'bg-primary-50'],
            ['icon' => '🏢', 'text' => 'GrowthPeak joined the platform (pending verification)',        'time' => '1 day ago',    'color' => 'bg-amber-50'],
            ['icon' => '📨', 'text' => 'Anjali Krishnan applied to UI/UX Intern at Pixelcraft',       'time' => '1 day ago',    'color' => 'bg-purple-50'],
            ['icon' => '🎓', 'text' => 'Prof. Anil Mehta approved 3 student applications',            'time' => '2 days ago',   'color' => 'bg-green-50'],
          ];
          foreach ($activities as $a): ?>
            <div class="flex items-center gap-3 p-3 <?= $a['color'] ?> rounded-xl">
              <span class="text-xl flex-shrink-0"><?= $a['icon'] ?></span>
              <p class="text-sm text-gray-700 flex-1"><?= htmlspecialchars($a['text']) ?></p>
              <span class="text-xs text-gray-400 flex-shrink-0"><?= $a['time'] ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
