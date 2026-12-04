<?php
require_once __DIR__ . '/../config/db.php';
if (isset($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM admins WHERE username = ?");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid admin credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NexusBoard Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600;700&family=Inter:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body class="admin-auth-body">
  <div class="bento-card" style="width:100%; max-width:420px; text-align:center;">
    <h2>NexusBoard Administration</h2>
    <p>Manage bilingual hero slides, projects, and workspace settings</p>
    <?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" style="text-align:right; margin-top:1.25rem;">
      <div class="form-group"><label>Username</label><input type="text" name="username" dir="ltr" value="admin" required /></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" dir="ltr" value="admin123" required /></div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">Sign In to Admin</button>
    </form>
    <div style="margin-top:1rem; font-size:0.84rem; color:#94a3b8;">Default: <strong>admin</strong> / <strong>admin123</strong></div>
    <a href="../index.php" class="bento-link" style="margin-top:1rem;">Back to Workspace</a>
  </div>
</body>
</html>
