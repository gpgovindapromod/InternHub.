<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/applications.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../components/modal.php';

requireRole(ROLE_COMPANY);

$rootPath    = '..';
$pageTitle   = 'Applicants';
$pageHeading = 'Applicant Management';
$currentPage = 'applicants';
$userRole    = ROLE_COMPANY;

$user = getCurrentUser();

// Collect all applications for this company's internships
$myInternships = getInternshipsByCompany($user['id']);
$allApps       = [];
foreach ($myInternships as $internship) {
    foreach (getApplicationsByInternship($internship['id']) as $app) {
        $app['internship'] = $internship;
        $app['student']    = getStudentById($app['student_id']);
        $allApps[]         = $app;
    }
}

// Filter by internship or status
$filterInternship = (int)($_GET['id'] ?? 0);
$filterStatus     = $_GET['status'] ?? '';

if ($filterInternship) $allApps = array_filter($allApps, fn($a) => $a['internship_id'] === $filterInternship);
if ($filterStatus)     $allApps = array_filter($allApps, fn($a) => $a['status'] === $filterStatus);
$allApps = array_values($allApps);

// Counts per status
$counts = ['total' => count($allApps)];
foreach (['pending', 'under_review', 'approved', 'rejected'] as $s) {
    $counts[$s] = count(array_filter($allApps, fn($a) => $a['status'] === $s));
}

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Stats row -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <?php
        $statItems = [
          ['label' => 'Total Applicants', 'value' => $counts['total'],      'color' => 'text-gray-900', 'bg' => 'bg-gray-50'],
          ['label' => 'Pending',           'value' => $counts['pending'],     'color' => 'text-amber-700', 'bg' => 'bg-amber-50'],
          ['label' => 'Under Review',      'value' => $counts['under_review'],'color' => 'text-primary',   'bg' => 'bg-primary-50'],
          ['label' => 'Approved',          'value' => $counts['approved'],    'color' => 'text-green-700', 'bg' => 'bg-green-50'],
        ];
        foreach ($statItems as $s): ?>
          <div class="card p-4 <?= $s['bg'] ?>">
            <p class="text-2xl font-bold <?= $s['color'] ?>"><?= $s['value'] ?></p>
            <p class="text-xs text-gray-500 mt-0.5"><?= $s['label'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Filters -->
      <div class="card p-4 mb-5 flex flex-wrap gap-3 items-end">
        <form method="GET" action="" class="flex flex-wrap gap-3 items-end w-full">
          <div>
            <label class="form-label text-xs">Filter by Internship</label>
            <select name="id" class="form-input py-2 text-sm w-56">
              <option value="">All Internships</option>
              <?php foreach ($myInternships as $i): ?>
                <option value="<?= $i['id'] ?>" <?= $filterInternship === $i['id'] ? 'selected' : '' ?>><?= htmlspecialchars($i['title']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label text-xs">Status</label>
            <select name="status" class="form-input py-2 text-sm w-40">
              <option value="">All Status</option>
              <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
              <option value="under_review" <?= $filterStatus === 'under_review' ? 'selected' : '' ?>>Under Review</option>
              <option value="approved" <?= $filterStatus === 'approved' ? 'selected' : '' ?>>Approved</option>
              <option value="rejected" <?= $filterStatus === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
          </div>
          <button type="submit" class="btn-primary py-2">Apply Filters</button>
          <?php if ($filterInternship || $filterStatus): ?>
            <a href="<?= $rootPath ?>/company/applicants.php" class="btn-ghost py-2 text-sm">Clear</a>
          <?php endif; ?>
        </form>
      </div>

      <!-- Applicants Table -->
      <?php if (empty($allApps)): ?>
        <div class="card p-12 text-center">
          <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <h3 class="font-semibold text-gray-700 mb-1">No applicants found</h3>
          <p class="text-sm text-gray-500">Applications will appear here once students apply.</p>
        </div>
      <?php else: ?>
        <div class="card overflow-hidden">
          <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900 text-sm">Applicants (<?= count($allApps) ?>)</h3>
            <div class="relative max-w-xs">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input type="text" id="app-search" placeholder="Search applicants..." class="form-input pl-9 py-2 text-sm" onkeyup="filterTable('app-search','applicants-table')" />
            </div>
          </div>
          <div class="overflow-x-auto">
            <table class="data-table" id="applicants-table">
              <thead>
                <tr>
                  <th>Applicant</th>
                  <th>Position</th>
                  <th>Applied</th>
                  <th>Faculty</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($allApps as $app):
                  $student    = $app['student'] ?? [];
                  $internship = $app['internship'] ?? [];
                  $badge      = getStatusBadgeClass($app['status']);
                  $fBadge     = $app['faculty_status'] === 'approved' ? 'badge-green' : ($app['faculty_status'] === 'pending' ? 'badge-yellow' : 'badge-red');
                ?>
                  <tr>
                    <td>
                      <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-primary-100 flex items-center justify-center text-xs font-bold text-primary flex-shrink-0">
                          <?= strtoupper(substr($student['name'] ?? 'U', 0, 2)) ?>
                        </div>
                        <div>
                          <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($student['name'] ?? '') ?></p>
                          <p class="text-xs text-gray-500"><?= htmlspecialchars($student['college'] ?? '') ?></p>
                        </div>
                      </div>
                    </td>
                    <td>
                      <p class="text-sm font-medium text-gray-800"><?= htmlspecialchars($internship['title'] ?? '') ?></p>
                      <p class="text-xs text-gray-500"><?= htmlspecialchars($student['cgpa'] ? 'CGPA: ' . $student['cgpa'] : '') ?></p>
                    </td>
                    <td class="text-xs text-gray-500"><?= date('d M Y', strtotime($app['applied_date'])) ?></td>
                    <td><span class="<?= $fBadge ?> capitalize"><?= $app['faculty_status'] ?></span></td>
                    <td><span class="<?= $badge ?>"><?= getStatusLabel($app['status']) ?></span></td>
                    <td>
                      <div class="flex items-center gap-1">
                        <button data-modal-open="modal-app-<?= $app['id'] ?>" class="btn-ghost btn-sm text-xs">View</button>
                        <?php if ($app['status'] !== 'approved' && $app['status'] !== 'rejected'): ?>
                          <button onclick="confirmAction('Approve this applicant?', () => showToast('Applicant approved!', 'success'))"
                                  class="btn-success btn-sm text-xs">Accept</button>
                          <button onclick="confirmAction('Reject this application?', () => showToast('Application rejected.', 'error'))"
                                  class="btn-danger btn-sm text-xs">Reject</button>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>

                  <!-- Applicant detail modal -->
                  <?php
                  $modalBody = '
                    <div class="space-y-4">
                      <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-xl bg-primary-100 flex items-center justify-center font-bold text-primary text-lg flex-shrink-0">
                          ' . strtoupper(substr($student['name'] ?? 'U', 0, 2)) . '
                        </div>
                        <div>
                          <h3 class="font-bold text-gray-900">' . htmlspecialchars($student['name'] ?? '') . '</h3>
                          <p class="text-sm text-gray-500">' . htmlspecialchars($student['email'] ?? '') . '</p>
                          <p class="text-sm text-gray-500">' . htmlspecialchars($student['college'] ?? '') . ' · ' . htmlspecialchars($student['department'] ?? '') . '</p>
                          <p class="text-sm text-gray-500">CGPA: ' . htmlspecialchars($student['cgpa'] ?? '') . ' · ' . htmlspecialchars($student['year'] ?? '') . '</p>
                        </div>
                      </div>
                      <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Skills</p>
                        <div class="flex flex-wrap gap-1.5">' .
                          implode('', array_map(fn($s) => '<span class="badge-blue">' . htmlspecialchars($s) . '</span>', $student['skills'] ?? [])) .
                        '</div>
                      </div>
                      <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Cover Letter</p>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">' . htmlspecialchars($app['cover_letter']) . '</p>
                      </div>
                    </div>';
                  $modalFooter = '
                    <button class="btn-ghost" data-modal-close>Close</button>
                    <a href="' . ($student['linkedin'] ?? '#') . '" target="_blank" class="btn-secondary btn-sm">LinkedIn</a>
                    <button onclick="showToast(\'Applicant approved!\', \'success\')" class="btn-success">Accept</button>
                    <button onclick="showToast(\'Application rejected.\', \'error\')" class="btn-danger">Reject</button>';
                  echo renderModal(['id' => 'modal-app-' . $app['id'], 'title' => 'Application – ' . ($student['name'] ?? ''), 'body' => $modalBody, 'footer' => $modalFooter, 'size' => 'lg']);
                  ?>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
