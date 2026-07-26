<?php
/**
 * Home Page - Display Default CV
 * CV Multi-User Application
 */

require_once 'config/database.php';
require_once 'config/session.php';

// Get default CV username from settings
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'default_cv_username'");
$stmt->execute();
$result = $stmt->get_result();
$default_username = 'user'; // fallback

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $default_username = $row['setting_value'];
}

$stmt->close();
closeDBConnection($conn);

// Redirect to default CV
header("Location: /project_cv/" . $default_username);
exit();
?>
