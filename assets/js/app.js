/**
 * NexusBoard — Bilingual Agile Kanban Drag & Drop Controller
 */
(function () {
  "use strict";

  const isEn = window.APP_LANG === "en";
  const toastEl = document.getElementById("toastNotification");
  let toastTimer;

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2500);
  }

  // 1. Auto-Rotating Hero Carousel (Zero Arrows, Clean Progress Dots)
  const sliderSection = document.getElementById("intro-slider");
  const slides = Array.from(document.querySelectorAll(".carousel-slide"));
  const dots = Array.from(document.querySelectorAll(".progress-dot"));

  let currentSlideIdx = 0;
  let sliderTimer = null;
  const intervalMs = sliderSection ? parseInt(sliderSection.dataset.interval || "4500", 10) : 4500;

  function goToSlide(index) {
    if (slides.length === 0) return;
    currentSlideIdx = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle("active", i === currentSlideIdx));
    dots.forEach((d, i) => d.classList.toggle("active", i === currentSlideIdx));
  }

  function startAutoSlide() {
    if (slides.length <= 1) return;
    if (sliderTimer) clearInterval(sliderTimer);
    sliderTimer = setInterval(() => goToSlide(currentSlideIdx + 1), intervalMs);
  }

  if (slides.length > 0) {
    startAutoSlide();
    dots.forEach((dot) => {
      dot.addEventListener("click", () => {
        goToSlide(parseInt(dot.dataset.slide, 10));
        startAutoSlide();
      });
    });
  }

  // 2. Interactive Drag & Drop Kanban Board (board.php)
  const kanbanBoard = document.getElementById("kanbanBoard");
  let draggedCard = null;

  function updateColumnCounters() {
    ["backlog", "in_progress", "review", "done"].forEach((st) => {
      const zone = document.querySelector(`.column-dropzone[data-status="${st}"]`);
      const badge = document.getElementById(`count-${st}`);
      if (zone && badge) {
        badge.textContent = zone.querySelectorAll(".task-card").length;
      }
    });
  }

  async function persistTaskMove(taskId, newStatus) {
    try {
      const res = await fetch("api/tasks.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "move",
          task_id: taskId,
          column_status: newStatus
        })
      });
      const data = await res.json();
      if (data.success) {
        showToast(isEn ? "Task status synced to database" : "تم تحديث حالة المهمة في قاعدة البيانات");
      }
    } catch (err) {
      showToast(isEn ? "Sync failed" : "تعذر الاتصال بالخادم");
    }
  }

  if (kanbanBoard) {
    document.querySelectorAll(".task-card").forEach((card) => {
      card.addEventListener("dragstart", () => {
        draggedCard = card;
        setTimeout(() => card.classList.add("dragging"), 0);
      });

      card.addEventListener("dragend", () => {
        card.classList.remove("dragging");
        draggedCard = null;
      });
    });

    document.querySelectorAll(".column-dropzone").forEach((zone) => {
      zone.addEventListener("dragover", (e) => {
        e.preventDefault();
        zone.classList.add("drag-over");
      });

      zone.addEventListener("dragleave", () => {
        zone.classList.remove("drag-over");
      });

      zone.addEventListener("drop", (e) => {
        e.preventDefault();
        zone.classList.remove("drag-over");
        if (!draggedCard) return;

        const newStatus = zone.dataset.status;
        const taskId = draggedCard.dataset.taskId;
        zone.appendChild(draggedCard);

        const mobileSel = draggedCard.querySelector(".quick-move-select");
        if (mobileSel) mobileSel.value = newStatus;

        updateColumnCounters();
        persistTaskMove(taskId, newStatus);
      });
    });

    // Quick Move Select (Mobile / Touch Devices)
    kanbanBoard.addEventListener("change", (e) => {
      const sel = e.target.closest(".quick-move-select");
      if (!sel) return;
      const taskId = sel.dataset.id;
      const newStatus = sel.value;
      const card = sel.closest(".task-card");
      const targetZone = document.querySelector(`.column-dropzone[data-status="${newStatus}"]`);
      if (card && targetZone) {
        targetZone.appendChild(card);
        updateColumnCounters();
        persistTaskMove(taskId, newStatus);
      }
    });

    // Delete Task
    kanbanBoard.addEventListener("click", async (e) => {
      const delBtn = e.target.closest(".del-task-btn");
      if (!delBtn) return;
      const confirmMsg = isEn ? "Delete this task permanently?" : "هل تريد حذف هذه المهمة نهائياً؟";
      if (!confirm(confirmMsg)) return;

      const res = await fetch("api/tasks.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "delete_task", id: delBtn.dataset.id })
      });
      const data = await res.json();
      if (data.success) {
        delBtn.closest(".task-card").remove();
        updateColumnCounters();
        showToast(isEn ? "Task deleted" : "تم حذف المهمة");
      }
    });

    // Search Filter
    const searchInput = document.getElementById("boardSearchInput");
    if (searchInput) {
      searchInput.addEventListener("input", () => {
        const q = searchInput.value.trim().toLowerCase();
        document.querySelectorAll(".task-card").forEach((c) => {
          c.style.display = c.dataset.search.includes(q) ? "" : "none";
        });
      });
    }
  }

  // 3. New Task Modal (board.php)
  const newTaskModal = document.getElementById("newTaskModal");
  const openNewTaskBtn = document.getElementById("openNewTaskModalBtn");
  const closeNewTaskBtn = document.getElementById("closeNewTaskModalBtn");
  const createTaskForm = document.getElementById("createTaskForm");

  if (openNewTaskBtn && newTaskModal) {
    openNewTaskBtn.addEventListener("click", () => { newTaskModal.hidden = false; });
  }
  if (closeNewTaskBtn && newTaskModal) {
    closeNewTaskBtn.addEventListener("click", () => { newTaskModal.hidden = true; });
  }
  if (createTaskForm) {
    createTaskForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(createTaskForm);
      const res = await fetch("api/tasks.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "create_task",
          project_id: fd.get("project_id"),
          title_ar: fd.get("title_ar"),
          title_en: fd.get("title_en"),
          column_status: fd.get("column_status"),
          priority: fd.get("priority"),
          assignee_name: fd.get("assignee_name"),
          story_points: fd.get("story_points"),
          description_ar: fd.get("description_ar")
        })
      });
      const data = await res.json();
      if (data.success) location.reload();
      else showToast(data.message || "Error");
    });
  }

  // 4. Create Project Form (projects.php)
  const createProjForm = document.getElementById("createProjectForm");
  if (createProjForm) {
    createProjForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(createProjForm);
      const res = await fetch("api/tasks.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "create_project",
          name_ar: fd.get("name_ar"),
          name_en: fd.get("name_en"),
          project_key: fd.get("project_key"),
          sprint_name: fd.get("sprint_name")
        })
      });
      const data = await res.json();
      if (data.success) location.href = "board.php?project_id=" + data.id;
      else showToast(data.message || "Error");
    });
  }

  // 5. Login Form (login.php)
  const userLoginForm = document.getElementById("userLoginForm");
  if (userLoginForm) {
    userLoginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(userLoginForm);
      const res = await fetch("api/auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "login", email: fd.get("email"), password: fd.get("password") })
      });
      const data = await res.json();
      if (data.success) location.href = "board.php";
      else showToast(data.message);
    });
  }

  // Mobile Menu
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mainNav = document.getElementById("mainNav");
  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener("click", () => mainNav.classList.toggle("open"));
  }
})();
