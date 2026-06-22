<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/applications.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../components/alert.php';

requireRole(ROLE_STUDENT);

$rootPath    = '..';
$pageTitle   = 'My Applications';
$pageHeading = 'My Applications';
$currentPage = 'status';
$userRole    = ROLE_STUDENT;

$user        = getCurrentUser();
$myApps      = getApplicationsByStudent($user['id']);

// Enrich with internship data
$enriched = array_map(function($app) {
    $app['internship'] = getInternshipById($app['internship_id']);
    return $app;
}, $myApps);

$filterStatus = $_GET['status'] ?? '';
if ($filterStatus) {
    $enriched = array_filter($enriched, fn($a) => $a['status'] === $filterStatus);
}

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Status filter tabs -->
      <div class="flex gap-2 flex-wrap mb-6">
        <?php
        $tabs = ['All' => '', 'Pending' => 'pending', 'Under Review' => 'under_review', 'Approved' => 'approved', 'Rejected' => 'rejected'];
        foreach ($tabs as $label => $val): ?>
          <a href="?<?= $val ? 'status=' . $val : '' ?>"
             class="px-4 py-2 text-sm font-medium rounded-xl transition-colors
                    <?= $filterStatus === $val ? 'bg-primary text-white' : 'bg-white text-gray-600 border border-gray-200 hover:border-primary hover:text-primary' ?>">
            <?= $label ?>
            <?php
            $cnt = count(array_filter($myApps, fn($a) => !$val || $a['status'] === $val));
            if ($val): ?><span class="ml-1 text-xs opacity-75">(<?= $cnt ?>)</span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Applications list -->
      <?php if (empty($enriched)): ?>
        <div class="card p-12 text-center">
          <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <h3 class="font-semibold text-gray-700 mb-1">No applications yet</h3>
          <p class="text-sm text-gray-500 mb-4">Start applying to internships to see them here.</p>
          <a href="<?= $rootPath ?>/student/internships.php" class="btn-primary">Browse Internships</a>
        </div>
      <?php else: ?>
        <div class="space-y-4">
          <?php foreach ($enriched as $app):
            $i         = $app['internship'];
            $badge     = getStatusBadgeClass($app['status']);
            $statusLbl = getStatusLabel($app['status']);
            $steps = [
              ['label' => 'Applied',      'done' => true],
              ['label' => 'Faculty Review','done' => $app['faculty_status'] === 'approved'],
              ['label' => 'Company Review','done' => in_array($app['status'], ['under_review', 'approved'])],
              ['label' => 'Decision',      'done' => in_array($app['status'], ['approved', 'rejected'])],
            ];
          ?>
            <div class="card p-5">
              <div class="flex items-start gap-4">
                <!-- Company avatar -->
                <div class="w-12 h-12 rounded-xl bg-primary-100 text-primary font-bold text-sm flex items-center justify-center flex-shrink-0">
                  <?= strtoupper(substr($i['company'] ?? 'CO', 0, 2)) ?>
                </div>

                <div class="flex-1 min-w-0">
                  <div class="flex items-start justify-between gap-2 flex-wrap">
                    <div>
                      <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($i['title'] ?? 'Internship') ?></h3>
                      <p class="text-sm text-gray-500"><?= htmlspecialchars($i['company'] ?? '') ?> · <?= htmlspecialchars($i['location'] ?? '') ?></p>
                    </div>
                    <span class="<?= $badge ?>"><?= $statusLbl ?></span>
                  </div>

                  <!-- Application details -->
                  <div class="flex flex-wrap gap-4 mt-3 text-xs text-gray-500">
                    <span>Applied: <strong class="text-gray-700"><?= date('d M Y', strtotime($app['applied_date'])) ?></strong></span>
                    <span>Duration: <strong class="text-gray-700"><?= htmlspecialchars($i['duration'] ?? '') ?></strong></span>
                    <span>Stipend: <strong class="text-gray-700">₹<?= number_format($i['stipend'] ?? 0) ?>/mo</strong></span>
                    <?php if ($app['start_date']): ?>
                      <span>Start: <strong class="text-green-700"><?= date('d M Y', strtotime($app['start_date'])) ?></strong></span>
                    <?php endif; ?>
                  </div>

                  <!-- Progress tracker -->
                  <div class="mt-4">
                    <div class="flex items-center gap-0">
                      <?php foreach ($steps as $idx => $step): ?>
                        <div class="flex items-center <?= $idx < count($steps) - 1 ? 'flex-1' : '' ?>">
                          <div class="flex flex-col items-center">
                            <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0
                                        <?= $step['done'] ? 'bg-primary text-white' : 'bg-gray-200 text-gray-400' ?>">
                              <?php if ($step['done']): ?>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                              <?php else: ?>
                                <?= $idx + 1 ?>
                              <?php endif; ?>
                            </div>
                            <span class="text-xs mt-1 text-center w-16 leading-tight <?= $step['done'] ? 'text-primary font-medium' : 'text-gray-400' ?>">
                              <?= $step['label'] ?>
                            </span>
                          </div>
                          <?php if ($idx < count($steps) - 1): ?>
                            <div class="flex-1 h-0.5 mx-1 mt-[-14px] <?= $step['done'] ? 'bg-primary' : 'bg-gray-200' ?>"></div>
                          <?php endif; ?>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </div>

                  <!-- Company/Faculty notes -->
                  <?php if ($app['status'] === 'approved' && $app['offer_date']): ?>
                    <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-xl text-sm text-green-800">
                      🎉 <strong>Congratulations!</strong> You've been selected! Offer letter sent on <?= date('d M Y', strtotime($app['offer_date'])) ?>.
                    </div>
                  <?php elseif ($app['status'] === 'rejected'): ?>
                    <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                      <?= htmlspecialchars($app['company_notes'] ?? 'Unfortunately, your application was not selected this time.') ?>
                    </div>
                  <?php elseif ($app['company_notes']): ?>
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-xl text-sm text-blue-800">
                      <strong>Company note:</strong> <?= htmlspecialchars($app['company_notes']) ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>

              <!-- Actions -->
              <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-2">
                <button data-modal-open="modal-cover-<?= $app['id'] ?>" class="btn-ghost btn-sm">
                  View Cover Letter
                </button>
                <?php if ($app['status'] === 'pending'): ?>
                  <button onclick="confirmAction('Withdraw this application?', () => window.location='?withdraw=<?= $app['id'] ?>')"
                          class="btn-sm text-red-500 hover:bg-red-50 transition-colors px-3 py-1.5 rounded-lg text-sm font-medium">
                    Withdraw
                  </button>
                <?php endif; ?>
              </div>
            </div>

            <!-- Cover letter modal -->
            <?php
            require_once __DIR__ . '/../components/modal.php';
            echo renderModal([
              'id'    => 'modal-cover-' . $app['id'],
              'title' => 'Cover Letter – ' . ($i['title'] ?? ''),
              'body'  => '<p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed">' . htmlspecialchars($app['cover_letter']) . '</p>',
            ]);
            ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
