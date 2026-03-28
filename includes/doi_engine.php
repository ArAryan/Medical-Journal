<?php
/**
 * MEDICAL JOURNAL: DOI MINTING ENGINE (SIMULATED CROSSREF)
 * Scalable article identification system for scholarly indexing.
 */

class DoiEngine {
  private $db;
  private $prefix = '10.mj'; // Medical Journal Internal Prefix

  public function __construct($db_connection) {
    $this->db = $db_connection;
  }

  /**
   * Mint a New Digital Object Identifier
   */
  public function mint($ms_id) {
    if (!$ms_id) return null;

    $stmt = $this->db->prepare("SELECT doi FROM manuscripts WHERE id = ?");
    $stmt->execute([$ms_id]);
    $ms = $stmt->fetch();

    if ($ms && !empty($ms['doi'])) {
      return $ms['doi']; // Already exists
    }

    // High-Entropy Suffix Generation
    $suffix = strtoupper(substr(md5($ms_id . time()), 0, 10));
    $doi = $this->prefix . '/' . $suffix;

    try {
      $stmt_u = $this->db->prepare("UPDATE manuscripts SET doi = ?, updated_at = NOW() WHERE id = ?");
      $stmt_u->execute([$doi, $ms_id]);
      
      // Audit Trace
      $stmt_a = $this->db->prepare("
        INSERT INTO audit_trail (action, manuscript_id, metadata) 
        VALUES ('DOI Assigned', ?, ?)
      ");
      $stmt_a->execute([$ms_id, json_encode(['doi' => $doi, 'stamp' => time()])]);

      return $doi;
    } catch (Exception $e) {
      error_log("DOI Minting Error: " . $e->getMessage());
      return null;
    }
  }

  /**
   * Crossref XML Submission Metadata Mapping (Simulation)
   */
  public function getCrossrefMetadata($ms_id) {
    $stmt = $this->db->prepare("
      SELECT m.*, u.name as author_name 
      FROM manuscripts m 
      JOIN users u ON m.author_id = u.id 
      WHERE m.id = ?
    ");
    $stmt->execute([$ms_id]);
    $ms = $stmt->fetch();

    if (!$ms) return null;

    // Simulated Crossref XML Payload
    return [
      'doi' => $ms['doi'],
      'timestamp' => date('YmdHis'),
      'depositor' => 'Medical Journal Engineering',
      'email' => 'tech@medicaljournal.com',
      'article_title' => $ms['title'],
      'author' => $ms['author_name']
    ];
  }
}
?>
