<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../components/card.php';

requireRole(ROLE_STUDENT);

$rootPath    = '..';
$pageTitle   = 'Browse Internships';
$pageHeading = 'Browse Internships';
$currentPage = 'internships';
$userRole    = ROLE_STUDENT;

// Filters from GET
$search   = trim($_GET['q'] ?? '');
$category = $_GET['category'] ?? '';
$type     = $_GET['type'] ?? '';
$sort     = $_GET['sort'] ?? 'newest';

$internships = searchInternships($search, $category, $type);

// Sort
if ($sort === 'stipend_high') usort($internships, fn($a, $b) => $b['stipend'] - $a['stipend']);
if ($sort === 'stipend_low')  usort($internships, fn($a, $b) => $a['stipend'] - $b['stipend']);
if ($sort === 'deadline')     usort($internships, fn($a, $b) => strtotime($a['deadline']) - strtotime($b['deadline']));

$categories = getInternshipCategories();

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Filter bar -->
      <div class="card p-4 mb-6">
        <form method="GET" action="" class="flex flex-wrap gap-3 items-end">
          <!-- Search -->
          <div class="flex-1 min-w-48">
            <label class="form-label text-xs">Search</label>
            <div class="relative">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
                     placeholder="Title, company, location..."
                     class="form-input pl-9 py-2 text-sm" />
            </div>
          </div>

          <!-- Category -->
          <div class="w-40">
            <label class="form-label text-xs">Category</label>
            <select name="category" class="form-input py-2 text-sm">
              <option value="">All Categories</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>><?= $cat ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Type -->
          <div class="w-36">
            <label class="form-label text-xs">Work Type</label>
            <select name="type" class="form-input py-2 text-sm">
              <option value="">All Types</option>
              <option value="remote" <?= $type === 'remote' ? 'selected' : '' ?>>Remote</option>
              <option value="hybrid" <?= $type === 'hybrid' ? 'selected' : '' ?>>Hybrid</option>
              <option value="onsite" <?= $type === 'onsite' ? 'selected' : '' ?>>On-site</option>
            </select>
          </div>

          <!-- Sort -->
          <div class="w-40">
            <label class="form-label text-xs">Sort By</label>
            <select name="sort" class="form-input py-2 text-sm">
              <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
              <option value="stipend_high" <?= $sort === 'stipend_high' ? 'selected' : '' ?>>Stipend: High to Low</option>
              <option value="stipend_low" <?= $sort === 'stipend_low' ? 'selected' : '' ?>>Stipend: Low to High</option>
              <option value="deadline" <?= $sort === 'deadline' ? 'selected' : '' ?>>Closing Soon</option>
            </select>
          </div>

          <div class="flex gap-2">
            <button type="submit" class="btn-primary py-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
              </svg>
              Filter
            </button>
            <?php if ($search || $category || $type): ?>
              <a href="<?= $rootPath ?>/student/internships.php" class="btn-ghost py-2 text-sm">Clear</a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- Results header -->
      <div class="flex items-center justify-between mb-4">
        <p class="text-sm text-gray-600">
          Showing <strong><?= count($internships) ?></strong> internship<?= count($internships) !== 1 ? 's' : '' ?>
          <?= $search ? ' for "' . htmlspecialchars($search) . '"' : '' ?>
        </p>
        <!-- Category quick filters -->
        <div class="hidden sm:flex gap-2 flex-wrap">
          <a href="?" class="px-3 py-1 text-xs rounded-full <?= !$category ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?> font-medium transition-colors">All</a>
          <?php foreach ($categories as $cat): ?>
            <a href="?category=<?= urlencode($cat) ?>"
               class="px-3 py-1 text-xs rounded-full <?= $category === $cat ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?> font-medium transition-colors">
              <?= htmlspecialchars($cat) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Internship grid -->
      <?php if (empty($internships)): ?>
        <div class="card p-12 text-center">
          <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <h3 class="font-semibold text-gray-700 mb-1">No internships found</h3>
          <p class="text-sm text-gray-500">Try adjusting your search or filters.</p>
          <a href="<?= $rootPath ?>/student/internships.php" class="btn-primary btn-sm mt-4">Clear Filters</a>
        </div>
      <?php else: ?>
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
          <?php foreach ($internships as $internship):
            echo renderInternshipCard($internship, ['rootPath' => $rootPath, 'showApply' => true]);
          endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
