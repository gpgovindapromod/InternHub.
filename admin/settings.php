<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../components/alert.php';

requireRole(ROLE_ADMIN);

$rootPath    = '..';
$pageTitle   = 'Settings';
$pageHeading = 'Platform Settings';
$currentPage = 'settings';
$userRole    = ROLE_ADMIN;

$success = false;
$section = $_GET['section'] ?? 'general';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { $success = true; }

$navSections = [
    'general'       => ['label' => 'General',         'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
    'email'         => ['label' => 'Email / SMTP',    'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
    'applications'  => ['label' => 'Applications',    'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
    'security'      => ['label' => 'Security',        'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
    'database'      => ['label' => 'Database',        'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4'],
    'notifications' => ['label' => 'Notifications',   'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
];

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <?php if ($success): echo alertSuccess('Settings saved successfully!', 'Saved'); endif; ?>

      <div class="max-w-5xl mx-auto flex gap-5">
        <!-- Settings sidebar nav -->
        <aside class="w-52 flex-shrink-0">
          <div class="card p-2 sticky top-24">
            <?php foreach ($navSections as $key => $nav): ?>
              <a href="?section=<?= $key ?>"
                 class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition-all mb-0.5
                        <?= $section === $key ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $nav['icon'] ?>"/>
                </svg>
                <?= $nav['label'] ?>
              </a>
            <?php endforeach; ?>
          </div>
        </aside>

        <!-- Settings content -->
        <div class="flex-1 min-w-0">

          <?php if ($section === 'general'): ?>
            <div class="card p-6">
              <h3 class="font-semibold text-gray-900 mb-5">General Settings</h3>
              <form method="POST" class="space-y-5">
                <div class="form-group">
                  <label class="form-label">Platform Name</label>
                  <input type="text" name="platform_name" class="form-input" value="InternHub" />
                </div>
                <div class="form-group">
                  <label class="form-label">Platform URL</label>
                  <input type="url" name="platform_url" class="form-input" value="https://internhub.edu" />
                </div>
                <div class="form-group">
                  <label class="form-label">Support Email</label>
                  <input type="email" name="support_email" class="form-input" value="support@internhub.edu" />
                </div>
                <div class="form-group">
                  <label class="form-label">Tagline</label>
                  <input type="text" name="tagline" class="form-input" value="Smart Internship Lifecycle Management System" />
                </div>
                <div class="form-group">
                  <label class="form-label">Timezone</label>
                  <select name="timezone" class="form-input">
                    <option selected>Asia/Kolkata (IST)</option>
                    <option>UTC</option>
                    <option>America/New_York</option>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label">Platform Logo</label>
                  <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-primary cursor-pointer transition-colors" onclick="document.getElementById('logo-upload').click()">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center mx-auto mb-2">
                      <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-sm text-gray-500">Current logo shown above · Click to change</p>
                    <input type="file" id="logo-upload" accept="image/*" class="hidden" />
                  </div>
                </div>

                <button type="submit" class="btn-primary">Save General Settings</button>
              </form>
            </div>

          <?php elseif ($section === 'email'): ?>
            <div class="card p-6">
              <h3 class="font-semibold text-gray-900 mb-5">Email / SMTP Configuration</h3>
              <form method="POST" class="space-y-5">
                <div class="grid sm:grid-cols-2 gap-4">
                  <div class="form-group">
                    <label class="form-label">SMTP Host</label>
                    <input type="text" name="smtp_host" class="form-input" placeholder="smtp.gmail.com" value="smtp.gmail.com" />
                  </div>
                  <div class="form-group">
                    <label class="form-label">SMTP Port</label>
                    <input type="number" name="smtp_port" class="form-input" value="587" />
                  </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div class="form-group">
                    <label class="form-label">SMTP Username</label>
                    <input type="email" name="smtp_user" class="form-input" placeholder="noreply@internhub.edu" />
                  </div>
                  <div class="form-group">
                    <label class="form-label">SMTP Password</label>
                    <input type="password" name="smtp_pass" class="form-input" placeholder="••••••••••" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label">From Name</label>
                  <input type="text" name="from_name" class="form-input" value="InternHub Platform" />
                </div>
                <div class="form-group">
                  <label class="form-label">Encryption</label>
                  <select name="smtp_enc" class="form-input">
                    <option value="tls" selected>TLS</option>
                    <option value="ssl">SSL</option>
                    <option value="none">None</option>
                  </select>
                </div>
                <div class="flex gap-3">
                  <button type="submit" class="btn-primary">Save SMTP Settings</button>
                  <button type="button" onclick="showToast('Test email sent to admin@internhub.edu', 'success')" class="btn-secondary">Send Test Email</button>
                </div>
              </form>
            </div>

          <?php elseif ($section === 'applications'): ?>
            <div class="card p-6">
              <h3 class="font-semibold text-gray-900 mb-5">Application Settings</h3>
              <form method="POST" class="space-y-5">
                <div class="form-group">
                  <label class="form-label">Require Faculty Approval Before Forwarding</label>
                  <div class="flex items-center gap-3 mt-2">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input type="checkbox" name="require_faculty" checked class="sr-only peer">
                      <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-primary rounded-full peer peer-checked:bg-primary peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                    </label>
                    <span class="text-sm text-gray-600">Faculty must approve before company sees application</span>
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label">Maximum Applications Per Student</label>
                  <input type="number" name="max_applications" class="form-input" value="5" min="1" max="20" />
                  <p class="text-xs text-gray-400 mt-1">Set 0 for unlimited applications</p>
                </div>
                <div class="form-group">
                  <label class="form-label">Cover Letter Minimum Length (characters)</label>
                  <input type="number" name="cover_min_len" class="form-input" value="50" min="0" />
                </div>
                <div class="form-group">
                  <label class="form-label">Allow Students to Withdraw Applications</label>
                  <div class="flex items-center gap-3 mt-2">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input type="checkbox" name="allow_withdraw" checked class="sr-only peer">
                      <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-primary peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                    </label>
                    <span class="text-sm text-gray-600">Allow withdrawal while application is Pending</span>
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label">Accepted File Types for Resume</label>
                  <div class="flex gap-3 mt-2">
                    <?php foreach (['PDF', 'DOC', 'DOCX'] as $ft): ?>
                      <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="file_types[]" value="<?= $ft ?>" checked class="rounded border-gray-300 text-primary focus:ring-primary" />
                        <?= $ft ?>
                      </label>
                    <?php endforeach; ?>
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label">Max Resume File Size (MB)</label>
                  <input type="number" name="max_file_size" class="form-input" value="5" min="1" max="20" />
                </div>
                <button type="submit" class="btn-primary">Save Application Settings</button>
              </form>
            </div>

          <?php elseif ($section === 'security'): ?>
            <div class="card p-6">
              <h3 class="font-semibold text-gray-900 mb-5">Security Settings</h3>
              <form method="POST" class="space-y-5">
                <div class="form-group">
                  <label class="form-label">Session Lifetime (hours)</label>
                  <input type="number" name="session_lifetime" class="form-input" value="24" min="1" max="168" />
                </div>
                <div class="form-group">
                  <label class="form-label">Enable Two-Factor Authentication</label>
                  <div class="flex items-center gap-3 mt-2">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input type="checkbox" name="enable_2fa" class="sr-only peer">
                      <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-primary peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                    </label>
                    <span class="text-sm text-gray-600">Require 2FA for admin accounts</span>
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label">Maximum Login Attempts Before Lockout</label>
                  <input type="number" name="max_attempts" class="form-input" value="5" min="3" max="10" />
                </div>
                <div class="form-group">
                  <label class="form-label">Password Minimum Length</label>
                  <input type="number" name="min_password" class="form-input" value="8" min="6" max="20" />
                </div>
                <div class="form-group">
                  <label class="form-label">Require Email Verification on Registration</label>
                  <div class="flex items-center gap-3 mt-2">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input type="checkbox" name="email_verify" checked class="sr-only peer">
                      <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-primary peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                    </label>
                    <span class="text-sm text-gray-600">Send verification email on signup</span>
                  </div>
                </div>
                <button type="submit" class="btn-primary">Save Security Settings</button>
              </form>
            </div>

          <?php elseif ($section === 'database'): ?>
            <div class="card p-6">
              <h3 class="font-semibold text-gray-900 mb-2">Database Configuration</h3>
              <p class="text-sm text-gray-500 mb-6">ShaktiDB integration settings. Currently using PHP arrays (demo mode).</p>

              <div class="alert-info mb-5 rounded-xl p-4">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                  <p class="font-semibold">Demo Mode Active</p>
                  <p class="text-sm">The platform is currently running on PHP array data. Configure ShaktiDB below to switch to persistent storage.</p>
                </div>
              </div>

              <form method="POST" class="space-y-5">
                <div class="grid sm:grid-cols-2 gap-4">
                  <div class="form-group">
                    <label class="form-label">ShaktiDB Host</label>
                    <input type="text" name="db_host" class="form-input" value="localhost" />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Port</label>
                    <input type="number" name="db_port" class="form-input" value="5432" />
                  </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div class="form-group">
                    <label class="form-label">Database Name</label>
                    <input type="text" name="db_name" class="form-input" value="internhub_db" />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="db_user" class="form-input" value="root" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label">Password</label>
                  <input type="password" name="db_pass" class="form-input" placeholder="Database password" />
                </div>
                <div class="flex gap-3">
                  <button type="submit" class="btn-primary">Save DB Settings</button>
                  <button type="button" onclick="showToast('Connection test: ShaktiDB not yet configured.', 'warning')" class="btn-secondary">Test Connection</button>
                </div>
              </form>
            </div>

          <?php elseif ($section === 'notifications'): ?>
            <div class="card p-6">
              <h3 class="font-semibold text-gray-900 mb-5">Notification Preferences</h3>
              <form method="POST" class="space-y-5">
                <?php
                $notifSettings = [
                    ['key' => 'notif_new_application',   'label' => 'New Application Received',     'desc' => 'Alert companies when a student applies',   'checked' => true],
                    ['key' => 'notif_app_approved',      'label' => 'Application Approved',         'desc' => 'Alert students when approved by company',   'checked' => true],
                    ['key' => 'notif_app_rejected',      'label' => 'Application Rejected',         'desc' => 'Alert students when application is rejected','checked' => true],
                    ['key' => 'notif_faculty_review',    'label' => 'Faculty Review Required',      'desc' => 'Alert faculty when new apps need review',   'checked' => true],
                    ['key' => 'notif_deadline',          'label' => 'Deadline Reminders',           'desc' => 'Remind students 3 days before deadline',    'checked' => true],
                    ['key' => 'notif_new_internship',    'label' => 'New Internship Posted',        'desc' => 'Alert matching students of new listings',   'checked' => false],
                    ['key' => 'notif_weekly_digest',     'label' => 'Weekly Platform Digest',       'desc' => 'Send weekly summary to admins',             'checked' => true],
                ];
                foreach ($notifSettings as $n): ?>
                  <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                    <div>
                      <p class="text-sm font-medium text-gray-900"><?= $n['label'] ?></p>
                      <p class="text-xs text-gray-500 mt-0.5"><?= $n['desc'] ?></p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer ml-4">
                      <input type="checkbox" name="<?= $n['key'] ?>" <?= $n['checked'] ? 'checked' : '' ?> class="sr-only peer">
                      <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-primary peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                    </label>
                  </div>
                <?php endforeach; ?>
                <button type="submit" class="btn-primary">Save Notification Settings</button>
              </form>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
