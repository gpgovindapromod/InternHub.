<?php
/**
 * Internship Card Component
 * Usage: renderInternshipCard($internship, ['showApply'=>true])
 */

function renderInternshipCard(array $internship, array $opts = []): string {
    $showApply  = $opts['showApply']  ?? true;
    $rootPath   = $opts['rootPath']   ?? '';
    $compact    = $opts['compact']    ?? false;

    $typeColors = [
        'remote' => 'badge-green',
        'hybrid' => 'badge-blue',
        'onsite' => 'badge-yellow',
    ];
    $typeBadge = $typeColors[$internship['type']] ?? 'badge-gray';

    $initials = implode('', array_map(fn($w) => strtoupper($w[0]), explode(' ', $internship['company'])));
    $initials = substr($initials, 0, 2);

    $companyColors = ['bg-blue-100 text-blue-700', 'bg-purple-100 text-purple-700', 'bg-green-100 text-green-700', 'bg-amber-100 text-amber-700', 'bg-red-100 text-red-100'];
    $companyColor = $companyColors[$internship['company_id'] % count($companyColors)];

    ob_start(); ?>
    <div class="internship-card group">
      <!-- Header -->
      <div class="flex items-start gap-4">
        <!-- Company avatar -->
        <div class="w-12 h-12 rounded-xl <?= $companyColor ?> flex items-center justify-center font-bold text-sm flex-shrink-0">
          <?= htmlspecialchars($initials) ?>
        </div>

        <div class="flex-1 min-w-0">
          <div class="flex items-start justify-between gap-2">
            <div>
              <h3 class="font-semibold text-gray-900 text-sm leading-tight group-hover:text-primary transition-colors">
                <?= htmlspecialchars($internship['title']) ?>
              </h3>
              <p class="text-xs text-gray-500 mt-0.5"><?= htmlspecialchars($internship['company']) ?></p>
            </div>
            <span class="<?= $typeBadge ?> flex-shrink-0 capitalize"><?= htmlspecialchars($internship['type']) ?></span>
          </div>
        </div>
      </div>

      <!-- Details -->
      <div class="mt-4 flex flex-wrap gap-3 text-xs text-gray-500">
        <span class="flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <?= htmlspecialchars($internship['location']) ?>
        </span>
        <span class="flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <?= htmlspecialchars($internship['duration']) ?>
        </span>
        <span class="flex items-center gap-1 font-semibold text-gray-700">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          ₹<?= number_format($internship['stipend']) ?>/mo
        </span>
      </div>

      <!-- Skills -->
      <?php if (!$compact): ?>
      <div class="mt-3 flex flex-wrap gap-1.5">
        <?php foreach (array_slice($internship['skills'], 0, 4) as $skill): ?>
          <span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded-md text-xs font-medium">
            <?= htmlspecialchars($skill) ?>
          </span>
        <?php endforeach; ?>
        <?php if (count($internship['skills']) > 4): ?>
          <span class="px-2 py-0.5 bg-gray-100 text-gray-500 rounded-md text-xs">
            +<?= count($internship['skills']) - 4 ?> more
          </span>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <!-- Footer -->
      <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
        <div class="flex items-center gap-3 text-xs text-gray-400">
          <span><?= $internship['applications'] ?> applied</span>
          <span>·</span>
          <span><?= $internship['openings'] ?> opening<?= $internship['openings'] > 1 ? 's' : '' ?></span>
          <span>·</span>
          <span class="text-red-400">Due <?= date('d M', strtotime($internship['deadline'])) ?></span>
        </div>
        <?php if ($showApply): ?>
          <a href="<?= $rootPath ?>/student/apply.php?id=<?= $internship['id'] ?>"
             class="btn-primary btn-sm">
            Apply
          </a>
        <?php endif; ?>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
