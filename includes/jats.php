<?php
/**
 * MEDICAL JOURNAL: JATS XML INDEXING ENGINE
 * Automated NLM-compliant metadata generation for PubMed/PMC.
 */

class JatsEngine {
  private $db;

  public function __construct($db_connection) {
    $this->db = $db_connection;
  }

  /**
   * Generate Full JATS XML for a Manuscript
   */
  public function generate($ms_id) {
    $ms = $this->fetchManuscript($ms_id);
    if (!$ms) return null;

    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><article xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:mml="http://www.w3.org/1998/Math/MathML" article-type="original-research"></article>');
    
    // 1. Journal Metadata
    $front = $xml->addChild('front');
    $jMeta = $front->addChild('journal-meta');
    $jMeta->addChild('journal-id', 'MedJournAlp')->addAttribute('journal-id-type', 'nlm-ta');
    $jMeta->addChild('journal-title-group')->addChild('journal-title', 'Medical Journal Alpha');

    // 2. Article Metadata
    $aMeta = $front->addChild('article-meta');
    $aMeta->addChild('article-id', 'doi:' . ($ms['doi'] ?? 'pending'))->addAttribute('pub-id-type', 'doi');
    
    $titleGroup = $aMeta->addChild('title-group');
    $titleGroup->addChild('article-title', htmlspecialchars($ms['title']));

    // 3. Author Group
    $contribGroup = $aMeta->addChild('contrib-group');
    $contrib = $contribGroup->addChild('contrib');
    $contrib->addAttribute('contrib-type', 'author');
    $name = $contrib->addChild('name');
    $name->addChild('surname', $this->parseSurname($ms['author_name']));
    $name->addChild('given-names', $this->parseGivenName($ms['author_name']));

    // 4. Abstract
    $abstract = $aMeta->addChild('abstract');
    $abstract->addChild('p', htmlspecialchars($ms['abstract']));

    // 5. Body Content (Simplified for Alpha)
    $body = $xml->addChild('body');
    if ($ms['content']) {
      $body->addChild('p', htmlspecialchars($ms['content']));
    }

    // Format output
    $dom = new DOMDocument("1.0");
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());
    
    return $dom->saveXML();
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

  private function parseSurname($fullName) {
    $parts = explode(' ', $fullName);
    return end($parts);
  }

  private function parseGivenName($fullName) {
    $parts = explode(' ', $fullName);
    array_pop($parts);
    return implode(' ', $parts);
  }
}
?>
