<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../data/applications.php';

requireRole(ROLE_ADMIN);

$rootPath    = '..';
$pageTitle   = 'Internships';
$pageHeading = 'All Internships';
$currentPage = 'internships';
$userRole    = ROLE_ADMIN;

$internships = getAllInternships();
$filterStatus = $_GET['status'] ?? '';
$filterCat    = $_GET['category'] ?? '';

if ($filterStatus) $internships = array_filter($internships, fn($i) => $i['status'] === $filterStatus);
if ($filterCat)    $internships = array_filter($internships, fn($i) => $i['category'] === $filterCat);
$internships = array_values($internships);

$categories = getInternshipCategories();

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Quick stats -->
      <div class="grid grid-cols-3 gap-4 mb-6">
        <?php
        $all      = getAllInternships();
        $active   = count(array_filter($all, fn($i) => $i['status'] === 'active'));
        $totalApp = array_sum(array_column($all, 'applications'));
        $items = [
          ['label' => 'Total Listings', 'value' => count($all),  'bg' => 'bg-gray-50',   'color' => 'text-gray-900'],
          ['label' => 'Active',         'value' => $active,       'bg' => 'bg-green-50',  'color' => 'text-green-700'],
          ['label' => 'Total Applications', 'value' => $totalApp, 'bg' => 'bg-primary-50','color' => 'text-primary'],
        ];
        foreach ($items as $item): ?>
          <div class="card p-4 <?= $item['bg'] ?>">
            <p class="text-2xl font-bold <?= $item['color'] ?>"><?= $item['value'] ?></p>
            <p class="text-xs text-gray-500"><?= $item['label'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Filters -->
      <div class="card p-4 mb-5 flex flex-wrap gap-3 items-end">
        <form method="GET" action="" class="flex flex-wrap gap-3 items-end w-full">
          <div>
            <label class="form-label text-xs">Category</label>
            <select name="category" class="form-input py-2 text-sm w-44">
              <option value="">All Categories</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= $c ?>" <?= $filterCat === $c ? 'selected' : '' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label text-xs">Status</label>
            <select name="status" class="form-input py-2 text-sm w-36">
              <option value="">All Status</option>
              <option value="active" <?= $filterStatus === 'active' ? 'selected' : '' ?>>Active</option>
              <option value="closed" <?= $filterStatus === 'closed' ? 'selected' : '' ?>>Closed</option>
              <option value="draft"  <?= $filterStatus === 'draft'  ? 'selected' : '' ?>>Draft</option>
            </select>
          </div>
          <button type="submit" class="btn-primary py-2">Filter</button>
          <div class="ml-auto relative max-w-xs">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" id="int-search" placeholder="Search internships..." class="form-input pl-9 py-2 text-sm"
                   onkeyup="filterTable('int-search','internships-table')" />
          </div>
        </form>
      </div>

      <!-- Table -->
      <div class="card overflow-hidden">
        <div class="overflow-x-auto">
          <table class="data-table" id="internships-table">
            <thead>
              <tr>
                <th>Title</th>
                <th>Company</th>
                <th>Category</th>
                <th>Type</th>
                <th>Stipend</th>
                <th>Applications</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($internships as $i): ?>
                <tr>
                  <td>
                    <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($i['title']) ?></p>
                    <p class="text-xs text-gray-400"><?= htmlspecialchars($i['location']) ?></p>
                  </td>
                  <td class="text-sm text-gray-700"><?= htmlspecialchars($i['company']) ?></td>
                  <td><span class="badge-blue text-xs"><?= htmlspecialchars($i['category']) ?></span></td>
                  <td class="capitalize text-sm text-gray-600"><?= htmlspecialchars($i['type']) ?></td>
                  <td class="text-sm font-medium text-gray-800">₹<?= number_format($i['stipend']) ?></td>
                  <td class="text-center">
                    <span class="font-medium text-gray-900"><?= $i['applications'] ?></span>
                    <span class="text-xs text-gray-400"> / <?= $i['openings'] ?></span>
                  </td>
                  <td class="text-xs text-<?= strtotime($i['deadline']) < time() ? 'red' : 'gray' ?>-500">
                    <?= date('d M Y', strtotime($i['deadline'])) ?>
                  </td>
                  <td>
                    <span class="<?= $i['status'] === 'active' ? 'badge-green' : 'badge-gray' ?> capitalize">
                      <?= $i['status'] ?>
                    </span>
                  </td>
                  <td>
                    <div class="flex items-center gap-1">
                      <button onclick="showToast('Edit feature coming soon!', 'info')" class="btn-ghost btn-sm text-xs">Edit</button>
                      <button onclick="confirmAction('Remove this internship listing?', () => showToast('Listing removed.', 'success'))"
                              class="btn-sm text-red-500 hover:bg-red-50 transition-colors px-2 py-1 rounded-lg text-xs font-medium">Remove</button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
