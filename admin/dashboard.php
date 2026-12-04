<?php
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$flashMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_slide') {
        $titleAr = trim($_POST['title_ar'] ?? '');
        $titleEn = trim($_POST['title_en'] ?? $titleAr);
        $subAr   = trim($_POST['subtitle_ar'] ?? '');
        $subEn   = trim($_POST['subtitle_en'] ?? $subAr);
        $imgUrl  = trim($_POST['image_url'] ?? '');
        $finalImg = '';

        if (isset($_FILES['slide_image']) && $_FILES['slide_image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['slide_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $rel = 'uploads/slides/slide_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['slide_image']['tmp_name'], __DIR__ . '/../' . $rel)) {
                    $finalImg = $rel;
                }
            }
        } elseif ($imgUrl !== '') {
            $finalImg = $imgUrl;
        }

        if ($titleAr !== '' && $finalImg !== '') {
            $pdo->prepare("INSERT INTO hero_slides (title_ar, title_en, subtitle_ar, subtitle_en, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 1, 1)")
                ->execute([$titleAr, $titleEn, $subAr, $subEn, $finalImg]);
            $flashMsg = 'تمت إضافة الشريحة ثنائية اللغة بنجاح.';
        }
    }
    if ($action === 'delete_slide') {
        $pdo->prepare("DELETE FROM hero_slides WHERE id = ?")->execute([(int)$_POST['slide_id']]);
        $flashMsg = 'تم حذف الشريحة.';
    }
}

$slides = $pdo->query("SELECT * FROM hero_slides ORDER BY sort_order ASC, id DESC")->fetchAll();
$projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NexusBoard Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600;700&family=Inter:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-wide header-inner">
      <div class="brand">
        <span class="brand-logo">N</span>
        <span class="brand-name"><strong>NexusBoard Admin</strong><small><?= htmlspecialchars($_SESSION['admin_name']) ?></small></span>
      </div>
      <div class="header-actions">
        <a href="../index.php" target="_blank" class="btn btn-outline btn-sm">Preview Site</a>
        <a href="logout.php" class="btn btn-ghost btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <main class="container-wide" style="padding:2.5rem 1.5rem; display:flex; flex-direction:column; gap:2rem;">
    <?php if ($flashMsg): ?><div class="alert-success"><?= htmlspecialchars($flashMsg) ?></div><?php endif; ?>

    <section class="bento-card">
      <h3 style="margin-bottom:1.25rem;">إدارة شرائح العرض الترحيبية (عربي / English)</h3>
      <div class="projects-grid-2">
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" value="add_slide" />
          <div class="form-group"><label>رفع صورة</label><input type="file" name="slide_image" accept="image/*" /></div>
          <div class="form-group"><label>أو رابط صورة</label><input type="url" name="image_url" dir="ltr" placeholder="https://..." /></div>
          <div class="form-group"><label>العنوان بالعربية</label><input type="text" name="title_ar" required /></div>
          <div class="form-group"><label>Title in English</label><input type="text" name="title_en" dir="ltr" required /></div>
          <div class="form-group"><label>الوصف بالعربية</label><textarea name="subtitle_ar" rows="2"></textarea></div>
          <div class="form-group"><label>Subtitle in English</label><textarea name="subtitle_en" dir="ltr" rows="2"></textarea></div>
          <button type="submit" class="btn btn-primary btn-block">حفظ ونشر الشريحة</button>
        </form>

        <div style="display:flex; flex-direction:column; gap:0.85rem;">
          <?php foreach ($slides as $s):
            $thumb = (strpos($s['image_path'], 'http') === 0) ? $s['image_path'] : '../' . $s['image_path'];
          ?>
            <div style="display:flex; gap:0.85rem; background:var(--bg-page); padding:0.75rem; border-radius:10px; border:1px solid var(--border-subtle);">
              <img src="<?= htmlspecialchars($thumb) ?>" style="width:120px; height:76px; object-fit:cover; border-radius:6px;" alt="" />
              <div style="flex:1;">
                <strong><?= htmlspecialchars($s['title_ar']) ?></strong>
                <div style="font-size:0.8rem; color:#94a3b8;" dir="ltr"><?= htmlspecialchars($s['title_en']) ?></div>
                <form method="POST" onsubmit="return confirm('Delete?');">
                  <input type="hidden" name="action" value="delete_slide" />
                  <input type="hidden" name="slide_id" value="<?= (int)$s['id'] ?>" />
                  <button type="submit" class="del-task-btn" style="font-size:0.82rem; text-decoration:underline;">حذف / Delete</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
