<?php
/**
 * Footer component
 * Usage: include at bottom of every page before </body>
 */
$rootPath = $rootPath ?? '';
?>
<!-- App JS -->
<script src="<?= $rootPath ?>/dist/app.js" defer></script>
<?= $extraScripts ?? '' ?>
</body>
</html>
