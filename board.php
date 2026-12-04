<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('لوحة Kanban التفاعلية | NexusBoard', 'Agile Kanban Board | NexusBoard');

$projects = $pdo->query("SELECT * FROM projects ORDER BY id ASC")->fetchAll();
$projectId = isset($_GET['project_id']) ? (int)$_GET['project_id'] : ($projects[0]['id'] ?? 1);

$activeProject = null;
foreach ($projects as $p) {
    if ((int)$p['id'] === $projectId) {
        $activeProject = $p;
        break;
    }
}

$tStmt = $pdo->prepare("SELECT * FROM kanban_tasks WHERE project_id = ? ORDER BY sort_order ASC, id DESC");
$tStmt->execute([$projectId]);
$allTasks = $tStmt->fetchAll();

$columns = [
    'backlog'     => ['ar' => 'قائمة المهام (Backlog)', 'en' => 'Backlog', 'dot' => '#94a3b8'],
    'in_progress' => ['ar' => 'قيد التنفيذ (In Progress)', 'en' => 'In Progress', 'dot' => '#6366f1'],
    'review'      => ['ar' => 'قيد المراجعة (QA Review)', 'en' => 'QA Review', 'dot' => '#f59e0b'],
    'done'        => ['ar' => 'مكتمل (Done)', 'en' => 'Done', 'dot' => '#10b981'],
];

$groupedTasks = ['backlog' => [], 'in_progress' => [], 'review' => [], 'done' => []];
foreach ($allTasks as $tk) {
    $st = $tk['column_status'];
    if (isset($groupedTasks[$st])) {
        $groupedTasks[$st][] = $tk;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="board-workspace">
  <div class="container-wide">
    <!-- Board Toolbar -->
    <div class="board-toolbar">
      <div>
        <div class="board-breadcrumb">
          <span class="project-key-pill" dir="ltr"><?= htmlspecialchars($activeProject['project_key'] ?? 'NX-CORE') ?></span>
          <span>•</span>
          <span><?= htmlspecialchars($activeProject['sprint_name'] ?? 'Sprint 14') ?></span>
        </div>
        <h1><?= htmlspecialchars($LANG === 'en' ? ($activeProject['name_en'] ?? '') : ($activeProject['name_ar'] ?? '')) ?></h1>
      </div>

      <div class="board-controls">
        <select id="projectSwitcher" onchange="location.href='board.php?project_id='+this.value">
          <?php foreach ($projects as $pr): ?>
            <option value="<?= (int)$pr['id'] ?>" <?= (int)$pr['id'] === $projectId ? 'selected' : '' ?>>
              <?= htmlspecialchars($LANG === 'en' ? $pr['name_en'] : $pr['name_ar']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <input type="text" id="boardSearchInput" placeholder="<?= t('تصفية البطاقات...', 'Filter cards...') ?>" style="max-width:210px;" />

        <button type="button" id="openNewTaskModalBtn" class="btn btn-primary">
          + <?= t('مهمة جديدة', 'New Task') ?>
        </button>
      </div>
    </div>

    <!-- 4-Column Kanban Board -->
    <div class="kanban-columns-grid" id="kanbanBoard" data-project-id="<?= $projectId ?>">
      <?php foreach ($columns as $colKey => $colMeta):
        $colTasks = $groupedTasks[$colKey];
      ?>
        <section class="kanban-column" data-status="<?= $colKey ?>">
          <header class="column-header">
            <div class="col-title-wrap">
              <span class="col-dot" style="background:<?= $colMeta['dot'] ?>;"></span>
              <h3><?= $LANG === 'en' ? $colMeta['en'] : $colMeta['ar'] ?></h3>
            </div>
            <span class="col-counter" id="count-<?= $colKey ?>"><?= count($colTasks) ?></span>
          </header>

          <div class="column-dropzone" data-status="<?= $colKey ?>">
            <?php foreach ($colTasks as $task):
              $tkTitle = $LANG === 'en' ? $task['title_en'] : $task['title_ar'];
              $tkDesc  = $LANG === 'en' ? $task['description_en'] : $task['description_ar'];
            ?>
              <article class="task-card"
                       draggable="true"
                       data-task-id="<?= (int)$task['id'] ?>"
                       data-search="<?= htmlspecialchars(mb_strtolower($tkTitle . ' ' . $task['task_code'] . ' ' . $task['assignee_name'])) ?>">
                <div class="task-card-top">
                  <span class="task-code" dir="ltr"><?= htmlspecialchars($task['task_code']) ?></span>
                  <span class="priority-badge prio-<?= htmlspecialchars($task['priority']) ?>">
                    <?= strtoupper(htmlspecialchars($task['priority'])) ?>
                  </span>
                </div>

                <h4><?= htmlspecialchars($tkTitle) ?></h4>
                <?php if ($tkDesc): ?>
                  <p class="task-desc"><?= htmlspecialchars($tkDesc) ?></p>
                <?php endif; ?>

                <div class="task-card-footer">
                  <div class="assignee-tag">
                    <span class="mini-avatar"><?= htmlspecialchars(mb_substr($task['assignee_name'], 0, 2)) ?></span>
                    <span><?= htmlspecialchars($task['assignee_name']) ?></span>
                  </div>
                  <div class="task-meta-right">
                    <span class="sp-badge" title="Story Points"><?= (int)$task['story_points'] ?> pts</span>
                    <button type="button" class="del-task-btn" data-id="<?= (int)$task['id'] ?>" title="<?= t('حذف', 'Delete') ?>">×</button>
                  </div>
                </div>

                <!-- Quick Status Selector for Touch / Mobile Accessibility -->
                <div class="mobile-status-bar">
                  <select class="quick-move-select" data-id="<?= (int)$task['id'] ?>" aria-label="Move Task">
                    <option value="backlog" <?= $colKey === 'backlog' ? 'selected' : '' ?>>Backlog</option>
                    <option value="in_progress" <?= $colKey === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="review" <?= $colKey === 'review' ? 'selected' : '' ?>>QA Review</option>
                    <option value="done" <?= $colKey === 'done' ? 'selected' : '' ?>>Done</option>
                  </select>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<!-- Create New Task Modal -->
<div class="modal-overlay" id="newTaskModal" hidden>
  <div class="modal-card">
    <div class="modal-head">
      <h3><?= t('إضافة مهمة جديدة للوحة', 'Create New Sprint Task') ?></h3>
      <button type="button" class="close-modal-btn" id="closeNewTaskModalBtn">×</button>
    </div>
    <form id="createTaskForm">
      <input type="hidden" name="project_id" value="<?= $projectId ?>" />
      <div class="form-group">
        <label><?= t('عنوان المهمة (بالعربية)', 'Task Title (Arabic)') ?> <span class="req">*</span></label>
        <input type="text" name="title_ar" required placeholder="مثال: تحسين سرعة استعلامات قاعدة البيانات" />
      </div>
      <div class="form-group">
        <label><?= t('عنوان المهمة (بالإنجليزية)', 'Task Title (English)') ?> <span class="req">*</span></label>
        <input type="text" name="title_en" dir="ltr" required placeholder="e.g., Optimize MySQL composite indexes" />
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label><?= t('العمود المبدئي', 'Initial Column') ?></label>
          <select name="column_status">
            <option value="backlog">Backlog</option>
            <option value="in_progress">In Progress</option>
            <option value="review">QA Review</option>
            <option value="done">Done</option>
          </select>
        </div>
        <div class="form-group">
          <label><?= t('الأولوية', 'Priority') ?></label>
          <select name="priority">
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
            <option value="critical">Critical</option>
          </select>
        </div>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label><?= t('المسؤول عن المهمة', 'Assignee') ?></label>
          <input type="text" name="assignee_name" value="Rayan H." required />
        </div>
        <div class="form-group">
          <label><?= t('نقاط القصة (Story Points)', 'Story Points') ?></label>
          <input type="number" name="story_points" value="3" min="1" max="21" />
        </div>
      </div>
      <div class="form-group">
        <label><?= t('وصف تفصيلي (اختياري)', 'Description (Optional)') ?></label>
        <textarea name="description_ar" rows="2"></textarea>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg"><?= t('إضافة البطاقة للوحة', 'Add Card to Board') ?></button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
