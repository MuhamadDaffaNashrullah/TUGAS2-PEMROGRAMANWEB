<?php
/**
 * User Dashboard
 * CV Multi-User Application
 */

require_once 'config/database.php';
require_once 'config/session.php';

requireLogin();

$user_id = getCurrentUserId();
$username = getCurrentUsername();

// Get CV data
$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT cv.*, u.full_name, u.email as user_email
    FROM cv_data cv
    INNER JOIN users u ON cv.user_id = u.id
    WHERE cv.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cv = $result->fetch_assoc();

$stmt->close();
closeDBConnection($conn);

// Handle logout
if (isset($_GET['logout'])) {
    logout();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - <?= htmlspecialchars($cv['full_name'] ?? '') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/backend.css?v=20260721">
    <style>
        /* Dashboard specific fixes */
        .dashboard-card {
            position: relative;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar-dash">
            <div class="sidebar-header">
                <h2><i class="fa-solid fa-user-circle"></i> Dashboard</h2>
                <p>User Panel</p>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="dashboard.php"><i class="fa-solid fa-home"></i> Beranda</a></li>
                <li><a href="edit_profile.php"><i class="fa-solid fa-edit"></i> Edit Profil</a></li>
                <li><a href="/project_cv/<?= $username ?>" target="_blank"><i class="fa-solid fa-eye"></i> Lihat CV Publik</a></li>
                <li><a href="?logout=1"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <header class="top-header">
                <h1>Selamat datang, <?= htmlspecialchars($cv['full_name'] ?? '') ?></h1>
                <p>Kelola CV Anda dengan mudah</p>
            </header>
            
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-icon bg-accent"><i class="fa-solid fa-link"></i></div>
                    <div class="card-content">
                        <h3>URL CV Anda</h3>
                        <p class="cv-url">/project_cv/<?= $username ?></p>
                        <a href="/project_cv/<?= $username ?>" target="_blank" class="btn-small">Lihat CV <i class="fa-solid fa-external-link"></i></a>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-icon bg-secondary"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div class="card-content">
                        <h3>IPK</h3>
                        <p class="big-text"><?= number_format($cv['ipk'] ?? 0, 2) ?></p>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-icon bg-tertiary"><i class="fa-solid fa-calendar"></i></div>
                    <div class="card-content">
                        <h3>Semester</h3>
                        <p class="big-text"><?= $cv['semester'] ?? 1 ?></p>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-icon bg-quaternary"><i class="fa-solid fa-award"></i></div>
                    <div class="card-content">
                        <h3>Status</h3>
                        <p><?= $cv['has_scholarship'] ? htmlspecialchars($cv['scholarship_name']) : 'Mahasiswa Reguler' ?></p>
                    </div>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="edit_profile.php" class="btn btn-primary">
                    <i class="fa-solid fa-edit"></i> Edit Profil CV
                </a>
                <a href="/project_cv/<?= $username ?>" target="_blank" class="btn btn-secondary">
                    <i class="fa-solid fa-eye"></i> Preview CV Publik
                </a>
            </div>
        </main>
    </div>
</body>
</html>
