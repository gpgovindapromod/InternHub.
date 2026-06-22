<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../components/alert.php';

requireRole(ROLE_STUDENT);

$rootPath    = '..';
$pageTitle   = 'My Profile';
$pageHeading = 'My Profile';
$currentPage = 'profile';
$userRole    = ROLE_STUDENT;

$user    = getCurrentUser();
$student = getStudentById($user['id']) ?? [
    'name' => $user['name'], 'email' => $user['email'], 'phone' => '', 'college' => '', 'department' => '',
    'year' => '', 'cgpa' => '', 'skills' => [], 'bio' => '', 'linkedin' => '', 'github' => '', 'portfolio' => '',
];

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In real app: update ShaktiDB
    $success = true;
}

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <?php if ($success): echo alertSuccess('Profile updated successfully!', '', ); endif; ?>

      <div class="max-w-3xl mx-auto">
        <!-- Profile header card -->
        <div class="card p-6 mb-5">
          <div class="flex items-start gap-5 flex-wrap">
            <!-- Avatar -->
            <div class="relative">
              <div class="w-20 h-20 rounded-2xl bg-primary-100 flex items-center justify-center">
                <span class="text-2xl font-bold text-primary"><?= strtoupper(substr($student['name'], 0, 2)) ?></span>
              </div>
              <button class="absolute -bottom-2 -right-2 w-7 h-7 bg-primary rounded-full flex items-center justify-center shadow-md hover:bg-primary-700 transition-colors">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
              </button>
            </div>

            <div class="flex-1">
              <h2 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($student['name']) ?></h2>
              <p class="text-gray-500 text-sm"><?= htmlspecialchars($student['email']) ?></p>
              <div class="flex flex-wrap gap-3 mt-2 text-xs text-gray-500">
                <?php if ($student['college']): ?>
                  <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                    <?= htmlspecialchars($student['college']) ?>
                  </span>
                <?php endif; ?>
                <?php if ($student['cgpa']): ?>
                  <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    CGPA: <?= $student['cgpa'] ?>
                  </span>
                <?php endif; ?>
              </div>
            </div>

            <!-- Profile completion -->
            <div class="text-right">
              <p class="text-xs text-gray-500 mb-1">Profile Completion</p>
              <?php
              $fields = [$student['phone'], $student['college'], $student['department'], $student['bio'], $student['linkedin']];
              $filled = count(array_filter($fields));
              $pct    = round($filled / count($fields) * 100);
              ?>
              <div class="flex items-center gap-2">
                <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                  <div class="h-full bg-primary rounded-full" style="width: <?= $pct ?>%"></div>
                </div>
                <span class="text-sm font-semibold <?= $pct >= 80 ? 'text-green-600' : 'text-amber-600' ?>"><?= $pct ?>%</span>
              </div>
            </div>
          </div>

          <!-- Skills preview -->
          <?php if (!empty($student['skills'])): ?>
            <div class="mt-4 pt-4 border-t border-gray-100">
              <p class="text-xs font-semibold text-gray-500 mb-2">SKILLS</p>
              <div class="flex flex-wrap gap-1.5">
                <?php foreach ($student['skills'] as $skill): ?>
                  <span class="badge-blue"><?= htmlspecialchars($skill) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <!-- Edit form -->
        <div class="card p-6">
          <h3 class="font-semibold text-gray-900 mb-5">Edit Profile</h3>
          <form method="POST" action="" class="space-y-5">

            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($student['name']) ?>" />
              </div>
              <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-input" value="<?= htmlspecialchars($student['phone']) ?>" placeholder="+91 XXXXX XXXXX" />
              </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">College / University</label>
                <input type="text" name="college" class="form-input" value="<?= htmlspecialchars($student['college']) ?>" />
              </div>
              <div class="form-group">
                <label class="form-label">Department</label>
                <input type="text" name="department" class="form-input" value="<?= htmlspecialchars($student['department']) ?>" />
              </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">Year of Study</label>
                <select name="year" class="form-input">
                  <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year', '1st Year MBA', '2nd Year MBA'] as $yr): ?>
                    <option value="<?= $yr ?>" <?= $student['year'] === $yr ? 'selected' : '' ?>><?= $yr ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">CGPA</label>
                <input type="number" step="0.1" min="0" max="10" name="cgpa" class="form-input" value="<?= htmlspecialchars($student['cgpa']) ?>" placeholder="e.g. 8.5" />
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Bio / About Me</label>
              <textarea name="bio" rows="4" class="form-input resize-none" placeholder="Tell companies about yourself, your interests, and career goals..."><?= htmlspecialchars($student['bio']) ?></textarea>
            </div>

            <div class="form-group">
              <label class="form-label">Skills <span class="text-gray-400 font-normal text-xs">(comma separated)</span></label>
              <input type="text" name="skills" class="form-input"
                     value="<?= htmlspecialchars(implode(', ', $student['skills'])) ?>"
                     placeholder="React, Python, Figma, SQL..." />
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
              <div class="form-group">
                <label class="form-label">LinkedIn URL</label>
                <input type="url" name="linkedin" class="form-input" value="<?= htmlspecialchars($student['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/..." />
              </div>
              <div class="form-group">
                <label class="form-label">GitHub URL</label>
                <input type="url" name="github" class="form-input" value="<?= htmlspecialchars($student['github'] ?? '') ?>" placeholder="https://github.com/..." />
              </div>
              <div class="form-group">
                <label class="form-label">Portfolio URL</label>
                <input type="url" name="portfolio" class="form-input" value="<?= htmlspecialchars($student['portfolio'] ?? '') ?>" placeholder="https://yoursite.com" />
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Resume / CV</label>
              <div class="border border-dashed border-gray-300 rounded-xl p-5 text-center hover:border-primary cursor-pointer transition-colors" onclick="document.getElementById('resume-upload').click()">
                <svg class="w-7 h-7 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                <p class="text-sm text-gray-500">Upload updated resume (PDF)</p>
                <input type="file" id="resume-upload" name="resume" accept=".pdf" class="hidden" />
              </div>
            </div>

            <button type="submit" class="btn-primary">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
              Save Changes
            </button>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
