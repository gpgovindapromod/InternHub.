<?php
/**
 * Header component – renders <head> section
 * Usage: include with $pageTitle and optional $extraMeta set
 */
$pageTitle  = $pageTitle  ?? 'InternHub';
$pageDesc   = $pageDesc   ?? 'Smart Internship Lifecycle Management System';
$bodyClass  = $bodyClass  ?? '';
$rootPath   = $rootPath   ?? '';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>" />
  <title><?= htmlspecialchars($pageTitle) ?> – InternHub</title>

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="<?= $rootPath ?>/assets/icons/favicon.svg" />

  <!-- Google Fonts: Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS (dist) -->
  <link rel="stylesheet" href="<?= $rootPath ?>/dist/style.css" />

  <!-- Heroicons (via CDN for PHP environments without build step) -->
  <script src="https://unpkg.com/heroicons@2.0.18/dist/heroicons.js" defer></script>

  <?= $extraHead ?? '' ?>
</head>
<body class="bg-surface font-sans antialiased <?= htmlspecialchars($bodyClass) ?>">
