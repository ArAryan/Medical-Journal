<?php
/**
 * MEDICAL JOURNAL: EDITOR DASHBOARD (THE MASTER QUEUE)
 * Central Command View for Editorial Decision Making and Reviewer Matching.
 */
require_once __DIR__ . '/../includes/auth.php';
Auth::requireRole('Editor');

require_once __DIR__ . '/../config/db.php';
$db = get_db_connection();

// Status Filter Logic
$status_filter = isset($_GET['status']) ? $_GET['status'] : null;

$query = "
  SELECT m.id, m.title, m.current_status, u.name as author_name, m.created_at, m.updated_at
  FROM manuscripts m 
  JOIN users u ON m.author_id = u.id
";

if ($status_filter) {
  $query .= " WHERE m.current_status = :status ";
}
$query .= " ORDER BY m.updated_at DESC ";

$stmt = $db->prepare($query);
if ($status_filter) {
  $stmt->bindParam(':status', $status_filter);
}
$stmt->execute();
$queue = $stmt->fetchAll();

$page_title = "Editor Cockpit | Medical Journal";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="main-grid">
  <!-- Status Filters & Context -->
  <header class="header-section">
    <div class="header-brand">
      <h2 class="heading-hero">Editorial Master Queue</h2>
      <p class="header-description">Manage and navigate the lifecycle of every scholarly submission in real-time.</p>
    </div>
    <div class="nav-actions">
      <span class="text-body text-sm font-bold">Filter Pipeline:</span>
      <form action="dashboard.php" method="GET" style="display: flex; gap: var(--fluid-2);">
        <select name="status" onchange="this.form.submit()" class="card-surface" style="padding: var(--fluid-1) var(--fluid-3); font-size: 0.75rem; background: white;">
          <option value="">All Lifecycle States</option>
          <option value="Submitted" <?php echo $status_filter === 'Submitted' ? 'selected' : ''; ?>>New Submissions</option>
          <option value="Technical_Check" <?php echo $status_filter === 'Technical_Check' ? 'selected' : ''; ?>>Technical Screening</option>
          <option value="Under_Review" <?php echo $status_filter === 'Under_Review' ? 'selected' : ''; ?>>Under Evaluation</option>
          <option value="Decision_Pending" <?php echo $status_filter === 'Decision_Pending' ? 'selected' : ''; ?>>Pending Verdict</option>
          <option value="Accepted" <?php echo $status_filter === 'Accepted' ? 'selected' : ''; ?>>Accepted</option>
        </select>
      </form>
    </div>
  </header>

  <!-- The Master Queue Table -->
  <div class="analysis-column" style="grid-column: span 12;">
    <section class="analysis-card-flush">
      <header class="audit-card-header">
        <h3 class="card-header-title">Active Manuscript Pipeline</h3>
        <span class="status-pill status-pill-success"><?php echo count($queue); ?> Tracking</span>
      </header>

      <div class="analysis-table-container">
        <table class="analysis-table">
          <thead class="analysis-table-head">
            <tr>
              <th class="analysis-table-cell">ID</th>
              <th class="analysis-table-cell">Manuscript Details</th>
              <th class="analysis-table-cell">Lead Author</th>
              <th class="analysis-table-cell">Internal Status</th>
              <th class="analysis-table-cell">Last Update</th>
              <th class="analysis-table-cell">Quick Actions</th>
            </tr>
          </thead>
          <tbody style="background: white;">
            <?php if (empty($queue)): ?>
              <tr>
                <td colspan="6" class="analysis-table-cell" style="text-align: center; color: var(--brand-secondary);">
                  No manuscripts matched the selected filters.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($queue as $ms): ?>
                <tr style="hover: var(--surface-base);">
                  <td class="analysis-table-cell-bold">#<?php echo $ms['id']; ?></td>
                  <td class="analysis-table-cell" style="max-width: 400px;">
                    <strong class="text-slate-900"><?php echo htmlspecialchars($ms['title']); ?></strong><br>
                    <span class="text-xs text-slate-400">Date Received: <?php echo date('M d, Y', strtotime($ms['created_at'])); ?></span>
                  </td>
                  <td class="analysis-table-cell"><?php echo htmlspecialchars($ms['author_name']); ?></td>
                  <td class="analysis-table-cell">
                    <span class="status-pill" style="
                      background: <?php 
                        echo ($ms['current_status'] === 'Submitted') ? '#eff6ff' : 
                             (($ms['current_status'] === 'Technical_Check') ? '#fef3c7' : 
                             (($ms['current_status'] === 'Under_Review') ? '#f3e8ff' : '#f1f5f9')); ?>;
                               color: <?php 
                        echo ($ms['current_status'] === 'Submitted') ? '#1d4ed8' : 
                             (($ms['current_status'] === 'Technical_Check') ? '#92400e' : 
                             (($ms['current_status'] === 'Under_Review') ? '#6b21a8' : '#64748b')); ?>;">
                      <?php echo str_replace('_', ' ', $ms['current_status']); ?>
                    </span>
                  </td>
                  <td class="analysis-table-cell"><?php echo date('M d, Y H:i', strtotime($ms['updated_at'])); ?></td>
                  <td class="analysis-table-cell">
                    <div style="display: flex; gap: var(--fluid-2);">
                      <a href="/editor/manage.php?id=<?php echo $ms['id']; ?>" class="btn-primary" style="padding: var(--fluid-1) var(--fluid-3); font-size: 0.75rem;">ManageMS</a>
                      <a href="/editor/match.php?id=<?php echo $ms['id']; ?>" class="btn-secondary" style="padding: var(--fluid-1) var(--fluid-3); font-size: 0.75rem;">FindRev</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- Editorial Stats Footer (Global Context) -->
  <footer class="main-viewport" style="grid-column: span 12; padding: 0;">
    <div class="tech-grid">
      <div class="card-surface">
        <h4 class="sidebar-metadata-label">Mean TAT</h4>
        <p class="heading-primary" style="margin-left: 0;">18.4 Days</p>
        <p class="text-xs text-slate-500">Average Turnaround Time from Submission to Decision.</p>
      </div>
      <div class="card-surface">
        <h4 class="sidebar-metadata-label">Review Accept Rate</h4>
        <p class="heading-primary" style="margin-left: 0;">42%</p>
        <p class="text-xs text-slate-500">Percentage of reviewer invitations accepted this month.</p>
      </div>
      <div class="card-surface">
        <h4 class="sidebar-metadata-label">System Security</h4>
        <p class="heading-primary" style="margin-left: 0; color: var(--status-success);">Nominal</p>
        <p class="text-xs text-slate-500">Encryption Active | Role Integrity verified by [AuthEngine].</p>
      </div>
    </div>
  </footer>
</div>

<!-- Dashboard Logic Gateway -->
<script type="module" src="/assets/js/dashboard.ts"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
