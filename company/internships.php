<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../data/applications.php';

requireRole(ROLE_COMPANY);

$rootPath    = '..';
$pageTitle   = 'My Internships';
$pageHeading = 'My Internships';
$currentPage = 'internships';
$userRole    = ROLE_COMPANY;

$user          = getCurrentUser();
$myInternships = array_values(getInternshipsByCompany($user['id']));

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Header row -->
      <div class="flex items-center justify-between mb-6">
        <div>
          <p class="text-sm text-gray-500"><?= count($myInternships) ?> listing<?= count($myInternships) !== 1 ? 's' : '' ?> total</p>
        </div>
        <a href="<?= $rootPath ?>/company/post_internship.php" class="btn-primary">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Post New Internship
        </a>
      </div>

      <?php if (empty($myInternships)): ?>
        <div class="card p-12 text-center">
          <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
          <h3 class="font-semibold text-gray-700 mb-2">No internships posted yet</h3>
          <p class="text-sm text-gray-500 mb-4">Start attracting talent by posting your first internship.</p>
          <a href="<?= $rootPath ?>/company/post_internship.php" class="btn-primary">Post Internship</a>
        </div>
      <?php else: ?>
        <div class="space-y-4">
          <?php foreach ($myInternships as $i):
            $apps    = getApplicationsByInternship($i['id']);
            $pending = count(array_filter($apps, fn($a) => $a['status'] === 'pending'));
            $approved = count(array_filter($apps, fn($a) => $a['status'] === 'approved'));
          ?>
            <div class="card p-5">
              <div class="flex items-start gap-4 flex-wrap">
                <!-- Icon -->
                <div class="w-12 h-12 rounded-xl bg-primary-100 text-primary font-bold flex items-center justify-center flex-shrink-0">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                  </svg>
                </div>

                <div class="flex-1 min-w-0">
                  <div class="flex items-start justify-between gap-2 flex-wrap">
                    <div>
                      <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($i['title']) ?></h3>
                      <div class="flex flex-wrap gap-3 mt-1 text-xs text-gray-500">
                        <span><?= htmlspecialchars($i['location']) ?></span>
                        <span>·</span>
                        <span><?= htmlspecialchars($i['duration']) ?></span>
                        <span>·</span>
                        <span class="font-medium text-gray-700">₹<?= number_format($i['stipend']) ?>/mo</span>
                        <span>·</span>
                        <span class="text-red-400">Closes <?= date('d M Y', strtotime($i['deadline'])) ?></span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2">
                      <span class="<?= $i['status'] === 'active' ? 'badge-green' : 'badge-gray' ?> capitalize"><?= $i['status'] ?></span>
                      <span class="badge <?= $i['type'] === 'remote' ? 'badge-blue' : 'badge-yellow' ?> capitalize"><?= $i['type'] ?></span>
                    </div>
                  </div>

                  <!-- Application stats -->
                  <div class="flex flex-wrap gap-6 mt-4 pt-4 border-t border-gray-100">
                    <div class="text-center">
                      <p class="text-lg font-bold text-gray-900"><?= count($apps) ?></p>
                      <p class="text-xs text-gray-500">Total Applied</p>
                    </div>
                    <div class="text-center">
                      <p class="text-lg font-bold text-amber-600"><?= $pending ?></p>
                      <p class="text-xs text-gray-500">Pending Review</p>
                    </div>
                    <div class="text-center">
                      <p class="text-lg font-bold text-green-600"><?= $approved ?></p>
                      <p class="text-xs text-gray-500">Selected</p>
                    </div>
                    <div class="text-center">
                      <p class="text-lg font-bold text-gray-700"><?= $i['openings'] ?></p>
                      <p class="text-xs text-gray-500">Openings</p>
                    </div>

                    <div class="flex-1"></div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                      <a href="<?= $rootPath ?>/company/applicants.php?id=<?= $i['id'] ?>" class="btn-primary btn-sm">
                        View Applicants
                      </a>
                      <button onclick="showToast('Edit feature coming soon!', 'info')" class="btn-secondary btn-sm">
                        Edit
                      </button>
                      <button onclick="confirmAction('Close this internship listing?', () => showToast('Listing closed.', 'success'))"
                              class="btn-ghost btn-sm text-red-500">
                        Close
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
