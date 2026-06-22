<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/companies.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../components/modal.php';

requireRole(ROLE_ADMIN);

$rootPath    = '..';
$pageTitle   = 'Companies';
$pageHeading = 'Company Management';
$currentPage = 'companies';
$userRole    = ROLE_ADMIN;

$companies = getAllCompanies();

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Summary bar -->
      <div class="grid grid-cols-3 gap-4 mb-6">
        <?php
        $verified   = count(array_filter($companies, fn($c) => $c['verified']));
        $unverified = count($companies) - $verified;
        $items = [
          ['label' => 'Total Companies',     'value' => count($companies), 'bg' => 'bg-gray-50',   'color' => 'text-gray-900'],
          ['label' => 'Verified',            'value' => $verified,         'bg' => 'bg-green-50',  'color' => 'text-green-700'],
          ['label' => 'Pending Verification','value' => $unverified,       'bg' => 'bg-amber-50',  'color' => 'text-amber-700'],
        ];
        foreach ($items as $item): ?>
          <div class="card p-4 <?= $item['bg'] ?>">
            <p class="text-2xl font-bold <?= $item['color'] ?>"><?= $item['value'] ?></p>
            <p class="text-xs text-gray-500"><?= $item['label'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Toolbar -->
      <div class="flex items-center justify-between gap-3 mb-5 flex-wrap">
        <div class="relative max-w-xs">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input type="text" id="co-search" placeholder="Search companies..." class="form-input pl-9 py-2 text-sm"
                 onkeyup="filterTable('co-search','companies-table')" />
        </div>
        <button onclick="showToast('Company invite sent!', 'success')" class="btn-primary btn-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Invite Company
        </button>
      </div>

      <!-- Companies grid -->
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($companies as $company):
          $internshipCount = count(getInternshipsByCompany($company['id']));
        ?>
          <div class="card p-5 hover:shadow-card-hover transition-all">
            <div class="flex items-start justify-between gap-2 mb-3">
              <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-purple-100 text-purple-700 font-bold flex items-center justify-center text-sm flex-shrink-0">
                  <?= strtoupper(substr($company['name'], 0, 2)) ?>
                </div>
                <div>
                  <h3 class="font-semibold text-gray-900 text-sm"><?= htmlspecialchars($company['name']) ?></h3>
                  <p class="text-xs text-gray-500"><?= htmlspecialchars($company['industry']) ?></p>
                </div>
              </div>
              <?php if ($company['verified']): ?>
                <span class="badge-green flex-shrink-0">Verified</span>
              <?php else: ?>
                <span class="badge-yellow flex-shrink-0">Pending</span>
              <?php endif; ?>
            </div>

            <div class="flex flex-wrap gap-2 text-xs text-gray-500 mb-3">
              <span class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                <?= htmlspecialchars($company['location']) ?>
              </span>
              <span>· <?= htmlspecialchars($company['size']) ?> employees</span>
              <span>· <?= $internshipCount ?> internship<?= $internshipCount !== 1 ? 's' : '' ?></span>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
              <span class="text-xs text-gray-400"><?= date('M Y', strtotime($company['joined_date'])) ?></span>
              <div class="flex items-center gap-1">
                <?php if (!$company['verified']): ?>
                  <button onclick="showToast('Company verified!', 'success')" class="btn-success btn-sm text-xs">Verify</button>
                <?php endif; ?>
                <button data-modal-open="modal-company-<?= $company['id'] ?>" class="btn-ghost btn-sm text-xs">Details</button>
                <button onclick="confirmAction('Suspend this company?', () => showToast('Company suspended.', 'warning'))"
                        class="btn-sm text-red-500 hover:bg-red-50 transition-colors px-2 py-1 rounded-lg text-xs font-medium">
                  Suspend
                </button>
              </div>
            </div>
          </div>

          <!-- Company detail modal -->
          <?php
          $modalBody = '
            <div class="space-y-4">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-purple-100 text-purple-700 font-bold text-xl flex items-center justify-center">'
                  . strtoupper(substr($company['name'], 0, 2)) . '
                </div>
                <div>
                  <h3 class="font-bold">' . htmlspecialchars($company['name']) . '</h3>
                  <p class="text-sm text-gray-500">' . htmlspecialchars($company['industry']) . ' · ' . htmlspecialchars($company['size']) . ' employees</p>
                  <p class="text-sm text-gray-500">Founded ' . $company['founded'] . ' · ' . htmlspecialchars($company['location']) . '</p>
                </div>
              </div>
              <div>
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">About</p>
                <p class="text-sm text-gray-700">' . htmlspecialchars($company['description']) . '</p>
              </div>
              <div class="grid grid-cols-2 gap-3">
                <div class="p-3 bg-gray-50 rounded-xl">
                  <p class="text-xs text-gray-500">Contact Person</p>
                  <p class="text-sm font-medium">' . htmlspecialchars($company['contact_person']) . '</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                  <p class="text-xs text-gray-500">Internships Posted</p>
                  <p class="text-sm font-medium">' . $internshipCount . '</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                  <p class="text-xs text-gray-500">Total Hired</p>
                  <p class="text-sm font-medium">' . $company['total_hired'] . '</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                  <p class="text-xs text-gray-500">Status</p>
                  <p class="text-sm font-medium">' . ($company['verified'] ? '✅ Verified' : '⏳ Pending') . '</p>
                </div>
              </div>
            </div>';
          echo renderModal(['id' => 'modal-company-' . $company['id'], 'title' => $company['name'], 'body' => $modalBody, 'size' => 'md']);
          ?>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
