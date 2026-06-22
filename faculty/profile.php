<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../components/alert.php';

requireRole(ROLE_FACULTY);

$rootPath    = '..';
$pageTitle   = 'My Profile';
$pageHeading = 'Faculty Profile';
$currentPage = 'profile';
$userRole    = ROLE_FACULTY;

$user    = getCurrentUser();
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') { $success = true; }

// Demo faculty data
$faculty = [
    'name'       => $user['name'] ?? 'Prof. Anil Mehta',
    'email'      => $user['email'] ?? 'prof.mehta@college.edu',
    'phone'      => '+91 98765 00001',
    'department' => 'Computer Science & Engineering',
    'designation'=> 'Assistant Professor',
    'college'    => 'IIT Madras',
    'experience' => '8 years',
    'bio'        => 'Faculty coordinator for internships with 8 years of teaching experience. Passionate about bridging academia and industry.',
    'expertise'  => ['Web Development', 'Machine Learning', 'Database Systems', 'Software Engineering'],
];

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <?php if ($success): echo alertSuccess('Profile updated successfully!'); endif; ?>

      <div class="max-w-2xl mx-auto">
        <!-- Profile header -->
        <div class="card p-6 mb-5">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center font-bold text-green-700 text-xl">
              <?= strtoupper(substr($faculty['name'], 0, 2)) ?>
            </div>
            <div>
              <h2 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($faculty['name']) ?></h2>
              <p class="text-sm text-gray-500"><?= htmlspecialchars($faculty['designation']) ?> · <?= htmlspecialchars($faculty['department']) ?></p>
              <p class="text-sm text-gray-400"><?= htmlspecialchars($faculty['college']) ?></p>
            </div>
            <span class="ml-auto badge-green">Faculty</span>
          </div>
          <div class="mt-4 flex flex-wrap gap-2">
            <?php foreach ($faculty['expertise'] as $e): ?>
              <span class="badge-green"><?= htmlspecialchars($e) ?></span>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Edit form -->
        <div class="card p-6">
          <h3 class="font-semibold text-gray-900 mb-5">Edit Profile</h3>
          <form method="POST" class="space-y-4">
            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($faculty['name']) ?>" />
              </div>
              <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="tel" name="phone" class="form-input" value="<?= htmlspecialchars($faculty['phone']) ?>" />
              </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-input" value="<?= htmlspecialchars($faculty['designation']) ?>" />
              </div>
              <div class="form-group">
                <label class="form-label">Department</label>
                <input type="text" name="department" class="form-input" value="<?= htmlspecialchars($faculty['department']) ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">College / Institution</label>
              <input type="text" name="college" class="form-input" value="<?= htmlspecialchars($faculty['college']) ?>" />
            </div>
            <div class="form-group">
              <label class="form-label">Bio</label>
              <textarea name="bio" rows="3" class="form-input resize-none"><?= htmlspecialchars($faculty['bio']) ?></textarea>
            </div>
            <div class="form-group">
              <label class="form-label">Areas of Expertise <span class="text-gray-400 font-normal text-xs">(comma separated)</span></label>
              <input type="text" name="expertise" class="form-input" value="<?= htmlspecialchars(implode(', ', $faculty['expertise'])) ?>" />
            </div>
            <button type="submit" class="btn-primary">Save Profile</button>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
