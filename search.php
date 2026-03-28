<?php
/**
 * MEDICAL JOURNAL: THE DISCOVERY ENGINE
 * High-Performance Weighted Search Using MySQL FULLTEXT relevance.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';
$db = get_db_connection();

$query_param = isset($_GET['q']) ? $_GET['q'] : '';
$results = [];

if ($query_param) {
  // 1. Primary Weighted Search Logic: Title (3x), Abstract (1x)
  $stmt = $db->prepare("
    SELECT m.id, m.title, m.abstract, m.doi, u.name as author_name, m.created_at,
    (MATCH(m.title) AGAINST (:q IN BOOLEAN MODE) * 3) + 
    (MATCH(m.abstract) AGAINST (:q IN BOOLEAN MODE) * 1.5) AS relevance
    FROM manuscripts m 
    JOIN users u ON m.author_id = u.id
    WHERE MATCH(m.title, m.abstract, m.content) AGAINST (:q IN BOOLEAN MODE)
    AND m.current_status = 'Published'
    ORDER BY relevance DESC
  ");
  $stmt->execute([':q' => $query_param]);
  $results = $stmt->fetchAll();

  // 2. Secondary Phonetic Logic (Metaphone) if Primary is empty
  if (empty($results)) {
    $searchTermMetaphone = metaphone($query_param);
    
    // We fetch all published manuscripts and check metaphone similarity (Simulated indexing)
    $stmt_p = $db->prepare("SELECT id, title, abstract FROM manuscripts WHERE current_status = 'Published'");
    $stmt_p->execute();
    $allMs = $stmt_p->fetchAll();
    
    foreach ($allMs as $m) {
      $titleWords = explode(' ', $m['title']);
      foreach ($titleWords as $word) {
        if (metaphone($word) === $searchTermMetaphone) {
          $suggestions[] = $m;
          break;
        }
      }
    }
  }
}


$page_title = "Discover Research | Medical Journal Archive";
require_once __DIR__ . '/includes/header.php';
?>

<div class="main-grid">
  <!-- Discovery Header -->
  <header class="header-section">
    <div class="header-brand">
      <h2 class="heading-hero">Library of Discovery</h2>
      <p class="header-description">Search across clinical-grade scientific investigation and findings.</p>
    </div>
  </header>

  <!-- Search Input Module -->
  <div class="analysis-column" style="grid-column: span 12; margin-bottom: var(--fluid-8);">
    <form action="search.php" method="GET" class="card-surface" style="display: flex; gap: var(--fluid-4); align-items: center; border-color: var(--brand-primary); padding: var(--fluid-4);">
      <div style="flex: 1; position: relative;">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon-small" fill="none" viewBox="0 0 24 24" stroke="var(--brand-secondary)" style="position: absolute; left: 1rem; top: 0.75rem;">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" name="q" value="<?php echo htmlspecialchars($query_param); ?>" class="card-surface" style="width: 100%; border: none; background: transparent; padding: var(--fluid-2) var(--fluid-4) var(--fluid-2) 3rem; font-size: 1.25rem;" placeholder="Search by clinical keywords or specialty..." required>
      </div>
      <button type="submit" class="btn-primary" style="padding: var(--fluid-2) var(--fluid-8);">Explore Engine</button>
    </form>
  </div>

  <!-- Search Results Output -->
  <div class="analysis-column">
    <div class="section-grid">
      <?php if (!$query_param): ?>
        <p class="text-body" style="text-align: center; padding: var(--fluid-10);">Enter clinical keywords to begin your discovery.</p>
      <?php elseif (empty($results)): ?>
        <p class="text-body" style="text-align: center; padding: var(--fluid-10);">No published research matched your clinical criteria.</p>
      <?php else: ?>
        <p class="text-body text-sm font-bold" style="color: var(--brand-primary);"><?php echo count($results); ?> Specialized Findings Found</p>
        <?php foreach ($results as $res): ?>
          <article class="card-surface">
            <h3 class="heading-section" style="font-size: 1.25rem;"><?php echo htmlspecialchars($res['title']); ?></h3>
            <p class="text-body text-sm mb-4"><?php echo substr(htmlspecialchars($res['abstract']), 0, 300); ?>...</p>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <p class="text-body text-xs font-bold"><?php echo htmlspecialchars($res['author_name']); ?></p>
                <p class="text-body text-xs" style="color: var(--brand-secondary);">DOI: <?php echo $res['doi']; ?> | <?php echo date('M Y', strtotime($res['created_at'])); ?></p>
              </div>
              <a href="/view_article.php?id=<?php echo $res['id']; ?>" class="btn-secondary" style="font-size: 0.75rem; padding: var(--fluid-1) var(--fluid-3);">Full Manuscript</a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Faceted Filters (Sidebar) -->
  <aside class="sidebar-column">
    <div class="card-surface">
      <h3 class="heading-section text-sm uppercase tracking-widest">Faceted Filters</h3>
      <div style="display: flex; flex-direction: column; gap: var(--fluid-3);">
        <div>
          <h4 class="text-body text-xs font-bold mb-2">Subject Specialty</h4>
          <label class="text-body text-xs" style="display: block; opacity: 0.7;"><input type="checkbox" disabled> Cardiology</label>
          <label class="text-body text-xs" style="display: block; opacity: 0.7;"><input type="checkbox" disabled> Oncology</label>
        </div>
        <hr style="border: 0.5px solid #f1f5f9; margin: var(--fluid-2) 0;">
        <div>
          <h4 class="text-body text-xs font-bold mb-2">Scientific Timing</h4>
          <label class="text-body text-xs" style="display: block; opacity: 0.8;"><input type="radio" name="time" checked> Last 12 Months</label>
          <label class="text-body text-xs" style="display: block; opacity: 0.4;"><input type="radio" name="time"> All History</label>
        </div>
      </div>
    </div>
  </aside>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
