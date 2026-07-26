<?php
/**
 * Admin Dashboard
 * CV Multi-User Application
 */

require_once '../config/database.php';
require_once '../config/session.php';

requireAdmin();

// Get statistics
$conn = getDBConnection();

// Total users
$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 0");
$total_users = $result->fetch_assoc()['total'];

// Total admins
$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_admin = 1");
$total_admins = $result->fetch_assoc()['total'];

// Get default CV username
$stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'default_cv_username'");
$stmt->execute();
$result = $stmt->get_result();
$default_username = 'user';
if ($result->num_rows > 0) {
    $default_username = $result->fetch_assoc()['setting_value'];
}
$stmt->close();

// Get all users
$users = [];
$result = $conn->query("SELECT u.id, u.username, u.email, u.full_name, u.is_admin, u.created_at, cv.ipk, cv.semester FROM users u LEFT JOIN cv_data cv ON u.id = cv.user_id ORDER BY u.created_at DESC");
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

closeDBConnection($conn);

// Handle logout
if (isset($_GET['logout'])) {
    logout();
}

// Handle set default CV
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['set_default'])) {
    $new_default = $_POST['default_username'];
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'default_cv_username'");
    $stmt->bind_param("s", $new_default);
    $stmt->execute();
    $stmt->close();
    closeDBConnection($conn);
    header("Location: index.php?success=default_updated");
    exit();
}

// Handle delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND is_admin = 0");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
    closeDBConnection($conn);
    header("Location: index.php?success=user_deleted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CV Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/backend.css?v=20260721">
    <style>
        .admin-header {
            background: var(--secondary);
            color: var(--primary);
            padding: 35px 40px;
            border: var(--border-width) solid var(--primary);
            margin-bottom: 35px;
            box-shadow: var(--shadow-brutal);
            position: relative;
            overflow: hidden;
        }
        .admin-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 20px,
                rgba(0,0,0,0.05) 20px,
                rgba(0,0,0,0.05) 40px
            );
            pointer-events: none;
        }
        .admin-header h2 {
            font-size: 42px;
            margin-bottom: 12px;
            word-wrap: break-word;
            position: relative;
            z-index: 1;
            letter-spacing: -2px;
        }
        .admin-header p {
            font-size: 16px;
            font-weight: 600;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }
        .stat-card {
            background: var(--card);
            padding: 40px 35px;
            border: var(--border-width) solid var(--primary);
            box-shadow: var(--shadow-brutal);
            text-align: center;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .stat-card:hover {
            transform: translate(-4px, -4px);
            box-shadow: var(--shadow-brutal-hover);
        }
        .stat-number {
            font-size: 42px;
            font-weight: 900;
            color: var(--primary);
            line-height: 1;
        }
        .stat-label {
            font-size: 12px;
            color: var(--primary);
            margin-top: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .users-table {
            background: var(--card);
            border: var(--border-width) solid var(--primary);
            padding: 35px;
            box-shadow: var(--shadow-brutal);
            overflow-x: auto;
            margin-bottom: 40px;
        }
        .users-table h3 {
            margin-bottom: 25px;
            font-size: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        th {
            text-align: left;
            padding: 15px 12px;
            border-bottom: 3px solid var(--primary);
            font-weight: 900;
            font-size: 12px;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        td {
            padding: 15px 12px;
            border-bottom: 2px solid var(--bg);
            font-size: 14px;
            font-weight: 600;
        }
        tr:hover {
            background: var(--accent);
        }
        .badge {
            display: inline-block;
            padding: 6px 14px;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 2px solid var(--primary);
        }
        .badge-admin {
            background: var(--secondary);
            color: var(--primary);
        }
        .badge-user {
            background: var(--tertiary);
            color: var(--primary);
        }
        .btn-action {
            padding: 8px 16px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 8px;
            display: inline-block;
            font-weight: 800;
            text-transform: uppercase;
            border: 2px solid var(--primary);
            transition: all 0.2s;
        }
        .btn-view {
            background: var(--primary);
            color: var(--card);
            box-shadow: 3px 3px 0px var(--primary);
        }
        .btn-view:hover {
            background: var(--tertiary);
            color: var(--primary);
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0px var(--primary);
        }
        .btn-delete {
            background: var(--secondary);
            color: var(--primary);
            box-shadow: 3px 3px 0px var(--primary);
        }
        .btn-delete:hover {
            background: var(--primary);
            color: var(--card);
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0px var(--primary);
        }
        .alert {
            padding: 18px 22px;
            margin-bottom: 25px;
            border: var(--border-width) solid var(--primary);
            box-shadow: 4px 4px 0px var(--primary);
            font-weight: 700;
        }
        .alert-success {
            background: var(--tertiary);
            color: var(--primary);
        }
        .default-cv-section {
            background: var(--card);
            border: var(--border-width) solid var(--primary);
            padding: 30px;
            box-shadow: var(--shadow-brutal);
            margin-bottom: 35px;
        }
        .default-cv-section h3 {
            margin-bottom: 20px;
            font-size: 22px;
        }
        .default-cv-form {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .default-cv-form select {
            flex: 1;
            padding: 14px;
            border: var(--border-width) solid var(--primary);
            font-size: 14px;
            font-weight: 700;
            font-family: 'Space Grotesk', sans-serif;
        }
        .default-cv-form button {
            padding: 14px 28px;
            background: var(--primary);
            color: var(--card);
            border: var(--border-width) solid var(--primary);
            cursor: pointer;
            font-weight: 900;
            text-transform: uppercase;
            font-family: 'Space Grotesk', sans-serif;
            box-shadow: 4px 4px 0px var(--primary);
            transition: all 0.2s;
        }
        .default-cv-form button:hover {
            background: var(--quaternary);
            color: var(--primary);
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0px var(--primary);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar-dash">
            <div class="sidebar-header">
                <h2><i class="fa-solid fa-shield-halved"></i> Admin Panel</h2>
                <p>Administrator</p>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="index.php"><i class="fa-solid fa-home"></i> Dashboard</a></li>
                <li><a href="/project_cv/<?= $default_username ?>" target="_blank"><i class="fa-solid fa-eye"></i> Lihat CV Default</a></li>
                <li><a href="?logout=1"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <div class="admin-header">
                <h2><i class="fa-solid fa-chart-line"></i> Admin Dashboard</h2>
                <p>Kelola pengguna dan pengaturan platform CV</p>
            </div>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-check-circle"></i> 
                    <?php if ($_GET['success'] == 'default_updated'): ?>
                        CV default berhasil diperbarui!
                    <?php elseif ($_GET['success'] == 'user_deleted'): ?>
                        User berhasil dihapus!
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?= $total_users ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $total_admins ?></div>
                    <div class="stat-label">Total Admins</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $total_users + $total_admins ?></div>
                    <div class="stat-label">Total Accounts</div>
                </div>
            </div>
            
            <div class="default-cv-section">
                <h3><i class="fa-solid fa-star"></i> Pengaturan CV Default</h3>
                <p style="color: var(--primary); font-size: 14px; margin-bottom: 15px; font-weight: 600;">
                    CV ini akan ditampilkan ketika pengguna mengakses <code style="background: var(--accent); padding: 2px 6px; border: 2px solid var(--primary); font-weight: 700;">/project_cv/</code>
                </p>
                <form method="POST" class="default-cv-form">
                    <select name="default_username" required>
                        <?php foreach ($users as $user): ?>
                            <?php if ($user['is_admin'] == 0): ?>
                                <option value="<?= htmlspecialchars($user['username']) ?>" <?= $user['username'] == $default_username ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($user['full_name']) ?> (@<?= htmlspecialchars($user['username']) ?>)
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="set_default">
                        <i class="fa-solid fa-save"></i> Simpan
                    </button>
                </form>
            </div>
            
            <div class="users-table">
                <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-users"></i> Daftar Pengguna</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>IPK</th>
                            <th>Semester</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                            <td><?= htmlspecialchars($user['full_name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <?php if ($user['is_admin']): ?>
                                    <span class="badge badge-admin">Admin</span>
                                <?php else: ?>
                                    <span class="badge badge-user">User</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $user['ipk'] ? number_format($user['ipk'], 2) : '-' ?></td>
                            <td><?= $user['semester'] ?? '-' ?></td>
                            <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                            <td>
                                <a href="/project_cv/<?= htmlspecialchars($user['username']) ?>" target="_blank" class="btn-action btn-view">
                                    <i class="fa-solid fa-eye"></i> Lihat
                                </a>
                                <?php if (!$user['is_admin']): ?>
                                    <a href="?delete=<?= $user['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
