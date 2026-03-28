<?php
/**
 * MEDICAL JOURNAL: AUTOMATED NOTIFICATION SERVICE
 * Clinical alerting system for peer review and editorial status updates.
 */

class NotificationService {
  private $db;

  public function __construct($db_connection) {
    $this->db = $db_connection;
  }

  /**
   * Unified Pulse Trigger for Status Changes
   */
  public function trigger($ms_id, $event_type) {
    $ms = $this->fetchManuscript($ms_id);
    if (!$ms) return false;

    $template = $this->getTemplate($event_type, $ms);
    if (!$template) return false;

    // In production, this would use PHPMailer or Amazon SES
    // Placeholder using PHP mail() for Alpha
    return $this->send($ms['author_email'], $template['subject'], $template['body']);
  }

  /**
   * Notification Templates (Clinical Tone)
   */
  private function getTemplate($type, $ms) {
    switch ($type) {
      case 'SUBMITTED':
        return [
          'subject' => "Manuscript Received: " . $ms['title'],
          'body' => "Dear Dr. " . $ms['author_name'] . ",\n\nWe have successfully received your manuscript. It is now in 'Technical Check'.\n\nBest,\nEditorial Office"
        ];
      case 'REVIEW_INVITE':
        return [
          'subject' => "Peer Review Invitation: " . $ms['title'],
          'body' => "You have been invited to evaluate a new clinical study. Please login to your dashboard to accept or decline."
        ];
      case 'DECISION':
        return [
          'subject' => "Editorial Decision for: " . $ms['title'],
          'body' => "A decision has been reached regarding your submission. Please check the 'Review' section for details."
        ];
      default:
        return null;
    }
  }

  private function send($to, $subject, $body) {
    $headers = "From: no-reply@medicaljournal.com\r\n" .
               "Reply-To: editorial@medicaljournal.com\r\n" .
               "X-Mailer: MedicalJournal/1.0";
    
    // Log the communication as a notification trace
    $stmt = $this->db->prepare("
      INSERT INTO audit_trail (action, metadata) 
      VALUES ('Email Sent', ?)
    ");
    $stmt->execute([json_encode(['to' => $to, 'subject' => $subject])]);

    // return mail($to, $subject, $body, $headers); // Disabled for local development
    return true; 
  }

  private function fetchManuscript($id) {
    $stmt = $this->db->prepare("
      SELECT m.*, u.name as author_name, u.email as author_email 
      FROM manuscripts m 
      JOIN users u ON m.author_id = u.id 
      WHERE m.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
  }
}
?>
