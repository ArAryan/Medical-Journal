<?php
/**
 * MEDICAL JOURNAL: MANUSCRIPT SUBMISSION WIZARD
 * Multi-Step UI for Author Data Intake and File Protocol.
 */
require_once __DIR__ . '/../includes/auth.php';
Auth::requireRole('Author');

$page_title = "New Submission | Medical Journal";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="main-grid">
  <!-- Content Header -->
  <header class="header-section">
    <div class="header-brand">
      <h2 class="heading-hero">Submission Wizard</h2>
      <p class="header-description">Scientific manuscript intake protocol. Follow the steps below to finalize your contribution.</p>
    </div>
  </header>

  <!-- Step Progress Tracker -->
  <div class="analysis-column" style="grid-column: span 12; margin-bottom: var(--fluid-8);">
    <div class="tech-grid" style="gap: 0; background: white; border-radius: var(--radius-large); border: 1px solid #f1f5f9; overflow: hidden;">
      <div class="step-node active" id="step-node-1" style="padding: var(--fluid-4); text-align: center; border-right: 1px solid #f1f5f9; background: var(--surface-accent);">
        <p class="text-body text-xs font-bold" style="color: var(--brand-primary);">STEP 1</p>
        <p class="text-body text-sm font-bold">Metadata</p>
      </div>
      <div class="step-node" id="step-node-2" style="padding: var(--fluid-4); text-align: center; border-right: 1px solid #f1f5f9; color: var(--brand-secondary);">
        <p class="text-body text-xs font-bold">STEP 2</p>
        <p class="text-body text-sm font-bold">Files</p>
      </div>
      <div class="step-node" id="step-node-3" style="padding: var(--fluid-4); text-align: center; border-right: 1px solid #f1f5f9; color: var(--brand-secondary);">
        <p class="text-body text-xs font-bold">STEP 3</p>
        <p class="text-body text-sm font-bold">Authors</p>
      </div>
      <div class="step-node" id="step-node-4" style="padding: var(--fluid-4); text-align: center; color: var(--brand-secondary);">
        <p class="text-body text-xs font-bold">STEP 4</p>
        <p class="text-body text-sm font-bold">Review & Sign</p>
      </div>
    </div>
  </div>

  <!-- Wizard Content Silos -->
  <div class="analysis-column">
    <form id="submission-wizard" method="POST" enctype="multipart/form-data" class="section-grid">
      
      <!-- Step 1: Core Metadata -->
      <section class="card-surface wizard-step" id="step-1">
        <h3 class="heading-section">1. Core Metadata</h3>
        <p class="text-body text-sm mb-6">Enter the title and abstract of your manuscript. Ensure no identifying author information is included.</p>
        
        <div class="form-group" style="margin-bottom: var(--fluid-4);">
          <label class="text-body text-sm font-bold" style="display: block; margin-bottom: var(--fluid-2);">Manuscript Title</label>
          <input type="text" name="title" class="card-surface" style="width: 100%; border: 1px solid #e2e8f0;" required placeholder="Enter the full title of your research...">
        </div>

        <div class="form-group">
          <label class="text-body text-sm font-bold" style="display: block; margin-bottom: var(--fluid-2);">Abstract</label>
          <textarea name="abstract" class="card-surface" rows="8" style="width: 100%; border: 1px solid #e2e8f0;" required placeholder="Maximum 300 words..."></textarea>
        </div>

        <div class="nav-actions" style="margin-top: var(--fluid-6); justify-content: flex-end;">
          <button type="button" class="btn-primary" onclick="nextStep(2)">Proceed to File Upload</button>
        </div>
      </section>

      <!-- Step 2: Scientific Files -->
      <section class="card-surface wizard-step hidden" id="step-2" style="display: none;">
        <h3 class="heading-section">2. Submission Protocol</h3>
        <p class="text-body text-sm mb-6">Upload the manuscript file (Word/PDF) and any high-resolution medical figures.</p>
        
        <div class="form-group" style="margin-bottom: var(--fluid-4);">
          <label class="text-body text-sm font-bold" style="display: block; margin-bottom: var(--fluid-2);">Main Manuscript (Anonymized)</label>
          <div class="card-surface" style="border: 2px dashed #e2e8f0; text-align: center; padding: var(--fluid-8);">
            <p class="text-body text-xs mb-2">Drag and drop or click to browse</p>
            <input type="file" name="manuscript_file" required style="display: block; margin: 0 auto;">
          </div>
        </div>

        <div class="form-group">
          <label class="text-body text-sm font-bold" style="display: block; margin-bottom: var(--fluid-2);">Supplemental Figures</label>
          <input type="file" name="figures[]" multiple class="btn-secondary" style="width: 100%;">
        </div>

        <div class="nav-actions" style="margin-top: var(--fluid-6); justify-content: space-between;">
          <button type="button" class="btn-secondary" onclick="nextStep(1)">Back</button>
          <button type="button" class="btn-primary" onclick="nextStep(3)">Add Co-Authors</button>
        </div>
      </section>

      <!-- Step 3: Author Affiliations -->
      <section class="card-surface wizard-step hidden" id="step-3" style="display: none;">
        <h3 class="heading-section">3. Collaborators & Affiliations</h3>
        <p class="text-body text-sm mb-6">Specify all contributing authors and their institutional affiliations.</p>
        
        <div id="author-list" class="section-grid">
          <div class="card-surface" style="padding: var(--fluid-4); background: var(--surface-accent);">
            <p class="text-body text-sm font-bold"><?php echo $_SESSION['user_name']; ?> (Corresponding)</p>
            <p class="text-body text-xs">Primary System Profile</p>
          </div>
        </div>

        <button type="button" class="btn-secondary" style="margin-top: var(--fluid-4); border-style: dashed;">+ Add Collaborator</button>

        <div class="nav-actions" style="margin-top: var(--fluid-6); justify-content: space-between;">
          <button type="button" class="btn-secondary" onclick="nextStep(2)">Back</button>
          <button type="button" class="btn-primary" onclick="nextStep(4)">Review & Finalize</button>
        </div>
      </section>

      <!-- Step 4: Final Declaration -->
      <section class="card-surface wizard-step hidden" id="step-4" style="display: none;">
        <h3 class="heading-section">4. Submission Declaration</h3>
        <p class="text-body text-sm mb-6">Please verify all information and sign the clinical declarations.</p>
        
        <div class="section-grid" style="background: var(--surface-accent); padding: var(--fluid-4); border-radius: var(--radius-base);">
          <div class="analysis-list-item">
            <input type="checkbox" required>
            <p class="text-body text-xs">I confirm that all research involves primary scientific investigation and complies with ethical standards.</p>
          </div>
          <div class="analysis-list-item">
            <input type="checkbox" required>
            <p class="text-body text-xs">I confirm that all authors have approved the final manuscript and have no undisclosed conflicts of interest.</p>
          </div>
        </div>

        <div class="nav-actions" style="margin-top: var(--fluid-6); justify-content: space-between;">
          <button type="button" class="btn-secondary" onclick="nextStep(3)">Back</button>
          <button type="submit" name="submit_final" class="btn-primary" style="background: var(--status-success); border-color: var(--status-success);">Authorize Final Submission</button>
        </div>
      </section>

    </form>
  </div>

  <!-- Sidebar Component -->
  <aside class="sidebar-column">
    <div class="card-surface">
      <h3 class="heading-section text-sm uppercase tracking-widest">Submission Help</h3>
      <ul class="analysis-list">
        <li class="analysis-list-item">
          <span class="badge-primary badge-base">TIP</span>
          <p class="text-body text-xs">Use a standard nomenclature for figures (e.g., Figure_1.jpg).</p>
        </li>
        <li class="analysis-list-item">
          <span class="badge-secondary badge-base">JATS</span>
          <p class="text-body text-xs">A clinical-grade XML will be auto-generated for PubMed indexing on acceptance.</p>
        </li>
      </ul>
    </div>
  </aside>
</div>

<!-- Frontend Logic Gateway -->
<script type="module" src="/assets/js/submission.ts"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

