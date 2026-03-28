<?php
/**
 * MEDICAL JOURNAL: CLINICAL DATA SANITIZER
 * Unified logic to prevent XSS (Cross-Site Scripting) and SQL Injection precursors.
 */

class Sanitizer {
  /**
   * Basic Metadata Stripping
   */
  public static function cleanString($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
  }

  /**
   * Clinical Abstract Sanitization
   * Allows specific formatting tags while stripping dangerous scripts.
   */
  public static function cleanAbstract($html) {
    // 1. Remove scripts and styles
    $html = preg_replace('/<(script|style|iframe|embed|object)[^>]*>.*?<\/\\1>/is', '', $html);
    
    // 2. Strip all tags except clinical-safe ones
    $allowed_tags = '<b><i><u><ul><li><ol><p><br><strong><em>';
    $clean = strip_tags($html, $allowed_tags);
    
    return trim($clean);
  }

  /**
   * DOI / Metadata Key Sanitization
   */
  public static function cleanKey($key) {
    return preg_replace('/[^a-zA-Z0-9\._\/-]/', '', $key);
  }
}
?>
