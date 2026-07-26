<?php
/**
 * View CV by Username
 * CV Multi-User Application
 */

require_once 'config/database.php';

// Get username from URL
$requested_username = $_GET['u'] ?? '';

if (empty($requested_username)) {
    die("Username tidak ditemukan.");
}

// Get user and CV data
$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT u.id, u.username, u.full_name, 
           cv.photo, cv.title, cv.university, cv.phone, cv.email, cv.instagram, cv.github,
           cv.profile_text, cv.ipk, cv.semester, cv.has_scholarship, cv.scholarship_name
    FROM users u
    LEFT JOIN cv_data cv ON u.id = cv.user_id
    WHERE u.username = ?
");
$stmt->bind_param("s", $requested_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("CV tidak ditemukan.");
}

$cv = $result->fetch_assoc();
$user_id = $cv['id'];
$stmt->close();

// Get skills
$skills = [];
$stmt = $conn->prepare("SELECT skill_name, skill_percentage FROM cv_skills WHERE user_id = ? ORDER BY display_order");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $skills[] = $row;
}
$stmt->close();

// Get achievements
$achievements = [];
$stmt = $conn->prepare("SELECT achievement_text FROM cv_achievements WHERE user_id = ? ORDER BY display_order");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $achievements[] = $row['achievement_text'];
}
$stmt->close();

// Get organizations
$organizations = [];
$stmt = $conn->prepare("SELECT position, organization, period, responsibilities FROM cv_organizations WHERE user_id = ? ORDER BY display_order");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $row['responsibilities'] = explode('|', $row['responsibilities']);
    $organizations[] = $row;
}
$stmt->close();

// Get certifications
$certifications = [];
$stmt = $conn->prepare("SELECT cert_name, cert_source, icon_class FROM cv_certifications WHERE user_id = ? ORDER BY display_order");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $certifications[] = $row;
}
$stmt->close();

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CV — <?= htmlspecialchars($cv['full_name']) ?> | <?= htmlspecialchars($cv['title']) ?></title>
  <meta name="description" content="Curriculum Vitae profesional <?= htmlspecialchars($cv['full_name']) ?>, <?= htmlspecialchars($cv['title']) ?>.">
  
  <!-- Google Fonts - Neobrutalism -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <!-- Stylesheet with cache busting -->
  <link rel="stylesheet" href="/project_cv/style.css?v=20260721">
</head>
<body>

<!-- Theme Toggle -->
<button class="theme-toggle" id="themeToggle" aria-label="Toggle dark/light mode">
  <i class="fa-solid fa-moon"></i>
</button>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar">
  <div class="avatar"><img src="/project_cv/<?= htmlspecialchars($cv['photo'] ?: 'assets/default-avatar.svg') ?>" alt="Foto <?= htmlspecialchars($cv['full_name']) ?>" onerror="this.src='/project_cv/assets/default-avatar.svg'"></div>
  <h1 class="playfair"><?= strtoupper(htmlspecialchars($cv['full_name'])) ?></h1>
  <p class="subtitle"><?= htmlspecialchars($cv['title']) ?></p>
  <p class="univ"><?= htmlspecialchars($cv['university']) ?></p>

  <div class="divider"></div>
  <span class="side-label">Kontak</span>
  <ul class="contact-list">
    <?php if ($cv['phone']): ?><li><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($cv['phone']) ?></li><?php endif; ?>
    <?php if ($cv['email']): ?><li><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($cv['email']) ?></li><?php endif; ?>
    <?php if ($cv['instagram']): ?><li><i class="fa-brands fa-instagram"></i> <?= htmlspecialchars($cv['instagram']) ?></li><?php endif; ?>
    <?php if ($cv['github']): ?><li><i class="fa-brands fa-github"></i> <?= htmlspecialchars($cv['github']) ?></li><?php endif; ?>
  </ul>

  <?php if (count($skills) > 0): ?>
  <div class="divider"></div>
  <span class="side-label">Keahlian</span>
  <?php foreach ($skills as $skill): ?>
  <div class="skill">
    <div class="skill-header">
      <span><?= htmlspecialchars($skill['skill_name']) ?></span>
      <span><?= $skill['skill_percentage'] ?>%</span>
    </div>
    <div class="skill-bar">
      <div class="skill-fill" data-w="<?= $skill['skill_percentage'] ?>"></div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>

  <?php if (count($achievements) > 0): ?>
  <div class="divider"></div>
  <span class="side-label">Prestasi</span>
  <ul class="trophy-list">
    <?php foreach ($achievements as $achievement): ?>
    <li><i class="fa-solid fa-trophy"></i> <?= htmlspecialchars($achievement) ?></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</aside>

<!-- ═══ MAIN CONTENT ═══ -->
<main class="main">

  <!-- PROFIL -->
  <div class="section" id="profil">
    <span class="section-label">Tentang Saya</span>
    <h2 class="section-title">Profil</h2>
    <div class="profile-card">
      <p><?= nl2br(htmlspecialchars($cv['profile_text'] ?? 'Profil belum diisi.')) ?></p>
      <div class="badges">
        <?php if ($cv['ipk']): ?><span class="badge"><i class="fa-solid fa-graduation-cap" style="margin-right:5px"></i> IPK <?= number_format($cv['ipk'], 2) ?></span><?php endif; ?>
        <?php if ($cv['has_scholarship']): ?><span class="badge"><i class="fa-solid fa-award" style="margin-right:5px"></i> <?= htmlspecialchars($cv['scholarship_name']) ?></span><?php endif; ?>
        <?php if ($cv['semester']): ?><span class="badge"><i class="fa-solid fa-calendar" style="margin-right:5px"></i> Semester <?= $cv['semester'] ?></span><?php endif; ?>
      </div>
    </div>
  </div>

  <!-- PENDIDIKAN -->
  <div class="section" id="pendidikan">
    <span class="section-label">Latar Belakang Akademik</span>
    <h2 class="section-title">Pendidikan</h2>
    <div class="edu-card">
      <h3><?= htmlspecialchars($cv['university']) ?></h3>
      <p class="edu-sub"><?= htmlspecialchars($cv['title']) ?></p>
      <div class="edu-stats">
        <?php if ($cv['ipk']): ?><div class="edu-stat"><div class="num"><?= number_format($cv['ipk'], 2) ?></div><div class="lbl">IPK</div></div><?php endif; ?>
        <?php if ($cv['semester']): ?><div class="edu-stat"><div class="num"><?= $cv['semester'] ?></div><div class="lbl">Semester</div></div><?php endif; ?>
        <?php if ($cv['has_scholarship']): ?><div class="edu-stat"><div class="num"><i class="fa-solid fa-check-circle"></i></div><div class="lbl"><?= htmlspecialchars($cv['scholarship_name']) ?></div></div><?php endif; ?>
      </div>
    </div>
  </div>

  <?php if (count($organizations) > 0): ?>
  <!-- PENGALAMAN ORGANISASI -->
  <div class="section" id="organisasi">
    <span class="section-label">Kepemimpinan &amp; Keterlibatan</span>
    <h2 class="section-title">Pengalaman Organisasi</h2>
    <div class="org-grid">
      <?php foreach ($organizations as $org): ?>
      <div class="org-card">
        <h3><?= htmlspecialchars($org['position']) ?></h3>
        <div class="org-role"><?= htmlspecialchars($org['organization']) ?> | <?= htmlspecialchars($org['period']) ?></div>
        <ul>
          <?php foreach ($org['responsibilities'] as $resp): ?>
          <li><i class="fa-solid fa-circle"></i> <?= htmlspecialchars($resp) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if (count($certifications) > 0): ?>
  <!-- SERTIFIKASI -->
  <div class="section" id="sertifikasi">
    <span class="section-label">Pengembangan Profesional</span>
    <h2 class="section-title">Sertifikasi</h2>
    <div class="cert-grid">
      <?php foreach ($certifications as $cert): ?>
      <div class="cert-item">
        <div class="cert-icon"><i class="<?= htmlspecialchars($cert['icon_class']) ?>"></i></div>
        <div>
          <div class="cert-name"><?= htmlspecialchars($cert['cert_name']) ?></div>
          <div class="cert-source"><?= htmlspecialchars($cert['cert_source']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="ft-line"></div>
    <h4><?= htmlspecialchars($cv['full_name']) ?> — <?= htmlspecialchars($cv['title']) ?></h4>
    <p class="ft-sub"><?= htmlspecialchars($cv['university']) ?> | <?= date('Y') ?></p>
    <div class="ft-socials">
      <?php if ($cv['github']): ?><a href="https://<?= htmlspecialchars($cv['github']) ?>" target="_blank" rel="noopener" aria-label="GitHub"><i class="fa-brands fa-github"></i></a><?php endif; ?>
      <?php if ($cv['instagram']): ?><a href="https://instagram.com/<?= ltrim(htmlspecialchars($cv['instagram']), '@') ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><?php endif; ?>
      <?php if ($cv['email']): ?><a href="mailto:<?= htmlspecialchars($cv['email']) ?>" aria-label="Email"><i class="fa-solid fa-envelope"></i></a><?php endif; ?>
      <?php if ($cv['phone']): ?><a href="tel:<?= htmlspecialchars($cv['phone']) ?>" aria-label="Telepon"><i class="fa-solid fa-phone"></i></a><?php endif; ?>
    </div>
    <p class="ft-credit">CV Multi-User Platform</p>
  </footer>

</main>

<!-- JavaScript -->
<script src="/project_cv/script.js"></script>
</body>
</html>
