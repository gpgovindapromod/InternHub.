<?php
/**
 * Table Component
 * Usage: renderTable($headers, $rows, ['id'=>'my-table', 'searchable'=>true])
 */

function renderTable(array $headers, array $rows, array $opts = []): string {
    $tableId    = $opts['id']         ?? 'data-table-' . rand(100, 999);
    $searchable = $opts['searchable'] ?? false;
    $inputId    = $tableId . '-search';
    $emptyMsg   = $opts['emptyMsg']   ?? 'No records found.';

    ob_start(); ?>

    <?php if ($searchable): ?>
    <div class="mb-4">
      <div class="relative max-w-xs">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text"
               id="<?= $inputId ?>"
               placeholder="Search..."
               class="form-input pl-9 text-sm py-2"
               onkeyup="filterTable('<?= $inputId ?>', '<?= $tableId ?>')" />
      </div>
    </div>
    <?php endif; ?>

    <div class="overflow-x-auto rounded-xl border border-gray-100">
      <table class="data-table" id="<?= $tableId ?>">
        <thead>
          <tr>
            <?php foreach ($headers as $header): ?>
              <th><?= htmlspecialchars($header) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr>
              <td colspan="<?= count($headers) ?>" class="text-center text-gray-400 py-8 italic">
                <?= htmlspecialchars($emptyMsg) ?>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $row): ?>
              <tr>
                <?php foreach ($row as $cell): ?>
                  <td><?= $cell ?></td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php
    return ob_get_clean();
}
