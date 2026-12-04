  <footer class="site-footer">
    <div class="container-wide footer-inner">
      <div class="footer-brand">
        <strong style="font-size:1.25rem; color:#fff;">NexusBoard</strong>
        <p><?= t('منصة احترافية لإدارة المشاريع البرمجية والفرق الرشيقة بنظام Kanban مع دعم كامل للغتين العربية والإنجليزية.', 'Enterprise Agile project management and Kanban workflow platform engineered for high-velocity product teams.') ?></p>
      </div>
      <div class="footer-links">
        <div>
          <h4><?= t('مساحة العمل', 'Workspace') ?></h4>
          <a href="board.php"><?= t('لوحة المهام Kanban', 'Interactive Kanban Board') ?></a>
          <a href="projects.php"><?= t('إدارة المشاريع', 'Projects Directory') ?></a>
          <a href="analytics.php"><?= t('تقارير السبرنت', 'Sprint Velocity & Analytics') ?></a>
        </div>
        <div>
          <h4><?= t('الحساب والتجربة', 'Account & Demo') ?></h4>
          <a href="login.php?demo=1"><?= t('دخول فوري بحساب Demo', 'One-Click Demo Account') ?></a>
          <a href="login.php"><?= t('تسجيل الدخول', 'Sign In / Register') ?></a>
        </div>
      </div>
    </div>
    <div class="container-wide footer-bottom">
      <p>© 2026 NexusBoard Inc. <?= t('جميع الحقوق محفوظة.', 'All rights reserved.') ?></p>
    </div>
  </footer>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script>
    window.APP_LANG = <?= json_encode($LANG) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
