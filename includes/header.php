<?php
/**
 * MEDICAL JOURNAL: SHARED HEADER (UI SHELL)
 * Zero-Inline design system with dynamic navigation logic.
 */
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($page_title) ? $page_title : 'Medical Journal | Clinical Publishing'; ?></title>
  <link rel="stylesheet" href="/assets/css/core.css">
  <link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
  <meta name="csrf-token" content="<?php echo Auth::getCsrfToken(); ?>">
</head>


<body id="app-shell" class="app-shell" data-brand="<?php echo isset($brand) ? $brand : 'medical'; ?>">

  <!-- Primary Navigation Engine -->
  <nav id="primary-navigation" class="primary-navigation">
    <div class="nav-inner">
      <div class="nav-brand-group">
        <div class="nav-logo-box">
          <div class="brand-icon-box">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon-medium" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
            </svg>
          </div>
          <h1 class="heading-primary">Medical Journal <span class="nav-brand-subtitle">| Engineering Gateway</span></h1>
        </div>
        
        <div class="nav-actions">
          <?php if (Auth::isLoggedIn()): ?>
            <span class="text-body text-sm mr-4">Logged as: <strong class="text-slate-900"><?php echo $_SESSION['user_role']; ?></strong></span>
            <a href="/includes/logout.php" class="btn-secondary">Secure Logout</a>
          <?php else: ?>
            <a href="/index.php" class="btn-secondary">Login / Register</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <!-- Content Application Viewport -->
  <main id="main-viewport" class="main-viewport">
