<?php
/**
 * MEDICAL JOURNAL: LOGOUT UTILITY
 * Securely destroys session and redirects to entry gateway.
 */
require_once __DIR__ . '/auth.php';
Auth::logout();
?>
