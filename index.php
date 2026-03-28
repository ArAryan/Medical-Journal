<?php
/**
 * MEDICAL JOURNAL: UNIFIED LANDING GATEWAY
 * Integrated Auth Logic and UI using Core Design System.
 */
require_once __DIR__ . '/includes/auth.php';

$error = null;
$success = null;

// Handle Auth Transitions
if (isset($_POST['action'])) {
  if ($_POST['action'] === 'login') {
    if (Auth::login($_POST['email'], $_POST['password'])) {
      $role = strtolower($_SESSION['user_role']);
      header("Location: /$role/dashboard.php");
      exit();
    } else {
      $error = "Invalid credentials. Please verify your email and password.";
    }
  } elseif ($_POST['action'] === 'register') {
    if (Auth::register($_POST['name'], $_POST['email'], $_POST['password'], $_POST['role_id'])) {
      $success = "Account created. You can now login.";
    } else {
      $error = "Registration failed. Email might already be in use.";
    }
  }
}

// Redirect if already logged in
if (Auth::isLoggedIn()) {
  $role = strtolower($_SESSION['user_role']);
  header("Location: /$role/dashboard.php");
  exit();
}

$page_title = "Welcome | Medical Journal Architecture";
require_once __DIR__ . '/includes/header.php';
?>

<div class="main-grid">
  <!-- Hero Section -->
  <header class="header-section">
    <div class="header-brand">
      <h2 class="heading-hero">The Engineering Gateway</h2>
      <p class="header-description">Scalable, community-driven medical publishing architecture built with clinical-grade standards.</p>
    </div>
  </header>

  <!-- Auth Application View -->
  <div class="analysis-column">
    <div class="section-grid">
      
      <?php if ($error): ?>
        <div class="card-surface" style="border-color: var(--status-error); background-color: #fef2f2; margin-bottom: var(--fluid-4);">
          <p class="text-body" style="color: var(--status-error); font-weight: 700;">Error: <?php echo htmlspecialchars($error); ?></p>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="card-surface" style="border-color: var(--status-success); background-color: #f0fdf4; margin-bottom: var(--fluid-4);">
          <p class="text-body" style="color: var(--status-success); font-weight: 700;"><?php echo htmlspecialchars($success); ?></p>
        </div>
      <?php endif; ?>

      <div class="tech-grid">
        <!-- Login Module -->
        <section class="card-surface">
          <h3 class="heading-section">Secure Access</h3>
          <form method="POST" action="index.php" class="section-grid">
            <input type="hidden" name="action" value="login">
            <div style="display: flex; flex-direction: column; gap: var(--fluid-2);">
              <label class="text-body text-sm font-bold">Clinical Email</label>
              <input type="email" name="email" class="card-surface" style="padding: var(--fluid-3); width: 100%;" required placeholder="name@journal.com">
            </div>
            <div style="display: flex; flex-direction: column; gap: var(--fluid-2);">
              <label class="text-body text-sm font-bold">Credentials</label>
              <input type="password" name="password" class="card-surface" style="padding: var(--fluid-3); width: 100%;" required placeholder="********">
            </div>
            <button type="submit" class="btn-primary" style="width: 100%; margin-top: var(--fluid-4);">Authenticate</button>
          </form>
        </section>

        <!-- Register Module -->
        <section class="card-glass" style="grid-column: span 2;">
          <h3 class="heading-section">System Registration</h3>
          <p class="text-body text-sm mb-4">Join the ecosystem as an Author, Reviewer, or Editor.</p>
          <form method="POST" action="index.php" class="tech-grid">
            <input type="hidden" name="action" value="register">
            <div style="display: flex; flex-direction: column; gap: var(--fluid-2);">
              <label class="text-body text-sm font-bold">Full Name</label>
              <input type="text" name="name" class="card-surface" style="padding: var(--fluid-3); width: 100%;" required placeholder="Dr. Jane Smith">
            </div>
            <div style="display: flex; flex-direction: column; gap: var(--fluid-2);">
              <label class="text-body text-sm font-bold">Email Address</label>
              <input type="email" name="email" class="card-surface" style="padding: var(--fluid-3); width: 100%;" required placeholder="jane.smith@university.edu">
            </div>
            <div style="display: flex; flex-direction: column; gap: var(--fluid-2);">
              <label class="text-body text-sm font-bold">Account Role</label>
              <select name="role_id" class="card-surface" style="padding: var(--fluid-3); width: 100%; background: white;">
                <option value="1">Author</option>
                <option value="2">Reviewer</option>
                <option value="3">Editor</option>
              </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: var(--fluid-2);">
              <label class="text-body text-sm font-bold">Password</label>
              <input type="password" name="password" class="card-surface" style="padding: var(--fluid-3); width: 100%;" required placeholder="********">
            </div>
            <button type="submit" class="btn-secondary" style="grid-column: span 2; margin-top: var(--fluid-4);">Create My Scientist Profile</button>
          </form>
        </section>
      </div>

    </div>
  </div>

  <!-- Sidebar Context -->
  <aside class="sidebar-column">
    <div class="card-surface">
      <h3 class="heading-section text-sm uppercase tracking-widest">System Metadata</h3>
      <ul class="analysis-list">
        <li class="analysis-list-item">
          <span class="badge-primary badge-base">v1.2</span>
          <p class="text-body text-xs">Production Engine Alpha</p>
        </li>
        <li class="analysis-list-item">
          <span class="badge-secondary badge-base">RBAC</span>
          <p class="text-body text-xs">Identity Protections Active</p>
        </li>
      </ul>
      <hr style="margin: var(--fluid-6) 0; border: 0.5px solid #f1f5f9;">
      <p class="text-body text-xs" style="font-style: italic;">Powered by high-performance PHP/PDO and Scalable Vanilla CSS.</p>
    </div>
  </aside>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
