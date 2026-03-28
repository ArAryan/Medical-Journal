<?php
/**
 * MEDICAL JOURNAL: SUBMISSION HANDLER (API)
 * Manages Manuscript Data Intake, File Storage, and Status Transitions.
 */
require_once __DIR__ . '/../includes/auth.php';
Auth::requireRole('Author');

require_once __DIR__ . '/../config/db.php';
$db = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_final'])) {
  $title = $_POST['title'];
  $abstract = $_POST['abstract'];
  $author_id = $_SESSION['user_id'];
  
  try {
    $db->beginTransaction();

    // 1. Initial Manuscript Entry
    $stmt = $db->prepare("
      INSERT INTO manuscripts (author_id, title, abstract, current_status) 
      VALUES (?, ?, ?, 'Submitted')
    ");
    $stmt->execute([$author_id, $title, $abstract]);
    $ms_id = $db->lastInsertId();

    // 2. Manuscript File Upload (Secure Handling)
    if (isset($_FILES['manuscript_file']) && $_FILES['manuscript_file']['error'] === UPLOAD_ERR_OK) {
      $upload_dir = __DIR__ . '/../uploads/manuscripts/';
      if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
      }
      
      $file_ext = pathinfo($_FILES['manuscript_file']['name'], PATHINFO_EXTENSION);
      $new_filename = 'MS_' . $ms_id . '_V1.' . $file_ext;
      $dest_path = $upload_dir . $new_filename;
      
      if (move_uploaded_file($_FILES['manuscript_file']['tmp_name'], $dest_path)) {
        $stmt_v = $db->prepare("
          INSERT INTO manuscript_versions (manuscript_id, version_number, file_path, file_type) 
          VALUES (?, 1, ?, 'Manuscript')
        ");
        $stmt_v->execute([$ms_id, $new_filename]);
      }
    }

    // 3. Audit Trail
    $stmt_a = $db->prepare("
      INSERT INTO audit_trail (user_id, action, manuscript_id) 
      VALUES (?, 'Manuscript Submitted', ?)
    ");
    $stmt_a->execute([$author_id, $ms_id]);

    $db->commit();
    header("Location: /author/dashboard.php?success=submitted");
    exit();

  } catch (Exception $e) {
    $db->rollBack();
    error_log("Submission Error: " . $e->getMessage());
    header("Location: /author/submit.php?error=failed");
    exit();
  }
}
?>
