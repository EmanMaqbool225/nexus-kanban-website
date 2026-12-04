<?php
require_once __DIR__ . '/config/db.php';

if (isset($_GET['demo']) && $_GET['demo'] == '1') {
    $stmt = $pdo->prepare("SELECT id, full_name, avatar_initials FROM users WHERE email = ?");
    $stmt->execute(['lead@nexus.io']);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        $_SESSION['user_initials'] = $u['avatar_initials'];
        header('Location: board.php');
        exit;
    }
}

$pageTitle = t('تسجيل الدخول | NexusBoard', 'Sign In | NexusBoard');
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-block" style="display:grid; place-items:center;">
  <div class="bento-card" style="width:100%; max-width:440px;">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <h2><?= t('الدخول إلى مساحة العمل', 'Sign in to NexusBoard') ?></h2>
      <p><?= t('ادخل بضغطة واحدة عبر حساب قائد الفريق التجريبي الجاهز', 'Launch instantly with our pre-populated Product Lead Demo Account') ?></p>
      <a href="login.php?demo=1" class="btn btn-demo btn-block btn-lg" style="margin-top:0.75rem;">
        <?= t('دخول فوري بحساب Demo', 'One-Click Demo Workspace Login') ?>
      </a>
    </div>

    <div class="divider-line"><span><?= t('أو عبر البريد الإلكتروني', 'or continue with email') ?></span></div>

    <form id="userLoginForm">
      <div class="form-group">
        <label><?= t('البريد الإلكتروني', 'Work Email') ?></label>
        <input type="email" name="email" dir="ltr" value="lead@nexus.io" required />
      </div>
      <div class="form-group">
        <label><?= t('كلمة المرور', 'Password') ?></label>
        <input type="password" name="password" dir="ltr" value="demo1234" required />
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg"><?= t('تسجيل الدخول', 'Sign In') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
