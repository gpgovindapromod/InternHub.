<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../data/internships.php';
require_once __DIR__ . '/../data/companies.php';

$rootPath = '..';
$pageTitle = 'Home';
$pageDesc  = 'InternHub – Smart Internship Lifecycle Management System connecting Students, Faculty, and Companies.';

$featuredInternships = array_slice(getActiveInternships(), 0, 6);
$companies = getVerifiedCompanies();

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
?>

<!-- ═══════════════════════════ HERO ═══════════════════════════ -->
<section class="hero-gradient relative overflow-hidden">
  <!-- Background decorations -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary-600/20 rounded-full blur-3xl"></div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 relative">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <!-- Left: Text -->
      <div class="text-white">
        <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-medium mb-6 border border-white/20">
          <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
          Trusted by 50+ colleges across India
        </div>

        <h1 class="text-4xl lg:text-5xl font-bold leading-tight tracking-tight">
          Launch Your Career Through
          <span class="block text-blue-200 mt-1">Smart Internship Management</span>
        </h1>

        <p class="mt-6 text-lg text-blue-100 max-w-xl leading-relaxed">
          Connecting Students, Faculty, and Companies through a unified internship platform.
          Track applications, manage postings, and build careers — all in one place.
        </p>

        <!-- CTA Buttons -->
        <div class="mt-8 flex flex-wrap gap-4">
          <a href="<?= $rootPath ?>/public/login.php?role=student"
             class="inline-flex items-center gap-2 bg-white text-primary font-semibold px-6 py-3 rounded-xl hover:bg-blue-50 transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
            </svg>
            Student Login
          </a>
          <a href="<?= $rootPath ?>/public/login.php?role=company"
             class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm text-white font-semibold px-6 py-3 rounded-xl border border-white/30 hover:bg-white/25 transition-all duration-200 hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            Company Login
          </a>
        </div>

        <!-- Stats row -->
        <div class="mt-10 flex flex-wrap gap-8">
          <?php
          $heroStats = [
              ['num' => '2,400+', 'label' => 'Students Placed'],
              ['num' => '180+',   'label' => 'Partner Companies'],
              ['num' => '95%',    'label' => 'Satisfaction Rate'],
          ];
          foreach ($heroStats as $s): ?>
            <div>
              <p class="text-2xl font-bold text-white"><?= $s['num'] ?></p>
              <p class="text-sm text-blue-200"><?= $s['label'] ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right: Floating cards -->
      <div class="hidden lg:block relative">
        <!-- Main card -->
        <div class="bg-white rounded-2xl shadow-2xl p-6 ml-8">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
              <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </div>
            <div>
              <p class="font-semibold text-gray-900 text-sm">Frontend Developer Intern</p>
              <p class="text-xs text-gray-500">TechNova Solutions · Bangalore</p>
            </div>
          </div>
          <div class="flex gap-2 mb-4">
            <span class="badge-blue">React</span>
            <span class="badge-blue">JavaScript</span>
            <span class="badge-green">Remote</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-sm font-bold text-gray-900">₹15,000/mo</span>
            <span class="btn-primary btn-sm">Apply Now</span>
          </div>
        </div>

        <!-- Floating notification -->
        <div class="absolute -top-6 -left-4 bg-white rounded-xl shadow-xl p-3 flex items-center gap-3 w-52">
          <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <div>
            <p class="text-xs font-semibold text-gray-800">Application Approved!</p>
            <p class="text-xs text-gray-500">2 minutes ago</p>
          </div>
        </div>

        <!-- Floating stats card -->
        <div class="absolute -bottom-4 -right-4 bg-white rounded-xl shadow-xl p-4 w-44">
          <p class="text-xs text-gray-500 mb-1">This Week</p>
          <p class="text-2xl font-bold text-primary">+148</p>
          <p class="text-xs text-gray-600">New Applications</p>
          <div class="flex items-center gap-1 mt-1 text-green-500 text-xs font-medium">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
            </svg>
            24% this week
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ TRUSTED COMPANIES ═══════════════════════════ -->
<section class="bg-white border-b border-gray-100 py-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <p class="text-center text-sm text-gray-400 font-medium mb-6">Trusted by top companies across India</p>
    <div class="flex flex-wrap justify-center items-center gap-8">
      <?php foreach ($companies as $c): ?>
        <div class="flex items-center gap-2 text-gray-400 hover:text-gray-600 transition-colors">
          <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-xs font-bold text-gray-500">
            <?= strtoupper(substr($c['name'], 0, 2)) ?>
          </div>
          <span class="text-sm font-medium"><?= htmlspecialchars($c['name']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ HOW IT WORKS ═══════════════════════════ -->
<section id="how-it-works" class="py-20 bg-surface">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-14">
      <span class="text-xs font-semibold text-primary uppercase tracking-widest bg-primary-50 px-3 py-1 rounded-full">Process</span>
      <h2 class="section-title mt-3">How InternHub Works</h2>
      <p class="text-gray-500 mt-2 max-w-xl mx-auto">A streamlined process connecting all stakeholders in the internship lifecycle.</p>
    </div>

    <div class="grid md:grid-cols-4 gap-6">
      <?php
      $steps = [
          ['step' => '1', 'title' => 'Register & Profile', 'desc' => 'Students and companies create detailed profiles with skills, requirements, and company details.', 'color' => 'blue', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
          ['step' => '2', 'title' => 'Browse & Post', 'desc' => 'Students explore curated internships. Companies post opportunities with detailed requirements.', 'color' => 'purple', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
          ['step' => '3', 'title' => 'Apply & Review', 'desc' => 'Students apply with one click. Faculty reviews applications. Companies shortlist candidates.', 'color' => 'green', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
          ['step' => '4', 'title' => 'Track Progress', 'desc' => 'Monitor internship progress, submit reports, and receive certificates upon completion.', 'color' => 'amber', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
      ];

      $bgMap = ['blue' => 'bg-primary-100 text-primary', 'purple' => 'bg-purple-100 text-purple-600', 'green' => 'bg-green-100 text-green-600', 'amber' => 'bg-amber-100 text-amber-600'];

      foreach ($steps as $i => $step):
        $bg = $bgMap[$step['color']];
      ?>
        <div class="card p-6 text-center fade-in relative">
          <?php if ($i < count($steps) - 1): ?>
            <div class="hidden md:block absolute top-10 -right-3 w-6 h-0.5 bg-gray-200 z-10"></div>
          <?php endif; ?>
          <div class="w-14 h-14 <?= $bg ?> rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $step['icon'] ?>"/>
            </svg>
          </div>
          <div class="text-xs font-bold text-gray-300 mb-1">STEP <?= $step['step'] ?></div>
          <h3 class="font-semibold text-gray-900 mb-2"><?= $step['title'] ?></h3>
          <p class="text-sm text-gray-500 leading-relaxed"><?= $step['desc'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ FEATURED INTERNSHIPS ═══════════════════════════ -->
<section id="opportunities" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-10">
      <div>
        <span class="text-xs font-semibold text-primary uppercase tracking-widest bg-primary-50 px-3 py-1 rounded-full">Live Opportunities</span>
        <h2 class="section-title mt-3">Featured Internships</h2>
      </div>
      <a href="<?= $rootPath ?>/public/login.php" class="btn-secondary hidden sm:flex">
        View All
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
      </a>
    </div>

    <?php
    require_once __DIR__ . '/../components/card.php';
    ?>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($featuredInternships as $internship):
        echo renderInternshipCard($internship, ['rootPath' => $rootPath, 'showApply' => false]);
      endforeach; ?>
    </div>

    <div class="text-center mt-10">
      <a href="<?= $rootPath ?>/public/login.php?role=student" class="btn-primary btn-lg">
        Sign In to Apply
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ PLATFORM BENEFITS ═══════════════════════════ -->
<section class="py-20 bg-surface">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-14">
      <span class="text-xs font-semibold text-primary uppercase tracking-widest bg-primary-50 px-3 py-1 rounded-full">Benefits</span>
      <h2 class="section-title mt-3">Why Choose InternHub?</h2>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
      <?php
      $benefits = [
          ['title' => 'For Students', 'color' => 'blue', 'items' => ['Discover curated internships matching your skills', 'One-click application with resume', 'Track all applications in real time', 'Get mentor feedback and certificates']],
          ['title' => 'For Companies', 'color' => 'purple', 'items' => ['Post internships and reach 10,000+ students', 'Smart filtering of qualified applicants', 'Manage the full hiring workflow', 'Connect directly with faculty coordinators']],
          ['title' => 'For Faculty', 'color' => 'green', 'items' => ['Review and approve student applications', 'Monitor internship progress in real time', 'Generate comprehensive reports', 'Ensure academic policy compliance']],
      ];
      $benefitBg = ['blue' => 'bg-primary-600', 'purple' => 'bg-purple-600', 'green' => 'bg-green-600'];
      $benefitLight = ['blue' => 'bg-primary-50 text-primary', 'purple' => 'bg-purple-50 text-purple-600', 'green' => 'bg-green-50 text-green-600'];

      foreach ($benefits as $b):
      ?>
        <div class="card p-6 fade-in">
          <div class="w-10 h-10 <?= $benefitLight[$b['color']] ?> rounded-xl flex items-center justify-center mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <h3 class="font-bold text-gray-900 mb-4"><?= $b['title'] ?></h3>
          <ul class="space-y-3">
            <?php foreach ($b['items'] as $item): ?>
              <li class="flex items-start gap-2.5 text-sm text-gray-600">
                <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                <?= htmlspecialchars($item) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ STATS BANNER ═══════════════════════════ -->
<section class="bg-primary py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
      <?php
      $stats = [
          ['value' => '2400', 'label' => 'Students Placed', 'suffix' => '+'],
          ['value' => '180',  'label' => 'Partner Companies', 'suffix' => '+'],
          ['value' => '850',  'label' => 'Internships Posted', 'suffix' => '+'],
          ['value' => '95',   'label' => 'Success Rate', 'suffix' => '%'],
      ];
      foreach ($stats as $s): ?>
        <div>
          <p class="text-4xl font-bold" data-count="<?= $s['value'] ?>">0</p>
          <span class="sr-only"><?= $s['suffix'] ?></span>
          <p class="text-blue-200 text-sm mt-1"><?= $s['label'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ CTA ═══════════════════════════ -->
<section id="about" class="py-20 bg-white">
  <div class="max-w-3xl mx-auto px-4 text-center">
    <h2 class="text-3xl font-bold text-gray-900 mb-4">Ready to launch your career?</h2>
    <p class="text-gray-500 mb-8 text-lg">Join thousands of students already using InternHub to find their dream internship.</p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="<?= $rootPath ?>/public/register.php?role=student" class="btn-primary btn-lg">
        Register as Student
      </a>
      <a href="<?= $rootPath ?>/public/register.php?role=company" class="btn-secondary btn-lg">
        Register Company
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ SITE FOOTER ═══════════════════════════ -->
<footer class="bg-gray-900 text-gray-400 py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
      <div>
        <div class="flex items-center gap-2 mb-4">
          <div class="w-7 h-7 bg-primary rounded-lg flex items-center justify-center">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
          </div>
          <span class="font-bold text-white">Intern<span class="text-primary-400">Hub</span></span>
        </div>
        <p class="text-sm leading-relaxed">Smart Internship Lifecycle Management System for colleges and universities.</p>
      </div>
      <div>
        <h4 class="text-white font-semibold mb-4 text-sm">For Students</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:text-white transition-colors">Browse Internships</a></li>
          <li><a href="#" class="hover:text-white transition-colors">Application Tracking</a></li>
          <li><a href="#" class="hover:text-white transition-colors">Career Resources</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-white font-semibold mb-4 text-sm">For Companies</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:text-white transition-colors">Post Internships</a></li>
          <li><a href="#" class="hover:text-white transition-colors">Manage Applicants</a></li>
          <li><a href="#" class="hover:text-white transition-colors">Campus Connect</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-white font-semibold mb-4 text-sm">Platform</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:text-white transition-colors">About Us</a></li>
          <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
          <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
          <li><a href="#" class="hover:text-white transition-colors">Contact Support</a></li>
        </ul>
      </div>
    </div>
    <div class="border-t border-gray-800 pt-6 text-center text-xs">
      <p>&copy; <?= date('Y') ?> InternHub. All rights reserved. Built with PHP + Tailwind CSS.</p>
    </div>
  </div>
</footer>

<?php include __DIR__ . '/../components/footer.php'; ?>
