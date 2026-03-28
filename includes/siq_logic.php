<?php
/**
 * MEDICAL JOURNAL: SIQ™ (SCHOLARLY IMPACT QUOTIENT) ALGORITHM
 * Community-driven impact scoring weighted by verified clinician credentials.
 */

class SiqScore {
  private $db;

  // Multiplier mapping based on user expertise/verification
  private $weights = [
    'General' => 1.0,
    'Verified' => 1.2,
    'Resident' => 1.5,
    'Fellow' => 1.8,
    'MD' => 2.0,
    'PhD' => 2.0,
    'Professor' => 2.5
  ];

  public function __construct($db_connection) {
    $this->db = $db_connection;
  }

  /**
   * Calculate Aggregated SIQ Score for a Manuscript
   * Formula: Score = sum(Vote * Weight) / sum(Weights)
   */
  public function calculate($ms_id) {
    if (!$ms_id) return 0;

    $stmt = $this->db->prepare("
      SELECT v.score, u.role_id, u.is_verified, s.specialty_name 
      FROM siq_votes v 
      JOIN users u ON v.user_id = u.id 
      LEFT JOIN specialties s ON u.specialty_id = s.id
      WHERE v.manuscript_id = ?
    ");
    $stmt->execute([$ms_id]);
    $votes = $stmt->fetchAll();

    if (empty($votes)) return 0;

    $totalWeightedScore = 0;
    $totalWeight = 0;

    foreach ($votes as $vote) {
      $weight = $this->determineWeight($vote);
      $totalWeightedScore += ($vote['score'] * $weight);
      $totalWeight += $weight;
    }

    return round($totalWeightedScore / $totalWeight, 2);
  }

  /**
   * Dynamic Weight Attribution Logic
   */
  private function determineWeight($v) {
    // Basic credential weighting
    if ($v['is_verified']) {
      return $this->weights['Verified'];
    }
    
    // Future expansion: Multi-credential logic from user profile
    return $this->weights['General'];
  }
}
?>
