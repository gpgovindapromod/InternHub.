<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/companies.php';
require_once __DIR__ . '/../components/alert.php';

requireRole(ROLE_COMPANY);

$rootPath    = '..';
$pageTitle   = 'Company Profile';
$pageHeading = 'Company Profile';
$currentPage = 'profile';
$userRole    = ROLE_COMPANY;

$user    = getCurrentUser();
$company = getCompanyById($user['id']) ?? ['name' => $user['name'], 'email' => $user['email'],
    'industry' => '', 'size' => '', 'founded' => '', 'website' => '', 'location' => '',
    'description' => '', 'contact_person' => '', 'contact_phone' => '', 'linkedin' => ''];

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = true;
}

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <?php if ($success): echo alertSuccess('Company profile updated!'); endif; ?>

      <div class="max-w-3xl mx-auto">
        <!-- Company header card -->
        <div class="card p-6 mb-5">
          <div class="flex items-start gap-5 flex-wrap">
            <div class="relative">
              <div class="w-20 h-20 rounded-2xl bg-purple-100 flex items-center justify-center font-bold text-purple-700 text-xl">
                <?= strtoupper(substr($company['name'], 0, 2)) ?>
              </div>
              <?php if ($company['verified'] ?? false): ?>
                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center" title="Verified Company">
                  <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                </div>
              <?php endif; ?>
            </div>
            <div class="flex-1">
              <div class="flex items-center gap-2">
                <h2 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($company['name']) ?></h2>
                <?php if ($company['verified'] ?? false): ?>
                  <span class="badge-green text-xs">Verified</span>
                <?php else: ?>
                  <span class="badge-yellow text-xs">Pending Verification</span>
                <?php endif; ?>
              </div>
              <p class="text-gray-500 text-sm mt-0.5"><?= htmlspecialchars($company['industry'] ?? '') ?></p>
              <div class="flex flex-wrap gap-4 mt-2 text-xs text-gray-500">
                <?php if ($company['location'] ?? ''): ?>
                  <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    <?= htmlspecialchars($company['location']) ?>
                  </span>
                <?php endif; ?>
                <?php if ($company['size'] ?? ''): ?>
                  <span><?= htmlspecialchars($company['size']) ?> employees</span>
                <?php endif; ?>
                <?php if ($company['founded'] ?? ''): ?>
                  <span>Founded <?= htmlspecialchars($company['founded']) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Edit form -->
        <div class="card p-6">
          <h3 class="font-semibold text-gray-900 mb-5">Edit Company Profile</h3>
          <form method="POST" action="" class="space-y-5">

            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">Company Name</label>
                <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($company['name']) ?>" />
              </div>
              <div class="form-group">
                <label class="form-label">Industry</label>
                <select name="industry" class="form-input">
                  <?php foreach (['Information Technology', 'Finance', 'Design & Creative', 'Marketing', 'Healthcare', 'Education', 'Cloud Computing', 'Artificial Intelligence', 'Other'] as $ind): ?>
                    <option value="<?= $ind ?>" <?= ($company['industry'] ?? '') === $ind ? 'selected' : '' ?>><?= $ind ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">Company Size</label>
                <select name="size" class="form-input">
                  <?php foreach (['1-10', '10-50', '50-100', '100-500', '500-1000', '1000+'] as $sz): ?>
                    <option value="<?= $sz ?>" <?= ($company['size'] ?? '') === $sz ? 'selected' : '' ?>><?= $sz ?> employees</option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Founded Year</label>
                <input type="number" name="founded" min="1900" max="<?= date('Y') ?>" class="form-input"
                       value="<?= htmlspecialchars($company['founded'] ?? '') ?>" placeholder="e.g. 2015" />
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Location</label>
              <input type="text" name="location" class="form-input" value="<?= htmlspecialchars($company['location'] ?? '') ?>" placeholder="City, Country" />
            </div>

            <div class="form-group">
              <label class="form-label">Company Description</label>
              <textarea name="description" rows="5" class="form-input resize-none"
                        placeholder="Tell students about your company, culture, and what makes you great to work for..."><?= htmlspecialchars($company['description'] ?? '') ?></textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">Website</label>
                <input type="url" name="website" class="form-input" value="<?= htmlspecialchars($company['website'] ?? '') ?>" placeholder="https://yourcompany.com" />
              </div>
              <div class="form-group">
                <label class="form-label">LinkedIn</label>
                <input type="url" name="linkedin" class="form-input" value="<?= htmlspecialchars($company['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/company/..." />
              </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <div class="form-group">
                <label class="form-label">HR Contact Person</label>
                <input type="text" name="contact_person" class="form-input" value="<?= htmlspecialchars($company['contact_person'] ?? '') ?>" />
              </div>
              <div class="form-group">
                <label class="form-label">Contact Phone</label>
                <input type="tel" name="contact_phone" class="form-input" value="<?= htmlspecialchars($company['contact_phone'] ?? '') ?>" />
              </div>
            </div>

            <button type="submit" class="btn-primary">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
              Save Profile
            </button>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
