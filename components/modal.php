<?php
/**
 * Modal Component
 * Usage: renderModal(['id'=>'my-modal', 'title'=>'...', 'body'=>'...', 'footer'=>'...', 'size'=>'md'])
 */

function renderModal(array $opts): string {
    $id    = $opts['id']     ?? 'modal-' . rand(100, 999);
    $title = $opts['title']  ?? 'Modal';
    $body  = $opts['body']   ?? '';
    $footer = $opts['footer'] ?? '';
    $size  = $opts['size']   ?? 'md';

    $sizeMap = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
    ];
    $sizeClass = $sizeMap[$size] ?? $sizeMap['md'];

    ob_start(); ?>
    <div id="<?= $id ?>" class="modal-wrapper hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
      <div class="<?= $sizeClass ?> w-full card shadow-2xl">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
          <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($title) ?></h3>
          <button data-modal-close class="p-1.5 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-5 max-h-[70vh] overflow-y-auto">
          <?= $body ?>
        </div>

        <!-- Footer -->
        <?php if ($footer): ?>
          <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
            <?= $footer ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
