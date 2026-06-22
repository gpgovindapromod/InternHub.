<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../data/companies.php';
require_once __DIR__ . '/../config/roles.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$rootPath  = '..';
$pageTitle = 'Sign In';
$error     = '';

// Demo accounts for login
$demoAccounts = [
    'student' => ['email' => 'arjun.sharma@college.edu', 'password' => 'student123', 'name' => 'Arjun Sharma', 'id' => 1, 'role' => 'student'],
    'company' => ['email' => 'hr@technova.com',          'password' => 'company123', 'name' => 'TechNova Solutions', 'id' => 1, 'role' => 'company'],
    'faculty' => ['email' => 'prof.mehta@college.edu',   'password' => 'faculty123', 'name' => 'Prof. Anil Mehta', 'id' => 1, 'role' => 'faculty'],
    'admin'   => ['email' => 'admin@internhub.edu',      'password' => 'admin123',   'name' => 'System Admin', 'id' => 1, 'role' => 'admin'],
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    require_once __DIR__ . '/../config/database.php';
    $pdo = getDbConnection();

    if ($pdo) {
        $stmt = $pdo->prepare("SELECT role_id AS id, name, email, role, avatar FROM users WHERE email = ? AND password = ?");
        $stmt->execute([$email, $password]);
        $user = $stmt->fetch();

        if ($user) {
            loginUser($user);
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Database connection failed. Did you run the init_db script?';
    }
}

include __DIR__ . '/../components/header.php';
?>

<div class="min-h-screen bg-surface flex">
  <!-- Left: Illustration panel -->
  <div class="hidden lg:flex lg:w-1/2 hero-gradient items-center justify-center p-12 relative overflow-hidden">
    <div class="absolute inset-0">
      <div class="absolute top-20 left-20 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
      <div class="absolute bottom-20 right-20 w-60 h-60 bg-white/5 rounded-full blur-3xl"></div>
    </div>
    <div class="relative text-white text-center max-w-md">
      <div class="w-20 h-20 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-8 backdrop-blur-sm">
        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
      </div>
      <h2 class="text-3xl font-bold mb-4">Welcome Back!</h2>
      <p class="text-blue-100 text-lg leading-relaxed">
        Manage your internship journey with InternHub's unified platform.
      </p>

      <!-- Demo credentials card -->
      <div class="mt-10 bg-white/15 backdrop-blur-sm rounded-2xl p-5 text-left border border-white/20">
        <p class="text-xs font-bold uppercase tracking-wider text-blue-200 mb-3">Demo Credentials</p>
        <?php foreach ($demoAccounts as $role => $acc): ?>
          <div class="mb-2 text-sm">
            <span class="font-semibold text-white capitalize"><?= $role ?>:</span>
            <span class="text-blue-200 ml-1"><?= $acc['email'] ?> / <?= $acc['password'] ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Right: Login form -->
  <div class="flex-1 flex items-center justify-center p-6 sm:p-10">
    <div class="w-full max-w-md">
      <!-- Logo -->
      <a href="<?= $rootPath ?>/public/index.php" class="flex items-center gap-2 mb-8 lg:hidden">
        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
        </div>
        <span class="font-bold text-xl text-gray-900">Intern<span class="text-primary">Hub</span></span>
      </a>

      <h1 class="text-2xl font-bold text-gray-900 mb-1">Sign in to your account</h1>
      <p class="text-gray-500 text-sm mb-8">Don't have an account? <a href="<?= $rootPath ?>/public/register.php" class="text-primary hover:underline font-medium">Sign up free</a></p>

      <!-- Error -->
      <?php if ($error): ?>
        <div class="alert-danger mb-5 rounded-xl p-3 text-sm">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <!-- Form -->
      <form method="POST" action="" class="space-y-4">
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input type="email" id="email" name="email" required
                 class="form-input"
                 placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
        </div>

        <div class="form-group">
          <div class="flex items-center justify-between mb-1.5">
            <label class="form-label mb-0" for="password">Password</label>
            <a href="#" class="text-xs text-primary hover:underline">Forgot password?</a>
          </div>
          <div class="relative">
            <input type="password" id="password" name="password" required
                   class="form-input pr-10"
                   placeholder="Enter your password"
                   value="" />
            <button type="button"
                    onclick="togglePassword()"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
              <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <input type="checkbox" id="remember" name="remember" class="rounded border-gray-300 text-primary focus:ring-primary" />
          <label for="remember" class="text-sm text-gray-600">Keep me signed in</label>
        </div>

        <button type="submit" class="btn-primary w-full py-2.5 text-base mt-2">
          Sign In
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </button>
      </form>

      <!-- Mobile demo credentials -->
      <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-xl text-xs lg:hidden">
        <p class="font-semibold text-amber-800 mb-1">Demo Credentials</p>
        <p class="text-amber-700">Use the email and password shown in the form to log in.</p>
      </div>

      <p class="mt-6 text-center text-xs text-gray-400">
        By signing in, you agree to our <a href="#" class="underline">Terms</a> and <a href="#" class="underline">Privacy Policy</a>.
      </p>
    </div>
  </div>
</div>

<script>
function togglePassword() {
  const input = document.getElementById('password');
  input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>
