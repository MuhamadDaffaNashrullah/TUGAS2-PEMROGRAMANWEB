<?php
/**
 * Login Page
 * CV Multi-User Application
 */

require_once 'config/database.php';
require_once 'config/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: /project_cv/admin/index.php');
    } else {
        header('Location: /project_cv/dashboard.php');
    }
    exit();
}

$error = '';
$success = '';

// Handle login
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi.';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, username, password, full_name, is_admin FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['is_admin'] = $user['is_admin'];
                
                if ($user['is_admin'] == 1) {
                    header('Location: /project_cv/admin/index.php');
                } else {
                    header('Location: /project_cv/dashboard.php');
                }
                exit();
            } else {
                $error = 'Username atau password salah.';
            }
        } else {
            $error = 'Username atau password salah.';
        }
        
        $stmt->close();
        closeDBConnection($conn);
    }
}

// Handle registration
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['reg_username']);
    $email = trim($_POST['reg_email']);
    $full_name = trim($_POST['reg_fullname']);
    $password = $_POST['reg_password'];
    $confirm_password = $_POST['reg_confirm_password'];
    
    if (empty($username) || empty($email) || empty($full_name) || empty($password)) {
        $error = 'Semua field harus diisi.';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $conn = getDBConnection();
        
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Username atau email sudah terdaftar.';
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
            
            if ($stmt->execute()) {
                $user_id = $conn->insert_id;
                
                // Create default CV data
                $stmt = $conn->prepare("INSERT INTO cv_data (user_id, email) VALUES (?, ?)");
                $stmt->bind_param("is", $user_id, $email);
                $stmt->execute();
                
                $success = 'Registrasi berhasil! Silakan login.';
            } else {
                $error = 'Terjadi kesalahan. Silakan coba lagi.';
            }
        }
        
        $stmt->close();
        closeDBConnection($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CV Multi-User Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/project_cv/assets/css/backend.css?v=20260721">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-left">
            <h1>CV Multi-User Platform</h1>
            <p>Buat dan kelola CV profesional Anda secara online. Platform ini memungkinkan Anda untuk membuat profil CV yang menarik dan dapat diakses melalui URL personal.</p>
            <ul>
                <li><i class="fa-solid fa-check"></i> Dashboard Pribadi</li>
                <li><i class="fa-solid fa-check"></i> Edit CV Kapan Saja</li>
                <li><i class="fa-solid fa-check"></i> URL Personal Unik</li>
            </ul>
        </div>
        
        <div class="login-right">
            <div class="form-tabs">
                <button class="form-tab active" onclick="switchTab('login')">Login</button>
                <button class="form-tab" onclick="switchTab('register')">Daftar</button>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <div class="form-content active" id="login-form">
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Username atau Email</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" name="login" class="btn">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </button>
                </form>
                <p class="demo-text">
                    Demo: username <b>admin</b> / password <b>admin123</b><br>
                    atau username <b>shay</b> / password <b>skywalker</b>
                </p>
            </div>
            
            <!-- Register Form -->
            <div class="form-content" id="register-form">
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="reg_username" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="reg_email" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="reg_fullname" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="reg_password" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="reg_confirm_password" required>
                    </div>
                    <button type="submit" name="register" class="btn">
                        <i class="fa-solid fa-user-plus"></i> Daftar
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function switchTab(tab) {
            document.querySelectorAll('.form-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.form-content').forEach(c => c.classList.remove('active'));
            
            if (tab === 'login') {
                document.querySelectorAll('.form-tab')[0].classList.add('active');
                document.getElementById('login-form').classList.add('active');
            } else {
                document.querySelectorAll('.form-tab')[1].classList.add('active');
                document.getElementById('register-form').classList.add('active');
            }
        }
    </script>
</body>
</html>
