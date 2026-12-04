<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$userInitials = $_SESSION['user_initials'] ?? 'RH';
$toggleLang = $LANG === 'ar' ? 'en' : 'ar';
$toggleLabel = $LANG === 'ar' ? 'English' : 'العربية';
$queryParams = $_GET;
$queryParams['lang'] = $toggleLang;
$langSwitchUrl = $currentPage . '?' . http_build_query($queryParams);
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'NexusBoard — Agile Kanban Platform') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-wide header-inner">
      <a href="index.php" class="brand">
        <span class="brand-logo">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="18" rx="1.5"/>
            <rect x="14" y="3" width="7" height="11" rx="1.5"/>
          </svg>
        </span>
        <span class="brand-name">
          <strong>NexusBoard</strong>
          <small><?= t('إدارة المشاريع الرشيقة', 'Agile Kanban Suite') ?></small>
        </span>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= t('الرئيسية', 'Overview') ?></a>
        <a href="board.php" class="<?= $currentPage === 'board.php' ? 'active' : '' ?>"><?= t('لوحة Kanban', 'Kanban Board') ?></a>
        <a href="projects.php" class="<?= $currentPage === 'projects.php' ? 'active' : '' ?>"><?= t('المشاريع', 'Projects') ?></a>
        <a href="analytics.php" class="<?= $currentPage === 'analytics.php' ? 'active' : '' ?>"><?= t('تحليلات السبرنت', 'Sprint Analytics') ?></a>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars($langSwitchUrl) ?>" class="lang-toggle-btn" title="Switch Language">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
          </svg>
          <span><?= $toggleLabel ?></span>
        </a>

        <?php if ($isLoggedIn): ?>
          <a href="board.php" class="member-chip">
            <span class="avatar-circle"><?= htmlspecialchars($userInitials) ?></span>
            <span><?= htmlspecialchars(mb_substr($userName, 0, 18)) ?></span>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-ghost btn-sm"><?= t('خروج', 'Logout') ?></a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-demo btn-sm"><?= t('دخول تجريبي Demo', 'Demo Workspace') ?></a>
          <a href="login.php" class="btn btn-primary btn-sm"><?= t('تسجيل الدخول', 'Sign In') ?></a>
        <?php endif; ?>

        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
