<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle Language Toggle (?lang=ar or ?lang=en)
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'ar';
$DIR  = $LANG === 'en' ? 'ltr' : 'rtl';

function t(string $ar, string $en): string {
    global $LANG;
    return $LANG === 'en' ? $en : $ar;
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '';
$DB_NAME = 'eman-pro_nexus-kanban_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role_title VARCHAR(120) DEFAULT 'Product Lead',
            avatar_initials VARCHAR(10) DEFAULT 'NX',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS hero_slides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            subtitle_ar TEXT,
            subtitle_en TEXT,
            btn_ar VARCHAR(100) DEFAULT 'افتح لوحة Kanban',
            btn_en VARCHAR(100) DEFAULT 'Open Kanban Board',
            button_link VARCHAR(255) DEFAULT 'board.php',
            image_path VARCHAR(255) NOT NULL,
            sort_order INT DEFAULT 1,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS projects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            project_key VARCHAR(20) NOT NULL UNIQUE,
            name_ar VARCHAR(200) NOT NULL,
            name_en VARCHAR(200) NOT NULL,
            description_ar TEXT,
            description_en TEXT,
            sprint_name VARCHAR(100) DEFAULT 'Sprint 14 — Q4 Release',
            status VARCHAR(50) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS kanban_tasks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            project_id INT NOT NULL,
            task_code VARCHAR(30) NOT NULL UNIQUE,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            description_ar TEXT,
            description_en TEXT,
            column_status ENUM('backlog', 'in_progress', 'review', 'done') DEFAULT 'backlog',
            priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
            assignee_name VARCHAR(120) DEFAULT 'Sara M.',
            story_points INT DEFAULT 3,
            due_date DATE NULL,
            sort_order INT DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX (project_id)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    // Default Admin (admin / admin123)
    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Workspace Administrator']);
    }

    // Demo Account (lead@nexus.io / demo1234)
    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['lead@nexus.io']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role_title, avatar_initials) VALUES (?, ?, ?, ?, ?)")
            ->execute(['ريان الحربي — Rayan Al-Harbi', 'lead@nexus.io', password_hash('demo1234', PASSWORD_DEFAULT), 'Agile Product Lead', 'RH']);
    }

    // Seed 5 High-Tech Engineering & Product Hero Slides
    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $insSlide = $pdo->prepare("INSERT INTO hero_slides (title_ar, title_en, subtitle_ar, subtitle_en, btn_ar, btn_en, button_link, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $slidesSeed = [
            [
                'أدِر مشاريع فريقك الهندسي بسرعة ودقة نظام Kanban',
                'Ship Products Faster with Precision Agile Kanban Boards',
                'لوحة عمل تفاعلية تدعم السحب والإفلات الفوري، تتبع السبرنت، وتوزيع المهام باللغتين العربية والإنجليزية.',
                'Interactive drag-and-drop workflow, real-time sprint velocity, and bilingual team collaboration.',
                'افتح لوحة المهام',
                'Launch Kanban Board',
                'board.php',
                'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=85',
                1
            ],
            [
                'رؤية شاملة لتقدم السبرنت ومؤشرات الأداء اللحظية',
                'Real-Time Sprint Velocity & Bottleneck Analytics',
                'راقب توزيع المهام حسب الأولوية، نقاط القصة (Story Points)، ومعدل الإنجاز لكل عضو في الفريق.',
                'Track task distribution by priority, story points, and completion velocity across your engineering squad.',
                'استعرض التحليلات',
                'View Sprint Analytics',
                'analytics.php',
                'https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=1600&q=85',
                2
            ],
            [
                'تعاون سلس للفرق البرمجية والتصميم عن بُعد',
                'Built for High-Velocity Engineering & Design Teams',
                'مساحات عمل منظمة لكل مشروع مع صلاحيات واضحة وتحديث فوري لحالة كل بطاقة في قاعدة البيانات.',
                'Dedicated project workspaces with instant MySQL persistence and clean executive UI.',
                'استكشف المشاريع',
                'Explore Projects',
                'projects.php',
                'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1600&q=85',
                3
            ],
            [
                'تخطيط السبرنت وإدارة الأولويات بدون تعقيد',
                'Zero-Friction Sprint Planning & Backlog Grooming',
                'رتّب المهام الحرجة وعالية الأولوية بلمسة واحدة واضمن تسليم الإصدارات في موعدها المحدد.',
                'Prioritize critical blockers and ship releases on schedule with crystal-clear task cards.',
                'جرّب بحساب Demo',
                'Try Demo Workspace',
                'login.php?demo=1',
                'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=85',
                4
            ]
        ];
        foreach ($slidesSeed as $s) {
            $insSlide->execute($s);
        }
    }

    // Seed Projects & Kanban Tasks
    if ((int)$pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn() === 0) {
        $insP = $pdo->prepare("INSERT INTO projects (project_key, name_ar, name_en, description_ar, description_en, sprint_name) VALUES (?, ?, ?, ?, ?, ?)");
        $insP->execute([
            'NX-CORE',
            'منصة السحابة والأمن السيبراني v3.0',
            'Cloud & Zero-Trust Platform v3.0',
            'تطوير البنية التحتية السحابية، بوابة المصادقة الموحدة، ولوحة مراقبة الأداء.',
            'Core cloud infrastructure, unified SSO authentication gateway, and real-time telemetry.',
            'Sprint 14 — Core Release'
        ]);
        $p1 = (int)$pdo->lastInsertId();

        $insP->execute([
            'NX-MOB',
            'تطبيق الهواتف الذكية للعملاء',
            'iOS & Android Flagship App',
            'تصميم واجهات المستخدم الحديثة وربط الإشعارات الفورية والدفع الإلكتروني.',
            'Modern mobile UI/UX overhaul, push notifications engine, and instant checkout.',
            'Sprint 08 — Mobile Beta'
        ]);
        $p2 = (int)$pdo->lastInsertId();

        $insT = $pdo->prepare("INSERT INTO kanban_tasks (project_id, task_code, title_ar, title_en, description_ar, description_en, column_status, priority, assignee_name, story_points, due_date, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, DATE_ADD(CURDATE(), INTERVAL ? DAY), ?)");

        $tasksSeed = [
            [$p1, 'NX-101', 'تصميم مخطط قاعدة البيانات العلائقية', 'Design Multi-Tenant Relational DB Schema', 'هيكلة الجداول والفهارس لدعم ملايين السجلات بسرعة استجابة عالية.', 'Structure tables and composite indexes for high-throughput multi-tenant queries.', 'done', 'high', 'Rayan H.', 5, -2, 1],
            [$p1, 'NX-102', 'تطوير واجهة برمجة المصادقة JWT & OAuth2', 'Implement JWT & OAuth2 Auth API', 'تأمين نقاط النهاية وتشفير جلسات المستخدمين وفق معايير OWASP.', 'Secure API endpoints and encrypted session tokens following OWASP guidelines.', 'done', 'critical', 'Sara M.', 8, -1, 2],
            [$p1, 'NX-103', 'بناء لوحة Kanban التفاعلية بالسحب والإفلات', 'Build Interactive Drag & Drop Kanban Board', 'تمكين نقل البطاقات بين الأعمدة وحفظ الترتيب تلقائياً في الخادم.', 'Enable smooth card drag-and-drop across columns with instant MySQL sync.', 'in_progress', 'high', 'Omar K.', 5, 2, 1],
            [$p1, 'NX-104', 'اختبار الأداء والضغط على الخادم', 'API Load & Latency Benchmarking', 'محاكاة 10,000 طلب متزامن وقياس زمن الاستجابة.', 'Simulate 10k concurrent requests and optimize slow queries.', 'in_progress', 'medium', 'Lina A.', 3, 3, 2],
            [$p1, 'NX-105', 'مراجعة الكود وتدقيق الثغرات الأمنية', 'Security Code Audit & Penetration Check', 'فحص مدخلات النماذج وحماية CSRF قبل الإطلاق الرسمي.', 'Audit form sanitization and CSRF protections prior to production release.', 'review', 'critical', 'Sara M.', 5, 1, 1],
            [$p1, 'NX-106', 'إعداد التوثيق البرمجي API Documentation', 'Write OpenAPI / Swagger Documentation', 'توثيق جميع مسارات API مع أمثلة JSON للمطورين.', 'Document all REST endpoints with request/response payloads.', 'backlog', 'low', 'Tariq N.', 2, 5, 1],
            [$p1, 'NX-107', 'تكامل نظام التنبيهات الفورية عبر البريد', 'Automated Webhook & Email Alerts', 'إرسال إشعار تلقائي عند انتقال المهمة إلى مرحلة المراجعة.', 'Trigger automated alerts when tasks move to QA Review.', 'backlog', 'medium', 'Rayan H.', 3, 6, 2],
            [$p2, 'MOB-201', 'تصميم شاشات الوضع الليلي للتطبيق', 'Mobile Dark Mode Design System', 'توحيد الألوان والخطوط لشاشات iOS و Android.', 'Unify color tokens and typography across mobile screens.', 'in_progress', 'high', 'Lina A.', 5, 4, 1],
        ];
        foreach ($tasksSeed as $tk) {
            $insT->execute($tk);
        }
    }

    $defaults = [
        'site_name' => 'NexusBoard — Agile Kanban Platform',
        'slider_interval_ms' => '4500'
    ];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string)$val : $default;
}
