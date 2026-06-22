<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/applications.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../components/modal.php';
require_once __DIR__ . '/../components/alert.php';

requireRole(ROLE_FACULTY);

$rootPath    = '..';
$pageTitle   = 'Applications';
$pageHeading = 'Review Applications';
$currentPage = 'applications';
$userRole    = ROLE_FACULTY;

// Enrich all applications
$allApps = array_map(function($app) {
    $app['internship'] = getInternshipById($app['internship_id']);
    $app['student']    = getStudentById($app['student_id']);
    return $app;
}, getAllApplications());

$filterStatus = $_GET['status'] ?? 'pending';
$filtered = $filterStatus ? array_filter($allApps, fn($a) => $a['faculty_status'] === $filterStatus) : $allApps;
$filtered = array_values($filtered);

$pendingCount = count(array_filter($allApps, fn($a) => $a['faculty_status'] === 'pending'));

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <?php if ($pendingCount > 0): ?>
        <div class="alert-warning mb-5 rounded-xl p-4">
          <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
          </svg>
          <span><strong><?= $pendingCount ?> application<?= $pendingCount > 1 ? 's' : '' ?></strong> awaiting your review.</span>
        </div>
      <?php endif; ?>

      <!-- Status filter tabs -->
      <div class="flex flex-wrap gap-2 mb-5">
        <?php
        $tabs = [
          'All'       => '',
          'Pending'   => 'pending',
          'Approved'  => 'approved',
          'Rejected'  => 'rejected',
        ];
        foreach ($tabs as $label => $val): ?>
          <a href="?<?= $val ? 'status=' . $val : '' ?>"
             class="px-4 py-2 text-sm font-medium rounded-xl transition-colors
                    <?= $filterStatus === $val ? 'bg-primary text-white' : 'bg-white text-gray-600 border border-gray-200 hover:border-primary hover:text-primary' ?>">
            <?= $label ?>
            <?php $cnt = count(array_filter($allApps, fn($a) => !$val || $a['faculty_status'] === $val)); ?>
            <span class="ml-1 text-xs opacity-75">(<?= $cnt ?>)</span>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Applications list -->
      <?php if (empty($filtered)): ?>
        <div class="card p-12 text-center">
          <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
          </svg>
          <h3 class="font-semibold text-gray-700 mb-1">No applications in this category</h3>
        </div>
      <?php else: ?>
        <div class="space-y-4">
          <?php foreach ($filtered as $app):
            $student    = $app['student']    ?? [];
            $internship = $app['internship'] ?? [];
            $fBadge     = $app['faculty_status'] === 'approved' ? 'badge-green' : ($app['faculty_status'] === 'pending' ? 'badge-yellow' : 'badge-red');
          ?>
            <div class="card p-5">
              <div class="flex items-start gap-4 flex-wrap">
                <!-- Student avatar -->
                <div class="w-12 h-12 rounded-xl bg-primary-100 text-primary font-bold flex items-center justify-center flex-shrink-0">
                  <?= strtoupper(substr($student['name'] ?? 'S', 0, 2)) ?>
                </div>

                <div class="flex-1 min-w-0">
                  <div class="flex items-start justify-between gap-2 flex-wrap">
                    <div>
                      <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($student['name'] ?? '') ?></h3>
                      <p class="text-xs text-gray-500"><?= htmlspecialchars($student['college'] ?? '') ?> · <?= htmlspecialchars($student['department'] ?? '') ?> · <?= htmlspecialchars($student['year'] ?? '') ?></p>
                    </div>
                    <span class="<?= $fBadge ?> capitalize">Faculty: <?= $app['faculty_status'] ?></span>
                  </div>

                  <!-- Internship info -->
                  <div class="mt-3 p-3 bg-gray-50 rounded-xl">
                    <div class="flex items-center gap-2 flex-wrap">
                      <span class="font-medium text-sm text-gray-900"><?= htmlspecialchars($internship['title'] ?? '') ?></span>
                      <span class="text-gray-400">·</span>
                      <span class="text-sm text-gray-600"><?= htmlspecialchars($internship['company'] ?? '') ?></span>
                      <span class="text-gray-400">·</span>
                      <span class="text-xs text-gray-500"><?= htmlspecialchars($internship['location'] ?? '') ?></span>
                      <span class="text-xs font-semibold text-primary ml-auto">₹<?= number_format($internship['stipend'] ?? 0) ?>/mo</span>
                    </div>
                  </div>

                  <!-- Student metrics -->
                  <div class="flex flex-wrap gap-4 mt-3 text-xs text-gray-500">
                    <span>CGPA: <strong class="text-gray-800"><?= $student['cgpa'] ?? 'N/A' ?></strong></span>
                    <span>Applied: <strong class="text-gray-800"><?= date('d M Y', strtotime($app['applied_date'])) ?></strong></span>
                    <span>Company Status: <strong class="text-gray-800"><?= getStatusLabel($app['status']) ?></strong></span>
                  </div>

                  <!-- Cover letter preview -->
                  <p class="text-xs text-gray-500 mt-2 line-clamp-2 leading-relaxed">
                    <?= htmlspecialchars(substr($app['cover_letter'], 0, 180)) ?>...
                  </p>
                </div>
              </div>

              <!-- Actions -->
              <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-2 flex-wrap">
                <button data-modal-open="modal-faculty-<?= $app['id'] ?>" class="btn-secondary btn-sm">
                  View Full Application
                </button>
                <?php if ($app['faculty_status'] === 'pending'): ?>
                  <button onclick="confirmAction('Approve this student\'s application?', () => { showToast('Application approved and forwarded to company!', 'success'); })"
                          class="btn-success btn-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Approve & Forward
                  </button>
                  <button onclick="confirmAction('Reject this application?', () => showToast('Application rejected.', 'error'))"
                          class="btn-danger btn-sm">
                    Reject
                  </button>
                <?php elseif ($app['faculty_status'] === 'approved'): ?>
                  <span class="text-xs text-green-600 font-medium flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Approved <?= $app['faculty_notes'] ? '– ' . htmlspecialchars(substr($app['faculty_notes'], 0, 60)) : '' ?>
                  </span>
                <?php elseif ($app['faculty_status'] === 'rejected'): ?>
                  <span class="text-xs text-red-500 font-medium">Rejected by faculty</span>
                <?php endif; ?>
              </div>
            </div>

            <!-- Full application modal -->
            <?php
            $skills = implode('', array_map(fn($s) => '<span class="badge-blue mr-1 mb-1">' . htmlspecialchars($s) . '</span>', $student['skills'] ?? []));
            $modalBody = '
              <div class="space-y-4">
                <div class="flex gap-4">
                  <div class="w-14 h-14 rounded-xl bg-primary-100 text-primary font-bold text-lg flex items-center justify-center flex-shrink-0">'
                    . strtoupper(substr($student['name'] ?? 'S', 0, 2)) . '
                  </div>
                  <div>
                    <h3 class="font-bold text-gray-900">' . htmlspecialchars($student['name'] ?? '') . '</h3>
                    <p class="text-sm text-gray-500">' . htmlspecialchars($student['email'] ?? '') . '</p>
                    <p class="text-sm text-gray-500">' . htmlspecialchars($student['college'] ?? '') . ' | CGPA: ' . htmlspecialchars($student['cgpa'] ?? '') . '</p>
                  </div>
                </div>
                <div><p class="text-xs font-semibold text-gray-500 uppercase mb-1">Skills</p><div class="flex flex-wrap">' . $skills . '</div></div>
                <div class="p-3 bg-gray-50 rounded-xl">
                  <p class="text-xs font-semibold text-gray-500 mb-1">Applying For</p>
                  <p class="text-sm font-medium">' . htmlspecialchars($internship['title'] ?? '') . ' at ' . htmlspecialchars($internship['company'] ?? '') . '</p>
                  <p class="text-xs text-gray-500 mt-0.5">₹' . number_format($internship['stipend'] ?? 0) . '/mo · ' . htmlspecialchars($internship['duration'] ?? '') . '</p>
                </div>
                <div>
                  <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Cover Letter</p>
                  <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">' . htmlspecialchars($app['cover_letter']) . '</p>
                </div>
                <div class="form-group">
                  <label class="form-label text-xs">Faculty Notes (optional)</label>
                  <textarea rows="2" class="form-input resize-none text-sm" placeholder="Add notes for your review record...">' . htmlspecialchars($app['faculty_notes'] ?? '') . '</textarea>
                </div>
              </div>';
            $modalFooter = '
              <button class="btn-ghost" data-modal-close>Close</button>
              ' . ($app['faculty_status'] === 'pending' ? '
              <button onclick="showToast(\'Rejected.\', \'error\')" class="btn-danger">Reject</button>
              <button onclick="showToast(\'Approved and forwarded!\', \'success\')" class="btn-success">Approve & Forward</button>' : '');
            echo renderModal(['id' => 'modal-faculty-' . $app['id'], 'title' => 'Application Review', 'body' => $modalBody, 'footer' => $modalFooter, 'size' => 'lg']);
            ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
