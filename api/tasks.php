<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';

if ($action === 'move') {
    $taskId = (int)($input['task_id'] ?? 0);
    $status = $input['column_status'] ?? '';
    if ($taskId > 0 && in_array($status, ['backlog', 'in_progress', 'review', 'done'], true)) {
        $pdo->prepare("UPDATE kanban_tasks SET column_status = ? WHERE id = ?")->execute([$status, $taskId]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'create_task') {
    $projectId = (int)($input['project_id'] ?? 1);
    $titleAr   = trim($input['title_ar'] ?? '');
    $titleEn   = trim($input['title_en'] ?? $titleAr);
    $descAr    = trim($input['description_ar'] ?? '');
    $descEn    = trim($input['description_en'] ?? $descAr);
    $status    = in_array($input['column_status'] ?? 'backlog', ['backlog', 'in_progress', 'review', 'done'], true) ? $input['column_status'] : 'backlog';
    $priority  = in_array($input['priority'] ?? 'medium', ['low', 'medium', 'high', 'critical'], true) ? $input['priority'] : 'medium';
    $assignee  = trim($input['assignee_name'] ?? 'Rayan H.');
    $points    = max(1, (int)($input['story_points'] ?? 3));

    if ($titleAr === '') {
        echo json_encode(['success' => false, 'message' => 'Task title is required.']);
        exit;
    }

    $code = 'TSK-' . random_int(200, 999);
    $ins = $pdo->prepare("
        INSERT INTO kanban_tasks (project_id, task_code, title_ar, title_en, description_ar, description_en, column_status, priority, assignee_name, story_points)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $ins->execute([$projectId, $code, $titleAr, $titleEn, $descAr, $descEn, $status, $priority, $assignee, $points]);
    echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
    exit;
}

if ($action === 'delete_task') {
    $id = (int)($input['id'] ?? 0);
    if ($id > 0) {
        $pdo->prepare("DELETE FROM kanban_tasks WHERE id = ?")->execute([$id]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'create_project') {
    $nameAr = trim($input['name_ar'] ?? '');
    $nameEn = trim($input['name_en'] ?? $nameAr);
    $key    = strtoupper(preg_replace('/[^A-Za-z0-9\-]/', '', trim($input['project_key'] ?? 'PRJ')));
    $sprint = trim($input['sprint_name'] ?? 'Sprint 01');

    if ($nameAr === '' || $key === '') {
        echo json_encode(['success' => false, 'message' => 'Project name and key are required.']);
        exit;
    }

    $ins = $pdo->prepare("INSERT INTO projects (project_key, name_ar, name_en, sprint_name) VALUES (?, ?, ?, ?)");
    $ins->execute([$key, $nameAr, $nameEn, $sprint]);
    echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
