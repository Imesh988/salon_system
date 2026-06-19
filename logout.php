<?php
// ============================================
// FILE: logout.php
// ============================================
// Logout - User & Admin
// ============================================

require_once 'config/db.php';

// Clear all session data
$_SESSION = array();
session_destroy();

// Redirect to home
redirect('index.php');
?>