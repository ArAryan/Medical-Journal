<?php
/**
 * MEDICAL JOURNAL: AUTHOR DASHBOARD
 * Role-Based View for Researchers to Track and Start Submissions.
 */
require_once __DIR__ . '/../includes/auth.php';
Auth::requireRole('Author');

require_once __DIR__ . '/../config/db.php';
$db = get_db_connection();

// Fetch Author's Manuscripts
$stmt = $db->prepare("
  SELECT m.id, m.title, m.current_status, m.created_at, m.doi
  FROM manuscripts m 
  WHERE m.author_id = ?
  ORDER BY m.updated_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$manuscripts = $stmt->fetchAll();

$page_title = "Author Dashboard | Medical Journal";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="main-grid">
  <!-- Header Context -->
  <header class="header-section">
    <div class="header-brand">
      <h2 class="heading-hero">Author Hub</h2>
      <p class="header-description">Manage and track your scientific contributions here.</p>
    </div>
    <div class="nav-actions">
      <a href="/author/submit.php" class="btn-primary">Submit New Manuscript</a>
    </div>
  </header>

  <!-- Submission Queue -->
  <div class="analysis-column">
    <section class="analysis-card-flush">
      <header class="audit-card-header">
        <h3 class="card-header-title">My Manuscripts</h3>
        <span class="status-pill status-pill-success"><?php echo count($manuscripts); ?> Total</span>
      </header>
      
      <div class="analysis-table-container">
        <table class="analysis-table">
          <thead class="analysis-table-head">
            <tr>
              <th class="analysis-table-cell">ID</th>
              <th class="analysis-table-cell">Manuscript Title</th>
              <th class="analysis-table-cell">Submission Status</th>
              <th class="analysis-table-cell">Date Sent</th>
              <th class="analysis-table-cell">Actions</th>
            </tr>
          </thead>
          <tbody style="background: white;">
            <?php if (empty($manuscripts)): ?>
              <tr>
                <td colspan="5" class="analysis-table-cell" style="text-align: center; color: var(--brand-secondary);">
                  No submissions found. Begin your journey by clicking "Submit New Manuscript".
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($manuscripts as $ms): ?>
                <tr>
                  <td class="analysis-table-cell-bold">#<?php echo $ms['id']; ?></td>
                  <td class="analysis-table-cell" style="max-width: 300px;"><?php echo htmlspecialchars($ms['title']); ?></td>
                  <td class="analysis-table-cell">
                    <span class="status-pill <?php 
                      echo ($ms['current_status'] === 'Accepted' || $ms['current_status'] === 'Published') ? 'status-pill-success' : ''; 
                      ?>" style="background: <?php 
                        echo ($ms['current_status'] === 'Rejected') ? '#fee2e2' : 
                             (($ms['current_status'] === 'Under_Review') ? '#fef9c3' : '#f1f5f9'); ?>;
                               color: <?php 
                        echo ($ms['current_status'] === 'Rejected') ? '#ef4444' : 
                             (($ms['current_status'] === 'Under_Review') ? '#854d0e' : '#64748b'); ?>;">
                      <?php echo str_replace('_', ' ', $ms['current_status']); ?>
                    </span>
                  </td>
                  <td class="analysis-table-cell"><?php echo date('M d, Y', strtotime($ms['created_at'])); ?></td>
                  <td class="analysis-table-cell">
                    <a href="/author/view.php?id=<?php echo $ms['id']; ?>" class="btn-secondary" style="padding: var(--fluid-1) var(--fluid-3); font-size: 0.75rem;">Details</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- Sidebar: Metrics & Instructions -->
  <aside class="sidebar-column">
    <div class="card-surface">
      <h3 class="heading-section text-sm uppercase tracking-widest">Scientific Impact</h3>
      <div class="tech-module-card" style="background: var(--surface-accent); padding: var(--fluid-4);">
        <h4 class="tech-module-title">Total SIQ™</h4>
        <p class="heading-primary" style="margin-left: 0; color: var(--brand-primary);">0.00</p>
        <p class="text-xs text-slate-500 mt-2">Aggregated impact score based on community peer evaluation.</p>
      </div>
      <hr style="margin: var(--fluid-6) 0; border: 0.5px solid #f1f5f9;">
      <h3 class="heading-section text-sm uppercase tracking-widest">Submission Help</h3>
      <ul class="analysis-list">
        <li class="analysis-list-item">
          <span class="badge-accent badge-base">TIP</span>
          <p class="text-body text-xs">Ensure all files are anonymized for Double-Blind Review.</p>
        </li>
      </ul>
    </div>
  </aside>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
