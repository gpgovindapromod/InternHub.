<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../components/alert.php';

requireRole(ROLE_COMPANY);

$rootPath    = '..';
$pageTitle   = 'Post Internship';
$pageHeading = 'Post New Internship';
$currentPage = 'post_internship';
$userRole    = ROLE_COMPANY;

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $requirements = trim($_POST['requirements'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $type        = $_POST['type'] ?? '';
    $duration    = trim($_POST['duration'] ?? '');
    $stipend     = (int)($_POST['stipend'] ?? 0);
    $openings    = (int)($_POST['openings'] ?? 1);
    $deadline    = $_POST['deadline'] ?? '';
    $category    = $_POST['category'] ?? '';

    if (!$title)       $errors[] = 'Internship title is required.';
    if (!$description) $errors[] = 'Description is required.';
    if (!$location)    $errors[] = 'Location is required.';
    if (!$type)        $errors[] = 'Work type is required.';
    if (!$duration)    $errors[] = 'Duration is required.';
    if (!$deadline)    $errors[] = 'Application deadline is required.';
    if ($stipend < 0)  $errors[] = 'Stipend cannot be negative.';

    if (empty($errors)) {
        // In real app: insert into ShaktiDB
        $success = true;
    }
}

$categories = ['Engineering', 'Data Science', 'Design', 'Marketing', 'Business', 'Finance', 'Security', 'Operations', 'Other'];

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <div class="max-w-3xl mx-auto">

        <?php if ($success): ?>
          <div class="card p-10 text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Internship Posted!</h2>
            <p class="text-gray-500 mb-6">Your internship listing is now live and visible to students. You'll be notified when applications arrive.</p>
            <div class="flex justify-center gap-3">
              <a href="<?= $rootPath ?>/company/internships.php" class="btn-primary">View My Listings</a>
              <a href="<?= $rootPath ?>/company/post_internship.php" class="btn-secondary">Post Another</a>
            </div>
          </div>

        <?php else: ?>
          <?php if (!empty($errors)): ?>
            <div class="alert-danger mb-5 rounded-xl p-4">
              <ul class="list-disc ml-4 space-y-1 text-sm">
                <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <div class="card p-6">
            <h3 class="font-semibold text-gray-900 mb-1">Internship Details</h3>
            <p class="text-sm text-gray-500 mb-6">Fill in the details below to create a new internship listing.</p>

            <form method="POST" action="" class="space-y-5">

              <!-- Basic Info -->
              <div class="border-b border-gray-100 pb-5">
                <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                  <span class="w-6 h-6 bg-primary text-white rounded-full text-xs flex items-center justify-center">1</span>
                  Basic Information
                </h4>

                <div class="grid sm:grid-cols-2 gap-4">
                  <div class="form-group sm:col-span-2">
                    <label class="form-label">Internship Title <span class="text-red-400">*</span></label>
                    <input type="text" name="title" class="form-input"
                           placeholder="e.g. Frontend Developer Intern"
                           value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required />
                  </div>

                  <div class="form-group">
                    <label class="form-label">Category <span class="text-red-400">*</span></label>
                    <select name="category" class="form-input" required>
                      <option value="">Select Category</option>
                      <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= ($_POST['category'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Work Type <span class="text-red-400">*</span></label>
                    <div class="grid grid-cols-3 gap-2">
                      <?php foreach (['remote' => 'Remote', 'hybrid' => 'Hybrid', 'onsite' => 'On-site'] as $val => $lbl): ?>
                        <label class="cursor-pointer">
                          <input type="radio" name="type" value="<?= $val ?>" class="sr-only peer"
                                 <?= ($_POST['type'] ?? '') === $val ? 'checked' : '' ?>>
                          <div class="border-2 border-gray-200 rounded-xl p-2 text-center text-xs font-semibold text-gray-600
                                      peer-checked:border-primary peer-checked:bg-primary-50 peer-checked:text-primary transition-all">
                            <?= $lbl ?>
                          </div>
                        </label>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Details -->
              <div class="border-b border-gray-100 pb-5">
                <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                  <span class="w-6 h-6 bg-primary text-white rounded-full text-xs flex items-center justify-center">2</span>
                  Role Details
                </h4>

                <div class="form-group">
                  <label class="form-label">Description <span class="text-red-400">*</span></label>
                  <textarea name="description" rows="5" class="form-input resize-none" required
                            placeholder="Describe the internship role, responsibilities, and what the intern will work on..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                  <label class="form-label">Requirements</label>
                  <textarea name="requirements" rows="3" class="form-input resize-none"
                            placeholder="Academic background, skills, experience requirements..."><?= htmlspecialchars($_POST['requirements'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                  <label class="form-label">Required Skills <span class="text-gray-400 font-normal text-xs">(comma separated)</span></label>
                  <input type="text" name="skills" class="form-input"
                         placeholder="React, Python, SQL, Figma..."
                         value="<?= htmlspecialchars($_POST['skills'] ?? '') ?>" />
                </div>

                <div class="form-group">
                  <label class="form-label">Perks & Benefits <span class="text-gray-400 font-normal text-xs">(comma separated)</span></label>
                  <input type="text" name="perks" class="form-input"
                         placeholder="Certificate, Letter of Recommendation, Pre-Placement Offer..."
                         value="<?= htmlspecialchars($_POST['perks'] ?? '') ?>" />
                </div>
              </div>

              <!-- Compensation & Logistics -->
              <div class="border-b border-gray-100 pb-5">
                <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                  <span class="w-6 h-6 bg-primary text-white rounded-full text-xs flex items-center justify-center">3</span>
                  Compensation & Logistics
                </h4>

                <div class="grid sm:grid-cols-2 gap-4">
                  <div class="form-group">
                    <label class="form-label">Location <span class="text-red-400">*</span></label>
                    <input type="text" name="location" class="form-input"
                           placeholder="e.g. Bangalore, India or Remote"
                           value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required />
                  </div>

                  <div class="form-group">
                    <label class="form-label">Duration <span class="text-red-400">*</span></label>
                    <select name="duration" class="form-input" required>
                      <option value="">Select Duration</option>
                      <?php foreach (['1 month', '2 months', '3 months', '4 months', '5 months', '6 months', '1 year'] as $d): ?>
                        <option value="<?= $d ?>" <?= ($_POST['duration'] ?? '') === $d ? 'selected' : '' ?>><?= $d ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Monthly Stipend (₹)</label>
                    <div class="relative">
                      <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-medium text-sm">₹</span>
                      <input type="number" name="stipend" min="0" class="form-input pl-7"
                             placeholder="15000"
                             value="<?= htmlspecialchars($_POST['stipend'] ?? '') ?>" />
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Leave 0 for unpaid internship</p>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Number of Openings</label>
                    <input type="number" name="openings" min="1" max="50" class="form-input"
                           placeholder="e.g. 3"
                           value="<?= htmlspecialchars($_POST['openings'] ?? '1') ?>" />
                  </div>

                  <div class="form-group">
                    <label class="form-label">Application Deadline <span class="text-red-400">*</span></label>
                    <input type="date" name="deadline" class="form-input"
                           min="<?= date('Y-m-d', strtotime('+3 days')) ?>"
                           value="<?= htmlspecialchars($_POST['deadline'] ?? '') ?>" required />
                  </div>

                  <div class="form-group">
                    <label class="form-label">Expected Start Date</label>
                    <input type="date" name="start_date" class="form-input"
                           value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>" />
                  </div>
                </div>
              </div>

              <!-- Preview note -->
              <div class="bg-primary-50 border border-primary-200 rounded-xl p-4 text-sm text-primary-800">
                <strong>Before posting:</strong> Ensure all details are accurate. Students will apply based on the information provided. You can edit the listing after posting.
              </div>

              <div class="flex items-center gap-3">
                <button type="submit" name="action" value="publish" class="btn-primary btn-lg">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                  </svg>
                  Publish Internship
                </button>
                <button type="submit" name="action" value="draft" class="btn-secondary btn-lg">
                  Save as Draft
                </button>
              </div>
            </form>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
