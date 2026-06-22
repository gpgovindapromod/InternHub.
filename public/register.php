<?php
require_once __DIR__ . '/../config/auth.php';

if (isLoggedIn()) { header('Location: /public/dashboard.php'); exit; }

$rootPath  = '..';
$pageTitle = 'Register';
$roleParam = $_GET['role'] ?? 'student';
$success   = false;
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    $role     = $_POST['role'] ?? 'student';

    if (!$name)             $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email address required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // In real app: save to ShaktiDB, hash password, send verification email
        $success = true;
    }
}

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
?>

<div class="max-w-2xl mx-auto px-4 py-16">
  <div class="card p-8">
    <div class="text-center mb-8">
      <h1 class="text-2xl font-bold text-gray-900">Create Your Account</h1>
      <p class="text-gray-500 text-sm mt-1">Already have one? <a href="<?= $rootPath ?>/public/login.php" class="text-primary hover:underline font-medium">Sign in</a></p>
    </div>

    <?php if ($success): ?>
      <div class="alert-success mb-6 rounded-xl p-4">
        <strong>Account created!</strong> You can now <a href="<?= $rootPath ?>/public/login.php" class="underline">sign in</a>.
      </div>
    <?php endif; ?>

    <?php if ($errors): ?>
      <div class="alert-danger mb-6 rounded-xl p-4">
        <ul class="list-disc ml-4 space-y-1">
          <?php foreach ($errors as $e): ?>
            <li class="text-sm"><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Role selector -->
    <div class="mb-6">
      <label class="form-label">I am a</label>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <?php
        $roles = [
          'student' => ['label' => 'Student', 'icon' => 'M12 14l9-5-9-5-9 5 9 5z'],
          'company' => ['label' => 'Company', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5'],
          'faculty' => ['label' => 'Faculty', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
          'admin'   => ['label' => 'Admin', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
        ];
        foreach ($roles as $r => $info): ?>
          <label class="cursor-pointer">
            <input type="radio" name="role" value="<?= $r ?>" class="sr-only peer" <?= ($roleParam === $r || ($_POST['role'] ?? '') === $r) ? 'checked' : '' ?>>
            <div class="border-2 border-gray-200 rounded-xl p-3 text-center text-sm font-medium text-gray-600 peer-checked:border-primary peer-checked:bg-primary-50 peer-checked:text-primary transition-all hover:border-primary-300">
              <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $info['icon'] ?>"/>
              </svg>
              <?= $info['label'] ?>
            </div>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <form method="POST" action="" class="space-y-4">
      <input type="hidden" name="role" value="<?= htmlspecialchars($_POST['role'] ?? $roleParam) ?>" />

      <div class="grid sm:grid-cols-2 gap-4">
        <div class="form-group">
          <label class="form-label" for="name">Full Name</label>
          <input type="text" id="name" name="name" required class="form-input"
                 placeholder="Your full name"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input type="email" id="email" name="email" required class="form-input"
                 placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
        </div>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input type="password" id="password" name="password" required class="form-input" placeholder="Min. 6 characters" />
        </div>
        <div class="form-group">
          <label class="form-label" for="confirm">Confirm Password</label>
          <input type="password" id="confirm" name="confirm" required class="form-input" placeholder="Repeat password" />
        </div>
      </div>

      <!-- Conditional fields -->
      <div id="student-fields" class="space-y-4 <?= ($roleParam !== 'student') ? 'hidden' : '' ?>">
        <div class="grid sm:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">College / University</label>
            <input type="text" name="college" class="form-input" placeholder="Your institution" />
          </div>
          <div class="form-group">
            <label class="form-label">Department</label>
            <input type="text" name="department" class="form-input" placeholder="e.g. Computer Science" />
          </div>
        </div>
      </div>

      <div id="company-fields" class="space-y-4 <?= ($roleParam !== 'company') ? 'hidden' : '' ?>">
        <div class="grid sm:grid-cols-2 gap-4">
          <div class="form-group">
            <label class="form-label">Company Name</label>
            <input type="text" name="company_name" class="form-input" placeholder="Your company" />
          </div>
          <div class="form-group">
            <label class="form-label">Industry</label>
            <select name="industry" class="form-input">
              <option value="">Select Industry</option>
              <option>Information Technology</option>
              <option>Finance</option>
              <option>Design & Creative</option>
              <option>Marketing</option>
              <option>Healthcare</option>
              <option>Education</option>
              <option>Other</option>
            </select>
          </div>
        </div>
      </div>

      <div class="flex items-start gap-2 mt-2">
        <input type="checkbox" id="terms" name="terms" required class="rounded border-gray-300 text-primary focus:ring-primary mt-0.5" />
        <label for="terms" class="text-sm text-gray-600">
          I agree to the <a href="#" class="text-primary hover:underline">Terms of Service</a> and <a href="#" class="text-primary hover:underline">Privacy Policy</a>
        </label>
      </div>

      <button type="submit" class="btn-primary w-full py-2.5 text-base mt-2">
        Create Account
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
      </button>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('input[name="role"]').forEach(radio => {
  radio.addEventListener('change', function() {
    document.querySelectorAll('[id$="-fields"]').forEach(f => f.classList.add('hidden'));
    const target = document.getElementById(this.value + '-fields');
    if (target) target.classList.remove('hidden');
    // Sync hidden input
    document.querySelector('input[type="hidden"][name="role"]').value = this.value;
  });
});
// Sync role selector with radio
document.querySelectorAll('input[name="role"]').forEach(r => {
  r.addEventListener('change', () => {
    document.querySelector('form input[type="hidden"][name="role"]').value = r.value;
  });
});
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>
