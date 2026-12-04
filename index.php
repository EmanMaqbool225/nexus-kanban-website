


رمز PHP
index
<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('NexusBoard | منصة إدارة المشاريع الفرقية بنظام Kanban', 'NexusBoard | Agile Team Kanban & Sprint Platform');
$sliderInterval = (int)getSetting($pdo, 'slider_interval_ms', '4500');

$slides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
$totalTasks = (int)$pdo->query("SELECT COUNT(*) FROM kanban_tasks")->fetchColumn();
$doneTasks  = (int)$pdo->query("SELECT COUNT(*) FROM kanban_tasks WHERE column_status = 'done'")->fetchColumn();

require_once __DIR__ . '/includes/header.php';
?>

<style>
  /* Clean borderless typography directly over hero image without pill/badge or boxes */
  .saas-hero-section {
    position: relative;
    overflow: hidden;
  }
  .hero-stage {
    position: relative;
    width: 100%;
    height: 76vh;
    min-height: 540px;
    max-height: 760px;
    overflow: hidden;
    border-bottom: 1px solid var(--border-subtle);
    background: #0b0d12;
  }
  .carousel-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: scale(1.02);
    transition: opacity 0.85s ease, transform 1.4s ease, visibility 0.85s ease;
    z-index: 1;
  }
  .carousel-slide.active {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto;
    transform: scale(1);
    z-index: 3;
  }
  .slide-bg-image {
    position: absolute;
    inset: 0;
    z-index: 1;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .hero-mesh-overlay {
    position: absolute;
    inset: 0;
    z-index: 2;
    background:
      radial-gradient(circle at 20% 20%, rgba(99, 102, 241, 0.18), transparent 48%),
      linear-gradient(180deg, rgba(11, 13, 18, 0.25) 0%, rgba(11, 13, 18, 0.72) 100%);
  }
  .hero-content-wrap {
    position: relative;
    z-index: 10;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
  }
  .hero-content-wrap h1 {
    font-size: clamp(2rem, 4.2vw, 3.65rem);
    font-weight: 800;
    letter-spacing: -0.02em;
    max-width: 24ch;
    margin-bottom: 1rem;
    color: #ffffff !important;
    background: none !important;
    -webkit-text-fill-color: #ffffff !important;
    text-shadow: 0 4px 26px rgba(0, 0, 0, 0.7);
  }
  .hero-subtitle {
    font-size: clamp(1rem, 1.5vw, 1.15rem);
    color: rgba(248, 250, 252, 0.94) !important;
    max-width: 58ch;
    margin-bottom: 2rem;
    text-shadow: 0 2px 14px rgba(0, 0, 0, 0.65);
  }
  .hero-progress-dots {
    position: absolute;
    bottom: 1.75rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 20;
    display: flex;
    gap: 0.5rem;
  }
  .progress-dot {
    width: 24px;
    height: 3px;
    border: none;
    border-radius: 2px;
    background: rgba(255, 255, 255, 0.28);
    cursor: pointer;
    transition: all 0.3s;
  }
  .progress-dot.active {
    width: 44px;
    background: var(--accent-primary);
  }
  @media (max-width: 768px) {
    .hero-stage { height: 480px; min-height: 440px; }
  }
</style>

<!-- Pure Auto-Rotating Hero Showcase (Zero Arrows, Clean Minimalist Progress Dots) -->
<section class="saas-hero-section" id="intro-slider" data-interval="<?= $sliderInterval ?>">
  <div class="hero-stage" id="heroCarousel">
    <?php foreach ($slides as $idx => $slide):
      $sTitle = $LANG === 'en' ? $slide['title_en'] : $slide['title_ar'];
      $sSub   = $LANG === 'en' ? $slide['subtitle_en'] : $slide['subtitle_ar'];
      $sBtn   = $LANG === 'en' ? $slide['btn_en'] : $slide['btn_ar'];
    ?>
      <div class="carousel-slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
        <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($sTitle) ?>" class="slide-bg-image" />
        <div class="hero-mesh-overlay"></div>
        <div class="container-wide hero-content-wrap">
          <h1><?= htmlspecialchars($sTitle) ?></h1>
          <p class="hero-subtitle"><?= htmlspecialchars($sSub) ?></p>
          <div class="hero-cta-row">
            <a href="<?= htmlspecialchars($slide['button_link'] ?: 'board.php') ?>" class="btn btn-primary btn-lg">
              <?= htmlspecialchars($sBtn) ?>
            </a>
            <a href="login.php?demo=1" class="btn btn-glass btn-lg">
              <?= t('جرّب مساحة العمل بحساب Demo', 'Launch Live Demo Account') ?>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Clean Minimalist Line Dots Only (Zero Arrows) -->
    <div class="hero-progress-dots" id="heroDots">
      <?php foreach ($slides as $idx => $s): ?>
        <button type="button" class="progress-dot <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Live Workspace Metrics -->
<section class="metrics-band">
  <div class="container-wide">
    <div class="metrics-grid-4">
      <div class="metric-tile">
        <span class="metric-label"><?= t('المهام النشطة في السبرنت', 'Active Sprint Tasks') ?></span>
        <strong><?= $totalTasks ?></strong>
      </div>
      <div class="metric-tile">
        <span class="metric-label"><?= t('المهام المكتملة', 'Completed Deliverables') ?></span>
        <strong><?= $doneTasks ?></strong>
      </div>
      <div class="metric-tile">
        <span class="metric-label"><?= t('سرعة الفريق (Velocity)', 'Team Sprint Velocity') ?></span>
        <strong>34 pts</strong>
      </div>
      <div class="metric-tile">
        <span class="metric-label"><?= t('مزامنة قاعدة البيانات', 'Database Sync Latency') ?></span>
        <strong>&lt; 25ms</strong>
      </div>
    </div>
  </div>
</section>

<!-- Core Platform Capabilities -->
<section class="section-block">
  <div class="container-wide">
    <div class="section-heading center">
      <span class="kicker"><?= t('مصمم لفرق التطوير والمنتجات الحديثة', 'ENGINEERED FOR MODERN PRODUCT TEAMS') ?></span>
      <h2><?= t('كل ما يحتاجه فريقك لإدارة المشاريع بكفاءة عالية', 'Everything your squad needs to ship on schedule') ?></h2>
    </div>

    <div class="features-grid-3">
      <article class="bento-card">
        <div class="bento-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="6" height="18" rx="1"/><rect x="15" y="3" width="6" height="12" rx="1"/>
          </svg>
        </div>
        <h3><?= t('لوحة Kanban تفاعلية بالسحب والإفلات', 'Interactive Drag & Drop Kanban') ?></h3>
        <p><?= t('اسحب البطاقات بسلاسة بين أعمدة قائمة الانتظار، قيد التنفيذ، المراجعة، والمكتمل مع حفظ فوري في MySQL.', 'Drag task cards effortlessly across Backlog, In Progress, QA Review, and Done with instant MySQL persistence.') ?></p>
        <a href="board.php" class="bento-link"><?= t('انتقل إلى اللوحة', 'Open Kanban Board') ?></a>
      </article>

      <article class="bento-card">
        <div class="bento-icon cyan">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 20V10"/><path d="M12 20V4"/><path d="M6 20v-6"/>
          </svg>
        </div>
        <h3><?= t('تحليلات السبرنت ونقاط القصة', 'Sprint Velocity & Story Points') ?></h3>
        <p><?= t('تعرّف على توزيع المهام حسب الأولوية، عبء العمل لكل عضو في الفريق، ونسبة إنجاز السبرنت الحالي.', 'Visualize workload distribution by team member, priority breakdown, and overall sprint completion rate.') ?></p>
        <a href="analytics.php" class="bento-link"><?= t('استعرض التحليلات', 'Explore Analytics') ?></a>
      </article>

      <article class="bento-card">
        <div class="bento-icon emerald">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
          </svg>
        </div>
        <h3><?= t('واجهة ثنائية اللغة (عربي / English)', 'Seamless Bilingual AR / EN UI') ?></h3>
        <p><?= t('بدّل لغة الواجهة واتجاه التخطيط (RTL / LTR) بضغطة واحدة لتناسب الفرق المحلية والدولية.', 'Switch between Arabic (RTL) and English (LTR) with one click to support local and distributed global teams.') ?></p>
        <a href="projects.php" class="bento-link"><?= t('إدارة المشاريع', 'Manage Projects') ?></a>
      </article>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
جارٍ تحليل البيانات
