<?php
/**
 * MEDICAL JOURNAL: REVIEWER DASHBOARD
 * Role-Based View for Clinicians to Evaluate Manuscripts.
 */
require_once __DIR__ . '/../includes/auth.php';
Auth::requireRole('Reviewer');

require_once __DIR__ . '/../config/db.php';
$db = get_db_connection();

// Fetch Assigned Reviews
$stmt = $db->prepare("
  SELECT r.id as review_id, m.title, m.current_status, r.due_date, r.is_completed, m.id as ms_id
  FROM reviews r 
  JOIN manuscripts m ON r.manuscript_id = m.id 
  WHERE r.reviewer_id = ?
  ORDER BY r.due_date ASC
");
$stmt->execute([$_SESSION['user_id']]);
$assignments = $stmt->fetchAll();

$page_title = "Reviewer Center | Medical Journal";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="main-grid">
  <!-- Context Header -->
  <header class="header-section">
    <div class="header-brand">
      <h2 class="heading-hero">Reviewer Center</h2>
      <p class="header-description">Expert evaluation portal for scholarly advancement.</p>
    </div>
  </header>

  <!-- Assigned Reviews Table -->
  <div class="analysis-column" style="grid-column: span 12;">
    <section class="analysis-card-flush">
      <header class="audit-card-header">
        <h3 class="card-header-title">My Review Assignments</h3>
        <span class="status-pill status-pill-success"><?php echo count($assignments); ?> Pending</span>
      </header>

      <div class="analysis-table-container">
        <table class="analysis-table">
          <thead class="analysis-table-head">
            <tr>
              <th class="analysis-table-cell">Assignment ID</th>
              <th class="analysis-table-cell">Manuscript Title</th>
              <th class="analysis-table-cell">Due Date</th>
              <th class="analysis-table-cell">Review Status</th>
              <th class="analysis-table-cell">Actions</th>
            </tr>
          </thead>
          <tbody style="background: white;">
            <?php if (empty($assignments)): ?>
              <tr>
                <td colspan="5" class="analysis-table-cell" style="text-align: center; color: var(--brand-secondary);">
                  No new assignments. You will be notified by the Editorial Office when a manuscript matches your expertise.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($assignments as $rev): ?>
                <tr>
                  <td class="analysis-table-cell-bold">#AUB_<?php echo $rev['review_id']; ?></td>
                  <td class="analysis-table-cell" style="max-width: 400px;"><?php echo htmlspecialchars($rev['title']); ?></td>
                  <td class="analysis-table-cell">
                    <span style="color: <?php echo (strtotime($rev['due_date']) < time()) ? 'var(--status-error)' : 'inherit'; ?>;">
                      <?php echo date('M d, Y', strtotime($rev['due_date'])); ?>
                      <?php if (strtotime($rev['due_date']) < time() && !$rev['is_completed']) echo " (OVERDUE)"; ?>
                    </span>
                  </td>
                  <td class="analysis-table-cell">
                    <?php if ($rev['is_completed']): ?>
                      <span class="status-pill status-pill-success">Finalized</span>
                    <?php else: ?>
                      <span class="status-pill" style="background: #fef3c7; color: #92400e;">Evaluation Pending</span>
                    <?php endif; ?>
                  </td>
                  <td class="analysis-table-cell">
                    <?php if ($rev['is_completed']): ?>
                      <a href="/reviewer/view_review.php?id=<?php echo $rev['review_id']; ?>" class="btn-secondary" style="padding: var(--fluid-1) var(--fluid-3); font-size: 0.75rem;">View Submitted</a>
                    <?php else: ?>
                      <div style="display: flex; gap: var(--fluid-2);">
                        <a href="/reviewer/access_files.php?id=<?php echo $rev['ms_id']; ?>" class="btn-primary" style="padding: var(--fluid-1) var(--fluid-3); font-size: 0.75rem;">AccessMS</a>
                        <a href="/reviewer/submit_review.php?id=<?php echo $rev['review_id']; ?>" class="btn-secondary" style="padding: var(--fluid-1) var(--fluid-3); font-size: 0.75rem;">Evaluate</a>
                      </div>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- Sidebar Context -->
  <aside class="sidebar-column" style="grid-column: span 12; margin-top: var(--fluid-8);">
    <div class="tech-grid">
      <div class="card-surface">
        <h4 class="sidebar-metadata-label">Expert Guidelines</h4>
        <p class="text-body text-xs">All reviews must adhere to the COPE (Committee on Publication Ethics) standards.</p>
        <a href="#" class="text-brand-primary text-xs mt-2 inline-block">Review Best Practices</a>
      </div>
      <div class="card-surface">
        <h4 class="sidebar-metadata-label">Conflict of Interest</h4>
        <p class="text-body text-xs">If you identify a COI after accessing the files, please immediately notify the Managing Editor.</p>
      </div>
    </div>
  </aside>
</div>

<!-- Dashboard Logic Gateway -->
<script type="module" src="/assets/js/dashboard.ts"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
