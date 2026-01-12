<?php
session_start();
// Debug session
error_log("Session check - User ID: " . ($_SESSION['user_id'] ?? 'not set'));
error_log("Session check - Role: " . ($_SESSION['role'] ?? 'not set'));
?>