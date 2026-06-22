<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../data/applications.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../components/stats_card.php';

requireRole(ROLE_FACULTY);

$rootPath    = '..';
$pageTitle   = 'Reports';
$pageHeading = 'Internship Reports';
$currentPage = 'reports';
$userRole    = ROLE_FACULTY;

$user         = getCurrentUser();
$myStudents   = getStudentsByFaculty($user['id'] ?? 1);
$allApps      = getAllApplications();
$studentIds   = array_column($myStudents, 'id');
$studentApps  = array_filter($allApps, fn($a) => in_array($a['student_id'], $studentIds));

$placed       = count(array_filter($studentApps, fn($a) => $a['status'] === 'approved'));
$pending      = count(array_filter($studentApps, fn($a) => $a['status'] === 'pending'));
$total        = count($studentApps);

// Placement by company
$companyMap = [];
foreach ($studentApps as $app) {
    if ($app['status'] === 'approved') {
        $i = getInternshipById($app['internship_id']);
        $co = $i['company'] ?? 'Unknown';
        $companyMap[$co] = ($companyMap[$co] ?? 0) + 1;
    }
}
arsort($companyMap);

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Key metrics -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <?php
        $stats = [
          ['label' => 'Total Students',    'value' => count($myStudents), 'color' => 'blue',   'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>'],
          ['label' => 'Total Applications','value' => $total,             'color' => 'purple', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
          ['label' => 'Students Placed',  'value' => $placed,            'color' => 'green',  'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
          ['label' => 'Placement Rate',   'value' => count($myStudents) ? round($placed / count($myStudents) * 100) . '%' : '0%', 'color' => 'amber', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
        ];
        require_once __DIR__ . '/../components/stats_card.php';
        foreach ($stats as $stat): echo renderStatCard($stat); endforeach; ?>
      </div>

      <div class="grid lg:grid-cols-2 gap-5">
        <!-- Application status distribution -->
        <div class="card p-5">
          <h3 class="font-semibold text-gray-900 mb-4">Application Status (My Students)</h3>
          <?php
          $statuses = ['approved' => 'Approved', 'pending' => 'Pending', 'under_review' => 'Under Review', 'rejected' => 'Rejected'];
          $barColors = ['approved' => 'bg-green-400', 'pending' => 'bg-amber-400', 'under_review' => 'bg-primary', 'rejected' => 'bg-red-400'];
          foreach ($statuses as $key => $label):
            $cnt = count(array_filter($studentApps, fn($a) => $a['status'] === $key));
            $pct = $total > 0 ? round($cnt / $total * 100) : 0;
          ?>
            <div class="mb-3">
              <div class="flex justify-between text-xs text-gray-600 mb-1">
                <span><?= $label ?></span>
                <span class="font-semibold"><?= $cnt ?> (<?= $pct ?>%)</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill <?= $barColors[$key] ?>" style="width: <?= $pct ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Placement by company -->
        <div class="card p-5">
          <h3 class="font-semibold text-gray-900 mb-4">Placements by Company</h3>
          <?php if (empty($companyMap)): ?>
            <p class="text-sm text-gray-400 italic">No placements yet.</p>
          <?php else: ?>
            <?php $maxVal = max(array_values($companyMap)); ?>
            <?php foreach ($companyMap as $company => $count): ?>
              <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 rounded-lg bg-primary-100 text-primary text-xs font-bold flex items-center justify-center flex-shrink-0">
                  <?= strtoupper(substr($company, 0, 2)) ?>
                </div>
                <div class="flex-1">
                  <div class="flex justify-between text-xs mb-1">
                    <span class="font-medium text-gray-700"><?= htmlspecialchars($company) ?></span>
                    <span class="text-gray-500"><?= $count ?> student<?= $count > 1 ? 's' : '' ?></span>
                  </div>
                  <div class="progress-bar">
                    <div class="progress-fill bg-primary" style="width: <?= round($count / $maxVal * 100) ?>%"></div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- Students list with progress -->
        <div class="card p-5 lg:col-span-2">
          <h3 class="font-semibold text-gray-900 mb-4">Student Progress Overview</h3>
          <div class="overflow-x-auto">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Student</th>
                  <th>College</th>
                  <th>CGPA</th>
                  <th>Applications</th>
                  <th>Status</th>
                  <th>Internship</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($myStudents as $student):
                  $apps    = array_filter($allApps, fn($a) => $a['student_id'] === $student['id']);
                  $active  = array_filter($apps, fn($a) => $a['status'] === 'approved' && $a['start_date']);
                  $active  = array_values($active);
                  $hasActive = !empty($active);
                ?>
                  <tr>
                    <td>
                      <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-primary-100 text-primary text-xs font-bold flex items-center justify-center">
                          <?= strtoupper(substr($student['name'], 0, 2)) ?>
                        </div>
                        <div>
                          <p class="text-sm font-medium"><?= htmlspecialchars($student['name']) ?></p>
                          <p class="text-xs text-gray-400"><?= htmlspecialchars($student['year']) ?></p>
                        </div>
                      </div>
                    </td>
                    <td class="text-sm text-gray-600"><?= htmlspecialchars($student['college']) ?></td>
                    <td>
                      <span class="font-semibold text-sm <?= $student['cgpa'] >= 8 ? 'text-green-600' : 'text-amber-600' ?>">
                        <?= $student['cgpa'] ?>
                      </span>
                    </td>
                    <td class="text-sm text-center"><?= count($apps) ?></td>
                    <td>
                      <?php if ($hasActive): ?>
                        <span class="badge-green">Placed</span>
                      <?php elseif (count($apps) > 0): ?>
                        <span class="badge-yellow">Applied</span>
                      <?php else: ?>
                        <span class="badge-gray">Not Applied</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($hasActive):
                        $ai = $active[0];
                        $internship = getInternshipById($ai['internship_id']);
                      ?>
                        <p class="text-xs font-medium text-gray-800 truncate max-w-36"><?= htmlspecialchars($internship['title'] ?? '') ?></p>
                        <p class="text-xs text-gray-400"><?= htmlspecialchars($internship['company'] ?? '') ?></p>
                      <?php else: ?>
                        <span class="text-xs text-gray-400">–</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
