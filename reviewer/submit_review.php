<?php
/**
 * MEDICAL JOURNAL: PEER REVIEW EVALUATION TOOL
 * Structured Feedback Interface for Peer Reviewers.
 */
require_once __DIR__ . '/../includes/auth.php';
Auth::requireRole('Reviewer');

require_once __DIR__ . '/../config/db.php';
$db = get_db_connection();

$review_id = isset($_GET['id']) ? $_GET['id'] : null;

// Fetch Manuscript Context for Reviewer
$stmt = $db->prepare("
  SELECT m.title, m.abstract, r.is_completed
  FROM reviews r 
  JOIN manuscripts m ON r.manuscript_id = m.id 
  WHERE r.id = ? AND r.reviewer_id = ?
");
$stmt->execute([$review_id, $_SESSION['user_id']]);
$context = $stmt->fetch();

if (!$context || $context['is_completed']) {
  header("Location: /reviewer/dashboard.php?error=access");
  exit();
}

// Handle Evaluation Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
  $stmt_u = $db->prepare("
    UPDATE reviews 
    SET score_originality = ?, score_methodology = ?, score_clarity = ?, 
        comments_to_author = ?, comments_to_editor = ?, is_completed = 1 
    WHERE id = ?
  ");
  $stmt_u->execute([
    $_POST['originality'], $_POST['methodology'], $_POST['clarity'],
    $_POST['comments_author'], $_POST['comments_editor'], $review_id
  ]);

  header("Location: /reviewer/dashboard.php?success=finalized");
  exit();
}

$page_title = "Peer Evaluation | Medical Journal";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="main-grid">
  <!-- Content Header -->
  <header class="header-section">
    <div class="header-brand">
      <h2 class="heading-hero">Peer Evaluation Matrix</h2>
      <p class="header-description">Scientific validation protocol. Please provide structured feedback on the manuscript below.</p>
    </div>
  </header>

  <!-- Manuscript Context (Reference) -->
  <div class="analysis-column">
    <section class="card-surface" style="margin-bottom: var(--fluid-8); border-left: 5px solid var(--brand-primary);">
      <h3 class="heading-section text-sm font-bold uppercase tracking-widest" style="color: var(--brand-primary);">Reference Context</h3>
      <h4 class="heading-section mt-2" style="font-size: 1.25rem;"><?php echo htmlspecialchars($context['title']); ?></h4>
      <p class="text-body text-xs" style="font-style: italic; opacity: 0.8;"><?php echo htmlspecialchars($context['abstract']); ?></p>
    </section>

    <!-- Structured Review Form -->
    <form method="POST" class="section-grid">
      <input type="hidden" name="review_id" value="<?php echo $review_id; ?>">
      
      <!-- Scoring Matrix -->
      <section class="card-surface">
        <h3 class="heading-section">1. Scoring Matrix (1-5)</h3>
        <p class="text-body text-xs mb-6">1 = Low Quality | 5 = Exceptional Engineering/Science</p>
        
        <div class="tech-grid" style="gap: var(--fluid-4);">
          <div class="form-group">
            <label class="text-body text-sm font-bold block mb-2">Originality</label>
            <select name="originality" class="card-surface p-2 w-full" style="background: white;" required>
              <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option>
            </select>
          </div>
          <div class="form-group">
            <label class="text-body text-sm font-bold block mb-2">Scientific Methodology</label>
            <select name="methodology" class="card-surface p-2 w-full" style="background: white;" required>
              <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option>
            </select>
          </div>
          <div class="form-group">
            <label class="text-body text-sm font-bold block mb-2">Clarity & Presentation</label>
            <select name="clarity" class="card-surface p-2 w-full" style="background: white;" required>
              <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option>
            </select>
          </div>
        </div>
      </section>

      <!-- Qualitative Feedback -->
      <section class="card-surface">
        <h3 class="heading-section">2. Qualitative Narrative</h3>
        
        <div class="form-group mb-6">
          <label class="text-body text-sm font-bold block mb-2">Detailed Comments to Authors (Shared)</label>
          <textarea name="comments_author" class="card-surface w-full p-4" rows="10" required placeholder="Outline strengths, weaknesses, and required technical revisions..."></textarea>
        </div>

        <div class="form-group">
          <label class="text-body text-sm font-bold block mb-2">Confidential Comments to Editor (Siloed)</label>
          <textarea name="comments_editor" class="card-surface w-full p-4" rows="6" placeholder="Provide internal context or specific concerns regarding clinical ethics..."></textarea>
        </div>
      </section>

      <!-- Action Footer -->
      <div class="nav-actions" style="margin-top: var(--fluid-6); justify-content: flex-end;">
        <button type="submit" name="submit_review" class="btn-primary" style="background: var(--status-audit); border-color: var(--status-audit);">Submit Clinical Evaluation</button>
      </div>
    </form>
  </div>

  <!-- Perspective Sidebar -->
  <aside class="sidebar-column">
    <div class="card-surface">
      <h3 class="heading-section text-sm uppercase tracking-widest">Reviewer Metadata</h3>
      <div class="section-grid">
        <div class="sidebar-card-header">
          <span class="sidebar-metadata-label">System Tier</span>
          <span class="sidebar-metadata-value" style="color: var(--status-success);">Active Validation</span>
        </div>
        <div class="sidebar-card-header">
          <span class="sidebar-metadata-label">Anonymity</span>
          <span class="sidebar-metadata-value">Double Blind</span>
        </div>
      </div>
      <hr style="margin: var(--fluid-6) 0; border: 0.5px solid #f1f5f9;">
      <p class="text-body text-xs" style="font-style: italic;">Scientific validation protects the integrity of the medical literature.</p>
    </div>
  </aside>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
