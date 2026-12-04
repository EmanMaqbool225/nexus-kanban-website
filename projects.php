<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('المشاريع ومساحات العمل | NexusBoard', 'Projects Directory | NexusBoard');

$projects = $pdo->query("
    SELECT p.*,
      (SELECT COUNT(*) FROM kanban_tasks t WHERE t.project_id = p.id) AS total_tasks,
      (SELECT COUNT(*) FROM kanban_tasks t WHERE t.project_id = p.id AND t.column_status = 'done') AS done_tasks
    FROM projects p ORDER BY p.id ASC
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="section-block">
  <div class="container-wide">
    <div class="page-top-flex">
      <div>
        <span class="kicker"><?= t('مساحات العمل النشطة', 'ACTIVE WORKSPACES') ?></span>
        <h1><?= t('مشاريع الفريق الهندسي', 'Engineering & Product Projects') ?></h1>
      </div>
    </div>

    <div class="projects-grid-2">
      <?php foreach ($projects as $pr):
        $tot = (int)$pr['total_tasks'];
        $dn  = (int)$pr['done_tasks'];
        $pct = $tot > 0 ? round(($dn / $tot) * 100) : 0;
        $pName = $LANG === 'en' ? $pr['name_en'] : $pr['name_ar'];
        $pDesc = $LANG === 'en' ? $pr['description_en'] : $pr['description_ar'];
      ?>
        <article class="bento-card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.85rem;">
            <span class="project-key-pill" dir="ltr"><?= htmlspecialchars($pr['project_key']) ?></span>
            <span class="sprint-tag"><?= htmlspecialchars($pr['sprint_name']) ?></span>
          </div>
          <h3><?= htmlspecialchars($pName) ?></h3>
          <p><?= htmlspecialchars($pDesc) ?></p>

          <div class="progress-wrap">
            <div class="progress-labels">
              <span><?= t('نسبة إنجاز السبرنت', 'Sprint Completion') ?></span>
              <strong><?= $pct ?>% (<?= $dn ?>/<?= $tot ?>)</strong>
            </div>
            <div class="progress-track">
              <div class="progress-fill" style="width:<?= $pct ?>%;"></div>
            </div>
          </div>

          <a href="board.php?project_id=<?= (int)$pr['id'] ?>" class="btn btn-primary btn-block" style="margin-top:1.25rem;">
            <?= t('فتح لوحة Kanban للمشروع', 'Open Project Kanban Board') ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Create New Project Card -->
    <div class="bento-card" style="margin-top:2.5rem; max-width:760px;">
      <h3 style="margin-bottom:1rem;"><?= t('إنشاء مساحة مشروع جديدة', 'Create New Project Workspace') ?></h3>
      <form id="createProjectForm" class="form-row-2">
        <div class="form-group">
          <label><?= t('اسم المشروع (بالعربية)', 'Project Name (Arabic)') ?> *</label>
          <input type="text" name="name_ar" required placeholder="مثال: بوابة الدفع السريع" />
        </div>
        <div class="form-group">
          <label><?= t('اسم المشروع (بالإنجليزية)', 'Project Name (English)') ?> *</label>
          <input type="text" name="name_en" dir="ltr" required placeholder="e.g., Instant Payment Gateway" />
        </div>
        <div class="form-group">
          <label><?= t('رمز المشروع (Key)', 'Project Key') ?> *</label>
          <input type="text" name="project_key" dir="ltr" required placeholder="PAY-API" maxlength="12" />
        </div>
        <div class="form-group">
          <label><?= t('اسم السبرنت الحالي', 'Active Sprint') ?></label>
          <input type="text" name="sprint_name" value="Sprint 01 — Kickoff" />
        </div>
        <div style="grid-column:1/-1;">
          <button type="submit" class="btn btn-primary"><?= t('إنشاء المشروع', 'Create Workspace') ?></button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
