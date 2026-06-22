<?php
/**
 * Stats Card Component
 * Usage: renderStatCard(['label'=>'...', 'value'=>'...', 'icon'=>'...', 'color'=>'blue', 'change'=>'+12%', 'trend'=>'up'])
 */

function renderStatCard(array $stat): string {
    $label  = htmlspecialchars($stat['label'] ?? 'Stat');
    $value  = htmlspecialchars($stat['value'] ?? '0');
    $change = $stat['change'] ?? null;
    $trend  = $stat['trend'] ?? 'up'; // up | down | neutral
    $color  = $stat['color'] ?? 'blue';
    $suffix = $stat['suffix'] ?? '';

    $colorMap = [
        'blue'   => ['bg' => 'bg-primary-50', 'icon' => 'text-primary', 'iconBg' => 'bg-primary-100'],
        'green'  => ['bg' => 'bg-green-50', 'icon' => 'text-green-600', 'iconBg' => 'bg-green-100'],
        'amber'  => ['bg' => 'bg-amber-50', 'icon' => 'text-amber-600', 'iconBg' => 'bg-amber-100'],
        'purple' => ['bg' => 'bg-purple-50', 'icon' => 'text-purple-600', 'iconBg' => 'bg-purple-100'],
        'red'    => ['bg' => 'bg-red-50', 'icon' => 'text-red-500', 'iconBg' => 'bg-red-100'],
        'teal'   => ['bg' => 'bg-teal-50', 'icon' => 'text-teal-600', 'iconBg' => 'bg-teal-100'],
    ];

    $colors = $colorMap[$color] ?? $colorMap['blue'];

    $trendIcon = match($trend) {
        'up'   => '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>',
        'down' => '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>',
        default => '',
    };
    $trendColor = $trend === 'up' ? 'text-green-600' : ($trend === 'down' ? 'text-red-500' : 'text-gray-500');

    $icon = $stat['icon'] ?? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>';

    ob_start(); ?>
    <div class="stat-card fade-in">
      <div class="flex items-start justify-between">
        <div class="<?= $colors['iconBg'] ?> w-11 h-11 rounded-xl flex items-center justify-center">
          <svg class="w-5 h-5 <?= $colors['icon'] ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <?= $icon ?>
          </svg>
        </div>
        <?php if ($change): ?>
          <span class="flex items-center gap-1 text-xs font-semibold <?= $trendColor ?>">
            <?= $trendIcon ?>
            <?= htmlspecialchars($change) ?>
          </span>
        <?php endif; ?>
      </div>
      <div class="mt-3">
        <p class="text-2xl font-bold text-gray-900" data-count="<?= preg_replace('/[^0-9]/', '', $value) ?>">
          <?= $value ?><?= $suffix ?>
        </p>
        <p class="text-sm text-gray-500 mt-0.5 font-medium"><?= $label ?></p>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
