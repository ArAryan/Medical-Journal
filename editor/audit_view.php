<?php
/**
 * MEDICAL JOURNAL: EDITORIAL AUDIT LOG
 * Clinical Visibility into Immutable Platform Actions.
 */
require_once __DIR__ . '/../includes/auth.php';
Auth::requireRole('Editor');

require_once __DIR__ . '/../config/db.php';
$db = get_db_connection();

// Pagination & Filtering
$action_filter = isset($_GET['action_type']) ? $_GET['action_type'] : null;

$query = "
  SELECT a.*, u.name as user_name, m.title as manuscript_title 
  FROM audit_trail a 
  LEFT JOIN users u ON a.user_id = u.id 
  LEFT JOIN manuscripts m ON a.manuscript_id = m.id
";

if ($action_filter) {
  $query .= " WHERE a.action = :action ";
}
$query .= " ORDER BY a.timestamp DESC LIMIT 50 ";

$stmt = $db->prepare($query);
if ($action_filter) {
  $stmt->bindParam(':action', $action_filter);
}
$stmt->execute();
$logs = $stmt->fetchAll();

$page_title = "Compliance Audit | Medical Journal";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="main-grid">
  <!-- Discovery Header -->
  <header class="header-section">
    <div class="header-brand">
      <h2 class="heading-hero">Compliance & Audit Trail</h2>
      <p class="header-description">Immutable record of all clinical status transitions and system communications.</p>
    </div>
  </header>

  <!-- Filter Module -->
  <div class="analysis-column" style="grid-column: span 12; margin-bottom: var(--fluid-4);">
    <form action="audit_view.php" method="GET" class="card-surface" style="display: flex; gap: var(--fluid-4); align-items: center; padding: var(--fluid-3);">
      <select name="action_type" class="btn-secondary" style="padding: var(--fluid-2) var(--fluid-3); flex: 1;" onchange="this.form.submit()">
        <option value="">All Action Architectures</option>
        <option value="Manuscript Submitted" <?php echo $action_filter === 'Manuscript Submitted' ? 'selected' : ''; ?>>Submissions</option>
        <option value="Review Invitation Sent" <?php echo $action_filter === 'Review Invitation Sent' ? 'selected' : ''; ?>>Review Cycles</option>
        <option value="Editorial Decision Reach" <?php echo $action_filter === 'Editorial Decision Reach' ? 'selected' : ''; ?>>Decisions</option>
        <option value="Email Sent" <?php echo $action_filter === 'Email Sent' ? 'selected' : ''; ?>>Communications</option>
      </select>
      <a href="audit_view.php" class="text-body text-xs">Clear Filters</a>
    </form>
  </div>

  <!-- Audit Table Output -->
  <div class="analysis-column" style="grid-column: span 12;">
    <section class="analysis-card-flush">
      <header class="audit-card-header">
        <h3 class="card-header-title">Audit Log Registry</h3>
        <span class="status-pill status-pill-success"><?php echo count($logs); ?> Events Viewed</span>
      </header>
      
      <div class="analysis-table-container">
        <table class="analysis-table">
          <thead class="analysis-table-head">
            <tr>
              <th class="analysis-table-cell">Timestamp</th>
              <th class="analysis-table-cell">Actor</th>
              <th class="analysis-table-cell">Scientific Action</th>
              <th class="analysis-table-cell">Manuscript Link</th>
              <th class="analysis-table-cell">Payload Metadata</th>
            </tr>
          </thead>
          <tbody style="background: white;">
            <?php foreach ($logs as $log): ?>
              <tr>
                <td class="analysis-table-cell-bold"><?php echo date('M d, H:i:s', strtotime($log['timestamp'])); ?></td>
                <td class="analysis-table-cell"><?php echo htmlspecialchars($log['user_name'] ?? 'System Process'); ?></td>
                <td class="analysis-table-cell">
                  <span class="badge-primary badge-base" style="font-size: 0.65rem; text-transform: none;">
                    <?php echo htmlspecialchars($log['action']); ?>
                  </span>
                </td>
                <td class="analysis-table-cell" style="max-width: 250px;">
                  <?php echo htmlspecialchars($log['manuscript_title'] ?? 'N/A'); ?>
                </td>
                <td class="analysis-table-cell">
                  <span class="text-xs text-slate-400" title='<?php echo htmlspecialchars($log['metadata'] ?? '{}'); ?>'>
                    <?php echo ($log['metadata'] ? substr(htmlspecialchars($log['metadata']), 0, 50) . '...' : 'None'); ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
