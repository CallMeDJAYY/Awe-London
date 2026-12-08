<?php
require_once __DIR__ . '/auth.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Awe London | Luxury Nail Studio &amp; Bespoke Nail Art</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <header>
    <div class="nav-container">
      <a href="home.php" class="brand-logo">Awe <span>London</span></a>
      <nav class="nav-links" aria-label="Main Navigation">
        <a href="home.php" class="<?= $currentPage === 'home.php' ? 'active-link' : '' ?>">Treatments</a>
        <a href="lookbook.php" class="<?= $currentPage === 'lookbook.php' ? 'active-link' : '' ?>">Lookbook</a>
        <a href="booking.php" class="<?= $currentPage === 'booking.php' ? 'active-link' : '' ?>">Book &amp; Manage</a>
        <a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active-link' : '' ?>">Contact</a>
        <?php if (isAdmin()): ?>
          <a href="admin.php" class="<?= $currentPage === 'admin.php' ? 'active-link' : '' ?>">Admin Panel</a>
        <?php endif; ?>
      </nav>
      </nav>
      <div class="nav-actions">
        <button class="btn-outline" id="openDrawerBtn" type="button" title="View selected services and total GBP cost">
          Estimate <span class="badge-count" id="estimateCount">0</span>
        </button>
        <span class="user-pill">Hi, <?= e($_SESSION['user_name'] ?? 'Guest') ?></span>
        <a href="logout.php" class="btn-outline">Log Out</a>
      </div>
    </div>
  </header>
