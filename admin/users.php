<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/roles.php';
require_once __DIR__ . '/../data/students.php';
require_once __DIR__ . '/../data/companies.php';
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../components/modal.php';
require_once __DIR__ . '/../components/stats_card.php';

requireRole(ROLE_ADMIN);

$rootPath    = '..';
$pageTitle   = 'Users';
$pageHeading = 'User Management';
$currentPage = 'users';
$userRole    = ROLE_ADMIN;

// Build unified user list
$allUsers = [];
foreach (getAllStudents() as $s) {
    $allUsers[] = ['id' => $s['id'], 'name' => $s['name'], 'email' => $s['email'],
        'role' => 'student', 'college' => $s['college'], 'joined' => $s['joined_date'], 'status' => $s['status']];
}
foreach (getAllCompanies() as $c) {
    $allUsers[] = ['id' => $c['id'], 'name' => $c['name'], 'email' => $c['email'],
        'role' => 'company', 'college' => $c['location'], 'joined' => $c['joined_date'], 'status' => $c['status']];
}

// Demo faculty
$allUsers[] = ['id' => 1, 'name' => 'Prof. Anil Mehta',    'email' => 'prof.mehta@college.edu', 'role' => 'faculty', 'college' => 'IIT Madras',  'joined' => '2024-06-01', 'status' => 'active'];
$allUsers[] = ['id' => 2, 'name' => 'Prof. Sunita Rao',    'email' => 'sunita.rao@college.edu',  'role' => 'faculty', 'college' => 'NIT Trichy',  'joined' => '2024-06-01', 'status' => 'active'];
$allUsers[] = ['id' => 1, 'name' => 'System Admin',        'email' => 'admin@internhub.edu',     'role' => 'admin',   'college' => 'InternHub HQ', 'joined' => '2024-01-01', 'status' => 'active'];

// Role filter
$filterRole = $_GET['role'] ?? '';
$filtered   = $filterRole ? array_filter($allUsers, fn($u) => $u['role'] === $filterRole) : $allUsers;
$filtered   = array_values($filtered);

include __DIR__ . '/../components/header.php';
?>
<div class="flex">
  <?php include __DIR__ . '/../components/sidebar.php'; ?>
  <main class="main-content flex-col flex-1">
    <?php include __DIR__ . '/../components/topbar.php'; ?>

    <div class="flex-1 p-6">
      <!-- Stats -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <?php
        $roleColors = ['student' => 'blue', 'company' => 'purple', 'faculty' => 'green', 'admin' => 'red'];
        $roleIcons  = [
          'student' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>',
          'company' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>',
          'faculty' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>',
          'admin'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        ];
        foreach (['student', 'company', 'faculty', 'admin'] as $r):
          $cnt = count(array_filter($allUsers, fn($u) => $u['role'] === $r));
          echo renderStatCard(['label' => ucfirst($r) . 's', 'value' => $cnt, 'color' => $roleColors[$r], 'icon' => $roleIcons[$r]]);
        endforeach; ?>
      </div>

      <!-- Role filter tabs + search -->
      <div class="flex flex-wrap items-center gap-3 mb-5">
        <div class="flex gap-2 flex-wrap">
          <a href="?" class="px-4 py-2 text-sm font-medium rounded-xl <?= !$filterRole ? 'bg-primary text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary hover:text-primary' ?> transition-colors">All</a>
          <?php foreach (['student', 'company', 'faculty', 'admin'] as $r): ?>
            <a href="?role=<?= $r ?>"
               class="px-4 py-2 text-sm font-medium rounded-xl capitalize transition-colors
                      <?= $filterRole === $r ? 'bg-primary text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary hover:text-primary' ?>">
              <?= ucfirst($r) ?>
            </a>
          <?php endforeach; ?>
        </div>
        <div class="ml-auto relative max-w-xs">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input type="text" id="user-search" placeholder="Search users..." class="form-input pl-9 py-2 text-sm"
                 onkeyup="filterTable('user-search','users-table')" />
        </div>
        <button onclick="showToast('Invite feature coming soon!', 'info')" class="btn-primary btn-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Add User
        </button>
      </div>

      <!-- Users Table -->
      <div class="card overflow-hidden">
        <div class="overflow-x-auto">
          <table class="data-table" id="users-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Institution / Location</th>
                <th>Joined</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($filtered as $u): ?>
                <tr>
                  <td>
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-lg <?= ['student' => 'bg-primary-100 text-primary', 'company' => 'bg-purple-100 text-purple-700', 'faculty' => 'bg-green-100 text-green-700', 'admin' => 'bg-red-100 text-red-500'][$u['role']] ?> flex items-center justify-center text-xs font-bold flex-shrink-0">
                        <?= strtoupper(substr($u['name'], 0, 2)) ?>
                      </div>
                      <span class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($u['name']) ?></span>
                    </div>
                  </td>
                  <td class="text-sm text-gray-600"><?= htmlspecialchars($u['email']) ?></td>
                  <td><span class="<?= getRoleBadgeClass($u['role']) ?> capitalize"><?= getRoleLabel($u['role']) ?></span></td>
                  <td class="text-sm text-gray-600"><?= htmlspecialchars($u['college']) ?></td>
                  <td class="text-xs text-gray-500"><?= date('d M Y', strtotime($u['joined'])) ?></td>
                  <td>
                    <span class="<?= $u['status'] === 'active' ? 'badge-green' : 'badge-red' ?> capitalize">
                      <?= $u['status'] ?>
                    </span>
                  </td>
                  <td>
                    <div class="flex items-center gap-1">
                      <button onclick="showToast('Edit coming soon!', 'info')" class="btn-ghost btn-sm text-xs">Edit</button>
                      <button onclick="confirmAction('Deactivate this user?', () => showToast('User deactivated.', 'warning'))"
                              class="btn-sm text-red-500 hover:bg-red-50 transition-colors px-2 py-1 rounded-lg text-xs font-medium">Deactivate</button>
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
