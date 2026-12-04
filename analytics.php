<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('تحليلات السبرنت والأداء | NexusBoard', 'Sprint Analytics & Velocity | NexusBoard');

$byStatus = $pdo->query("SELECT column_status, COUNT(*) AS cnt, COALESCE(SUM(story_points),0) AS pts FROM kanban_tasks GROUP BY column_status")->fetchAll();
$byMember = $pdo->query("SELECT assignee_name, COUNT(*) AS cnt, COALESCE(SUM(story_points),0) AS pts FROM kanban_tasks GROUP BY assignee_name ORDER BY pts DESC")->fetchAll();
$byPrio   = $pdo->query("SELECT priority, COUNT(*) AS cnt FROM kanban_tasks GROUP BY priority")->fetchAll();

$totalTasks = array_sum(array_column($byStatus, 'cnt'));

require_once __DIR__ . '/includes/header.php';
?>

<main class="section-block">
  <div class="container-wide">
    <div class="section-heading">
      <div>
        <span class="kicker"><?= t('ذكاء الأعمال الهندسية', 'ENGINEERING TELEMETRY') ?></span>
        <h1><?= t('تحليلات السبرنت وتوزيع نقاط القصة', 'Sprint Velocity & Team Workload Analytics') ?></h1>
      </div>
    </div>

    <div class="projects-grid-2">
      <!-- Status Breakdown -->
      <div class="bento-card">
        <h3 style="margin-bottom:1.25rem;"><?= t('توزيع المهام حسب المرحلة', 'Tasks by Workflow Stage') ?></h3>
        <?php foreach ($byStatus as $st):
          $pct = $totalTasks > 0 ? round(($st['cnt'] / $totalTasks) * 100) : 0;
        ?>
          <div class="progress-wrap" style="margin-bottom:1rem;">
            <div class="progress-labels">
              <strong style="text-transform:uppercase;"><?= htmlspecialchars($st['column_status']) ?></strong>
              <span><?= (int)$st['cnt'] ?> <?= t('مهام', 'tasks') ?> (<?= (int)$st['pts'] ?> pts • <?= $pct ?>%)</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill" style="width:<?= $pct ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Team Member Workload -->
      <div class="bento-card">
        <h3 style="margin-bottom:1.25rem;"><?= t('نقاط القصة المنجزة والمسندة لكل عضو', 'Story Points by Squad Member') ?></h3>
        <?php foreach ($byMember as $m):
          $pct = $totalTasks > 0 ? min(100, round(($m['cnt'] / $totalTasks) * 100)) : 0;
        ?>
          <div class="progress-wrap" style="margin-bottom:1rem;">
            <div class="progress-labels">
              <strong><?= htmlspecialchars($m['assignee_name']) ?></strong>
              <span><?= (int)$m['pts'] ?> Story Points (<?= (int)$m['cnt'] ?> <?= t('مهام', 'tasks') ?>)</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill cyan" style="width:<?= $pct ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
