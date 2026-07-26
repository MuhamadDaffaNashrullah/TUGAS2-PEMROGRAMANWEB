<?php
/**
 * Edit Profile Page
 * CV Multi-User Application
 */

require_once 'config/database.php';
require_once 'config/session.php';

requireLogin();

// Handle logout
if (isset($_GET['logout'])) {
    logout();
}

$user_id = getCurrentUserId();
$success = '';
$error = '';

// Handle form submission
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $conn = getDBConnection();
    
    // Update basic info
    $full_name = trim($_POST['full_name']);
    $title = trim($_POST['title']);
    $university = trim($_POST['university']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $instagram = trim($_POST['instagram']);
    $github = trim($_POST['github']);
    $profile_text = trim($_POST['profile_text']);
    $ipk = floatval($_POST['ipk']);
    $semester = intval($_POST['semester']);
    $has_scholarship = isset($_POST['has_scholarship']) ? 1 : 0;
    $scholarship_name = trim($_POST['scholarship_name']);
    
    $stmt = $conn->prepare("
        UPDATE cv_data SET 
        title = ?, university = ?, phone = ?, email = ?, instagram = ?, github = ?,
        profile_text = ?, ipk = ?, semester = ?, has_scholarship = ?, scholarship_name = ?
        WHERE user_id = ?
    ");
    $stmt->bind_param("sssssssdisis", $title, $university, $phone, $email, $instagram, $github, $profile_text, $ipk, $semester, $has_scholarship, $scholarship_name, $user_id);
    
    if ($stmt->execute()) {
        // Update full name in users table
        $stmt2 = $conn->prepare("UPDATE users SET full_name = ? WHERE id = ?");
        $stmt2->bind_param("si", $full_name, $user_id);
        $stmt2->execute();
        $stmt2->close();
        
        $success = 'Profil berhasil diperbarui!';
    } else {
        $error = 'Terjadi kesalahan saat menyimpan data.';
    }
    
    $stmt->close();
    closeDBConnection($conn);
}

// Get current CV data
$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT cv.*, u.full_name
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - CV Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/backend.css?v=20260721">
    <style>
        /* Form styling */
        .form-container {
            background: var(--card);
            border: var(--border-width) solid var(--primary);
            padding: 45px;
            box-shadow: var(--shadow-brutal);
            margin-bottom: 40px;
        }
        .form-container h2 {
            font-size: 32px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary);
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 25px;
        }
        .form-row.full {
            grid-template-columns: 1fr;
        }
        .form-group {
            margin-bottom: 0;
        }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            border: var(--border-width) solid var(--primary);
            font-size: 15px;
            font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
            background: var(--card);
            transition: all 0.2s;
        }
        .form-group textarea {
            min-height: 140px;
            resize: vertical;
            line-height: 1.6;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            box-shadow: 4px 4px 0px var(--primary);
            transform: translate(-2px, -2px);
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: var(--bg);
            border: 2px solid var(--primary);
            margin: 25px 0;
        }
        .checkbox-group input[type="checkbox"] {
            width: 24px;
            height: 24px;
            cursor: pointer;
        }
        .checkbox-group label {
            margin: 0 !important;
            cursor: pointer;
            font-size: 14px !important;
        }
        .alert {
            padding: 18px 22px;
            margin-bottom: 25px;
            border: var(--border-width) solid var(--primary);
            box-shadow: 4px 4px 0px var(--primary);
            font-weight: 700;
            font-size: 15px;
        }
        .alert-success {
            background: var(--tertiary);
            color: var(--primary);
        }
        .alert-error {
            background: var(--secondary);
            color: var(--primary);
        }
        .btn-submit {
            background: var(--primary);
            color: var(--card);
            padding: 16px 40px;
            border: var(--border-width) solid var(--primary);
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            transition: all .3s cubic-bezier(0.34, 1.56, 0.64, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Space Grotesk', sans-serif;
            box-shadow: var(--shadow-brutal);
        }
        .btn-submit:hover {
            background: var(--quaternary);
            color: var(--primary);
            transform: translate(-4px, -4px);
            box-shadow: var(--shadow-brutal-hover);
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .form-container {
                padding: 30px 25px;
            }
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
                <li><a href="dashboard.php"><i class="fa-solid fa-home"></i> Beranda</a></li>
                <li class="active"><a href="edit_profile.php"><i class="fa-solid fa-edit"></i> Edit Profil</a></li>
                <li><a href="/project_cv/<?= getCurrentUsername() ?>" target="_blank"><i class="fa-solid fa-eye"></i> Lihat CV Publik</a></li>
                <li><a href="?logout=1"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <header class="top-header">
                <h1><i class="fa-solid fa-edit"></i> Edit Profil CV</h1>
                <p>Perbarui informasi CV Anda</p>
            </header>
            
            <div class="form-container">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fa-solid fa-check-circle"></i> <?= $success ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-exclamation-circle"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <h3 style="margin-bottom: 20px;">Informasi Dasar</h3>
                    
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($cv['full_name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Judul/Posisi</label>
                            <input type="text" name="title" value="<?= htmlspecialchars($cv['title'] ?? '') ?>" placeholder="Mahasiswa Teknik Informatika">
                        </div>
                        <div class="form-group">
                            <label>Universitas</label>
                            <input type="text" name="university" value="<?= htmlspecialchars($cv['university'] ?? '') ?>" placeholder="Universitas Bale Bandung">
                        </div>
                    </div>
                    
                    <h3 style="margin: 30px 0 20px;">Kontak</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($cv['phone'] ?? '') ?>" placeholder="+62 812 3456 7890">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($cv['email'] ?? '') ?>" placeholder="email@example.com">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Instagram</label>
                            <input type="text" name="instagram" value="<?= htmlspecialchars($cv['instagram'] ?? '') ?>" placeholder="@username">
                        </div>
                        <div class="form-group">
                            <label>GitHub</label>
                            <input type="text" name="github" value="<?= htmlspecialchars($cv['github'] ?? '') ?>" placeholder="github.com/username">
                        </div>
                    </div>
                    
                    <h3 style="margin: 30px 0 20px;">Profil</h3>
                    
                    <div class="form-group">
                        <label>Deskripsi Profil</label>
                        <textarea name="profile_text" placeholder="Ceritakan tentang diri Anda..."><?= htmlspecialchars($cv['profile_text'] ?? '') ?></textarea>
                    </div>
                    
                    <h3 style="margin: 30px 0 20px;">Akademik</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>IPK</label>
                            <input type="number" step="0.01" min="0" max="4" name="ipk" value="<?= $cv['ipk'] ?? '' ?>" placeholder="3.50">
                        </div>
                        <div class="form-group">
                            <label>Semester</label>
                            <input type="number" min="1" max="14" name="semester" value="<?= $cv['semester'] ?? '' ?>" placeholder="6">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="has_scholarship" name="has_scholarship" value="1" <?= $cv['has_scholarship'] ? 'checked' : '' ?>>
                            <label for="has_scholarship" style="margin: 0;">Penerima Beasiswa</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Nama Beasiswa</label>
                        <input type="text" name="scholarship_name" value="<?= htmlspecialchars($cv['scholarship_name'] ?? 'Beasiswa KIP Kuliah') ?>" placeholder="Beasiswa KIP Kuliah">
                    </div>
                    
                    <div class="form-group" style="margin-top: 30px;">
                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
                
                <p style="margin-top: 20px; font-size: 13px; color: #64748b;">
                    <i class="fa-solid fa-info-circle"></i> Untuk mengedit Skills, Prestasi, Organisasi, dan Sertifikasi, silakan hubungi administrator atau lakukan via database.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
