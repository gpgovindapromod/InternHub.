<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../components/alert.php';

requireRole(ROLE_STUDENT);

$rootPath    = '..';
$pageTitle   = 'Apply';
$pageHeading = 'Apply for Internship';
$currentPage = 'apply';
$userRole    = ROLE_STUDENT;

$internshipId = (int)($_GET['id'] ?? 0);
$internship   = $internshipId ? getInternshipById($internshipId) : null;
$success      = false;
$errors       = [];

if (!$internship && $internshipId) {
    header('Location: ' . $rootPath . '/student/internships.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $coverletter = trim($_POST['cover_letter'] ?? '');
    if (strlen($coverletter) < 50) $errors[] = 'Cover letter must be at least 50 characters.';
    if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
        // Resume upload is optional for demo
    }
    if (empty($errors)) {
        // In real app: save to ShaktiDB
        $success = true;
    }
}

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <?php if ($success): ?>
        <div class="max-w-2xl mx-auto">
          <?= alertSuccess('Application submitted successfully! The company and your faculty coordinator will review it shortly.', 'Application Sent!') ?>
          <div class="card p-8 text-center mt-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Application Submitted!</h2>
            <p class="text-gray-500 mb-6">We've notified the company. You can track your status in My Applications.</p>
            <div class="flex justify-center gap-3">
              <a href="<?= $rootPath ?>/student/status.php" class="btn-primary">Track Status</a>
              <a href="<?= $rootPath ?>/student/internships.php" class="btn-secondary">Browse More</a>
            </div>
          </div>
        </div>
      <?php else: ?>
        <!-- If no internship selected, show browse prompt -->
        <?php if (!$internship): ?>
          <div class="max-w-2xl mx-auto card p-8 text-center">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Select an Internship to Apply</h2>
            <p class="text-sm text-gray-500 mb-4">Browse available internships and click "Apply" to fill out your application.</p>
            <a href="<?= $rootPath ?>/student/internships.php" class="btn-primary">Browse Internships</a>
          </div>
        <?php else: ?>
          <div class="max-w-3xl mx-auto">
            <!-- Back -->
            <a href="<?= $rootPath ?>/student/internships.php" class="flex items-center gap-1.5 text-sm text-gray-500 hover:text-primary mb-4 transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
              </svg>
              Back to Listings
            </a>

            <!-- Internship summary -->
            <div class="card p-5 mb-5">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary-100 text-primary font-bold text-sm flex items-center justify-center flex-shrink-0">
                  <?= strtoupper(substr($internship['company'], 0, 2)) ?>
                </div>
                <div class="flex-1">
                  <h2 class="font-bold text-lg text-gray-900"><?= htmlspecialchars($internship['title']) ?></h2>
                  <p class="text-gray-500 text-sm"><?= htmlspecialchars($internship['company']) ?> · <?= htmlspecialchars($internship['location']) ?></p>
                  <div class="flex flex-wrap gap-3 mt-2 text-xs text-gray-600">
                    <span class="flex items-center gap-1">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                      <?= $internship['duration'] ?>
                    </span>
                    <span class="flex items-center gap-1 font-semibold text-gray-800">
                      ₹<?= number_format($internship['stipend']) ?>/mo
                    </span>
                    <span class="badge <?= $internship['type'] === 'remote' ? 'badge-green' : 'badge-blue' ?> capitalize">
                      <?= $internship['type'] ?>
                    </span>
                  </div>
                </div>
                <div class="text-right text-xs text-red-500 flex-shrink-0">
                  Closes <?= date('d M Y', strtotime($internship['deadline'])) ?>
                </div>
              </div>

              <p class="text-sm text-gray-600 mt-4 leading-relaxed"><?= htmlspecialchars($internship['description']) ?></p>

              <div class="mt-4">
                <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Skills Required</p>
                <div class="flex flex-wrap gap-1.5">
                  <?php foreach ($internship['skills'] as $skill): ?>
                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-md text-xs font-medium"><?= htmlspecialchars($skill) ?></span>
                  <?php endforeach; ?>
                </div>
              </div>

              <?php if (!empty($internship['perks'])): ?>
              <div class="mt-4">
                <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Perks</p>
                <div class="flex flex-wrap gap-2">
                  <?php foreach ($internship['perks'] as $perk): ?>
                    <span class="flex items-center gap-1 text-xs text-green-700 bg-green-50 px-2 py-1 rounded-full">
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                      <?= htmlspecialchars($perk) ?>
                    </span>
                  <?php endforeach; ?>
                </div>
              </div>
              <?php endif; ?>
            </div>

            <!-- Errors -->
            <?php foreach ($errors as $e): echo alertError($e); endforeach; ?>

            <!-- Application form -->
            <div class="card p-6">
              <h3 class="font-semibold text-gray-900 mb-5">Your Application</h3>

              <form method="POST" action="" enctype="multipart/form-data" class="space-y-5">
                <input type="hidden" name="internship_id" value="<?= $internship['id'] ?>" />

                <div class="form-group">
                  <label class="form-label" for="cover_letter">Cover Letter <span class="text-red-400">*</span></label>
                  <p class="text-xs text-gray-400 mb-2">Tell the company why you're the right fit. Mention your relevant skills and experience.</p>
                  <textarea id="cover_letter" name="cover_letter" rows="7" required
                            class="form-input resize-none"
                            placeholder="Dear Hiring Team, I am writing to express my interest in the <?= htmlspecialchars($internship['title']) ?> position at <?= htmlspecialchars($internship['company']) ?>...&#10;&#10;[Describe your relevant skills, projects, and why you're excited about this opportunity]"><?= htmlspecialchars($_POST['cover_letter'] ?? '') ?></textarea>
                  <p id="char-count" class="text-xs text-gray-400 mt-1">0 / 50 minimum characters</p>
                </div>

                <div class="form-group">
                  <label class="form-label" for="resume">Resume / CV</label>
                  <p class="text-xs text-gray-400 mb-2">Upload PDF (max 5MB) or we'll use your profile resume.</p>
                  <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-primary transition-colors cursor-pointer" onclick="document.getElementById('resume').click()">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-sm text-gray-500">Click to upload or drag & drop</p>
                    <p class="text-xs text-gray-400 mt-1">PDF, DOC up to 5MB</p>
                    <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" class="hidden" onchange="updateFileName(this)" />
                  </div>
                  <p id="file-name" class="text-xs text-primary mt-2 hidden"></p>
                </div>

                <div class="form-group">
                  <label class="form-label">Any questions for the company? <span class="text-gray-400 font-normal">(optional)</span></label>
                  <textarea name="questions" rows="3" class="form-input resize-none" placeholder="Any specific questions about the role or team?"></textarea>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800">
                  <strong>Note:</strong> Your application will first be reviewed by your faculty coordinator before being sent to the company. Make sure your profile is complete.
                </div>

                <div class="flex items-center gap-3 pt-2">
                  <button type="submit" class="btn-primary btn-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Submit Application
                  </button>
                  <a href="<?= $rootPath ?>/student/internships.php" class="btn-ghost">Cancel</a>
                </div>
              </form>
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </main>
</div>

<script>
const textarea = document.getElementById('cover_letter');
const counter  = document.getElementById('char-count');
if (textarea && counter) {
  textarea.addEventListener('input', () => {
    const len = textarea.value.length;
    counter.textContent = `${len} / 50 minimum characters`;
    counter.className   = `text-xs mt-1 ${len >= 50 ? 'text-green-600' : 'text-gray-400'}`;
  });
}
function updateFileName(input) {
  const el = document.getElementById('file-name');
  if (input.files.length > 0) {
    el.textContent = '✓ ' + input.files[0].name;
    el.classList.remove('hidden');
  }
}
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>
