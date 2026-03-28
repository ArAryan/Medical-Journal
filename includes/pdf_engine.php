<?php
/**
 * MEDICAL JOURNAL: PDF GENERATION ENGINE
 * Article formatting and distribution for published manuscripts.
 */

class PdfEngine {
  private $db;

  public function __construct($db_connection) {
    $this->db = $db_connection;
  }

  /**
   * Render Manuscript to Professional PDF (DOMPDF Architecture)
   */
  public function render($ms_id) {
    $ms = $this->fetchManuscript($ms_id);
    if (!$ms) return null;

    $html = $this->generateHtmlTemplate($ms);
    
    // In production, this would use:
    // $dompdf = new Dompdf\Dompdf();
    // $dompdf->loadHtml($html);
    // $dompdf->render();
    // return $dompdf->output();

    return $html; // Return HTML for preview in Alpha
  }

  /**
   * Clean Clinical PDF Template (Self-Contained Styles)
   */
  private function generateHtmlTemplate($ms) {
    ob_start();
    ?>
    <html>
    <head>
      <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; line-height: 1.6; color: #1a202c; padding: 40px; }
        .article-header { border-bottom: 2px solid #4f46e5; padding-bottom: 20px; margin-bottom: 30px; }
        .journal-title { text-transform: uppercase; font-weight: 900; color: #4f46e5; font-size: 10px; letter-spacing: 2px; }
        .doi { color: #718096; font-size: 10px; margin-top: 5px; }
        .title { font-size: 24px; font-weight: 800; color: #111827; line-height: 1.2; margin-top: 15px; }
        .author { font-weight: 700; color: #2d3748; margin-top: 10px; font-size: 14px; }
        .abstract-box { background: #f7fafc; padding: 20px; border-radius: 8px; margin: 30px 0; }
        .abstract-title { font-weight: 900; text-transform: uppercase; font-size: 10px; color: #4a5568; margin-bottom: 10px; }
        .content { font-size: 12px; text-align: justify; }
        .watermark { position: fixed; top: 45%; left: 10%; transform: rotate(-45deg); font-size: 80px; opacity: 0.1; color: #4a5568; z-index: -1; }
      </style>
    </head>
    <body>
      <div class="watermark">ACCEPTED VERSION</div>
      <div class="article-header">
        <div class="journal-title">Medical Journal Alpha | Engineering & Innovation</div>
        <div class="doi">DOI: <?php echo htmlspecialchars($ms['doi'] ?? 'pending'); ?></div>
        <div class="title"><?php echo htmlspecialchars($ms['title']); ?></div>
        <div class="author">Lead Investigator: <?php echo htmlspecialchars($ms['author_name']); ?></div>
      </div>
      <div class="abstract-box">
        <div class="abstract-title">Abstract</div>
        <div class="content"><?php echo htmlspecialchars($ms['abstract']); ?></div>
      </div>
      <div class="content"><?php echo nl2br(htmlspecialchars($ms['content'] ?? 'Manuscript proof pending layout finalization.')); ?></div>
    </body>
    </html>
    <?php
    return ob_get_clean();
  }

  private function fetchManuscript($id) {
    $stmt = $this->db->prepare("
      SELECT m.*, u.name as author_name 
      FROM manuscripts m 
      JOIN users u ON m.author_id = u.id 
      WHERE m.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
  }
}
?>
