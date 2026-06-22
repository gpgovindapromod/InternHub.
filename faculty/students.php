<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../data/applications.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../components/modal.php';

requireRole(ROLE_FACULTY);

$rootPath    = '..';
$pageTitle   = 'Students';
$pageHeading = 'My Students';
$currentPage = 'students';
$userRole    = ROLE_FACULTY;

$user     = getCurrentUser();
$students = getStudentsByFaculty($user['id'] ?? 1);

// Enrich with application data
foreach ($students as &$student) {
    $student['applications'] = getApplicationsByStudent($student['id']);
    $student['active_internship'] = null;
    foreach ($student['applications'] as $app) {
        if ($app['status'] === 'approved' && $app['start_date']) {
            $student['active_internship'] = $app;
            $student['active_internship']['internship'] = getInternshipById($app['internship_id']);
        }
    }
}
unset($student);

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Summary stats -->
      <div class="grid grid-cols-3 gap-4 mb-6">
        <?php
        $placed  = count(array_filter($students, fn($s) => !is_null($s['active_internship'])));
        $pending = count(array_filter($students, fn($s) => is_null($s['active_internship']) && !empty($s['applications'])));
        $notApplied = count(array_filter($students, fn($s) => empty($s['applications'])));
        $items = [
            ['label' => 'Placed', 'value' => $placed, 'color' => 'text-green-700', 'bg' => 'bg-green-50'],
            ['label' => 'Applications Pending', 'value' => $pending, 'color' => 'text-amber-700', 'bg' => 'bg-amber-50'],
            ['label' => 'Yet to Apply', 'value' => $notApplied, 'color' => 'text-gray-700', 'bg' => 'bg-gray-50'],
        ];
        foreach ($items as $item): ?>
          <div class="card p-4 <?= $item['bg'] ?>">
            <p class="text-2xl font-bold <?= $item['color'] ?>"><?= $item['value'] ?></p>
            <p class="text-xs text-gray-500"><?= $item['label'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Search -->
      <div class="card p-4 mb-5">
        <div class="relative max-w-sm">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input type="text" id="student-search" placeholder="Search students..."
                 class="form-input pl-9 py-2 text-sm"
                 onkeyup="filterTable('student-search','students-table')" />
        </div>
      </div>

      <!-- Students table -->
      <div class="card overflow-hidden">
        <div class="overflow-x-auto">
          <table class="data-table" id="students-table">
            <thead>
              <tr>
                <th>Student</th>
                <th>College / Dept</th>
                <th>CGPA</th>
                <th>Applications</th>
                <th>Status</th>
                <th>Details</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($students as $student):
                $appCount    = count($student['applications']);
                $hasActive   = !is_null($student['active_internship']);
                $hasPending  = !$hasActive && $appCount > 0;
              ?>
                <tr>
                  <td>
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-xl bg-primary-100 text-primary font-bold text-xs flex items-center justify-center flex-shrink-0">
                        <?= strtoupper(substr($student['name'], 0, 2)) ?>
                      </div>
                      <div>
                        <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($student['name']) ?></p>
                        <p class="text-xs text-gray-400"><?= htmlspecialchars($student['email']) ?></p>
                      </div>
                    </div>
                  </td>
                  <td>
                    <p class="text-sm text-gray-700"><?= htmlspecialchars($student['college']) ?></p>
                    <p class="text-xs text-gray-500"><?= htmlspecialchars($student['department']) ?> · <?= htmlspecialchars($student['year']) ?></p>
                  </td>
                  <td>
                    <span class="font-semibold <?= $student['cgpa'] >= 8 ? 'text-green-600' : ($student['cgpa'] >= 6.5 ? 'text-amber-600' : 'text-red-500') ?>">
                      <?= $student['cgpa'] ?>
                    </span>
                  </td>
                  <td>
                    <span class="font-medium text-gray-900"><?= $appCount ?></span>
                    <span class="text-xs text-gray-400 ml-1">application<?= $appCount !== 1 ? 's' : '' ?></span>
                  </td>
                  <td>
                    <?php if ($hasActive): ?>
                      <span class="badge-green">Placed</span>
                    <?php elseif ($hasPending): ?>
                      <span class="badge-yellow">Pending</span>
                    <?php else: ?>
                      <span class="badge-gray">Not Applied</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <button data-modal-open="modal-student-<?= $student['id'] ?>" class="btn-ghost btn-sm text-xs">
                      View Details
                    </button>
                  </td>
                </tr>

                <!-- Student detail modal -->
                <?php
                $skillsHtml = implode(' ', array_map(fn($s) => '<span class="badge-blue mr-1 mb-1">' . htmlspecialchars($s) . '</span>', $student['skills'] ?? []));

                $appsHtml = '';
                foreach ($student['applications'] as $app) {
                    $internship = getInternshipById($app['internship_id']);
                    $badge      = getStatusBadgeClass($app['status']);
                    $appsHtml  .= '<div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">';
                    $appsHtml  .= '<div><p class="text-sm font-medium text-gray-800">' . htmlspecialchars($internship['title'] ?? '') . '</p>';
                    $appsHtml  .= '<p class="text-xs text-gray-500">' . htmlspecialchars($internship['company'] ?? '') . '</p></div>';
                    $appsHtml  .= '<span class="' . $badge . '">' . getStatusLabel($app['status']) . '</span></div>';
                }
                if (!$appsHtml) $appsHtml = '<p class="text-sm text-gray-400 italic">No applications yet.</p>';

                $activeSection = '';
                if ($hasActive) {
                    $ai = $student['active_internship'];
                    $activeSection = '
                      <div class="p-3 bg-green-50 rounded-xl border border-green-200">
                        <p class="text-xs font-semibold text-green-700 mb-1">🎉 ACTIVE INTERNSHIP</p>
                        <p class="text-sm font-bold text-gray-900">' . htmlspecialchars($ai['internship']['title'] ?? '') . '</p>
                        <p class="text-xs text-gray-600">' . htmlspecialchars($ai['internship']['company'] ?? '') . ' · '
                          . date('d M Y', strtotime($ai['start_date'])) . ' to ' . date('d M Y', strtotime($ai['end_date'])) . '</p>
                        <div class="mt-2">
                          <div class="flex justify-between text-xs text-gray-500 mb-1"><span>Progress</span><span>' . $ai['progress'] . '%</span></div>
                          <div class="progress-bar"><div class="progress-fill bg-green-400" style="width:' . $ai['progress'] . '%"></div></div>
                        </div>
                      </div>';
                }

                $modalBody = '
                  <div class="space-y-4">
                    <div class="flex items-center gap-3">
                      <div class="w-14 h-14 rounded-xl bg-primary-100 text-primary text-lg font-bold flex items-center justify-center">'
                        . strtoupper(substr($student['name'], 0, 2)) . '
                      </div>
                      <div>
                        <h3 class="font-bold">' . htmlspecialchars($student['name']) . '</h3>
                        <p class="text-sm text-gray-500">' . htmlspecialchars($student['email']) . '</p>
                        <p class="text-sm text-gray-500">' . htmlspecialchars($student['college']) . ' | CGPA: ' . $student['cgpa'] . '</p>
                      </div>
                    </div>
                    ' . $activeSection . '
                    <div><p class="text-xs font-semibold text-gray-500 uppercase mb-2">Skills</p><div class="flex flex-wrap">' . $skillsHtml . '</div></div>
                    <div><p class="text-xs font-semibold text-gray-500 uppercase mb-2">Applications</p>' . $appsHtml . '</div>
                  </div>';

                echo renderModal(['id' => 'modal-student-' . $student['id'], 'title' => $student['name'] . ' – Profile', 'body' => $modalBody, 'size' => 'lg']);
                ?>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
