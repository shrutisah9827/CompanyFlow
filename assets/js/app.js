/**
 * CompanyFlow UI Script
 * Handles theme, charts, sidebar, and login helpers.
 */

const themeStorageKey = "companyflowTheme";

document.addEventListener("DOMContentLoaded", () => {
  initTheme();
  initThemeButtons();
  initCharts();
  initSidebarToggle();
  initDemoLoginButtons();
});

function initTheme() {
  const savedTheme = localStorage.getItem(themeStorageKey) || "light";
  if (savedTheme === "dark") {
    document.body.classList.add("dark");
  }
  updateThemeToggleText();
}

function toggleDarkMode() {
  const isDark = document.body.classList.toggle("dark");
  localStorage.setItem(themeStorageKey, isDark ? "dark" : "light");
  updateThemeToggleText();
}

function updateThemeToggleText() {
  const label = document.body.classList.contains("dark")
    ? "☀️ Light"
    : "🌙 Dark";
  document
    .querySelectorAll(".theme-toggle, .theme-toggle-btn")
    .forEach((button) => {
      if (button.tagName.toLowerCase() === "button") {
        button.textContent = label;
      } else {
        button.innerText = label;
      }
    });
}

function initThemeButtons() {
  document
    .querySelectorAll(".theme-toggle, .theme-toggle-btn")
    .forEach((button) => {
      button.addEventListener("click", (event) => {
        event.preventDefault();
        toggleDarkMode();
      });
    });
}

function initCharts() {
  document.querySelectorAll(".bar-chart .bar-fill").forEach((bar) => {
    const percent = parseFloat(bar.dataset.progress) || 0;
    bar.style.width = "0%";
    setTimeout(() => {
      bar.style.width = `${Math.min(100, percent)}%`;
    }, 50);
  });

  document.querySelectorAll(".donut-chart").forEach((chart) => {
    const pending = parseFloat(chart.dataset.pending) || 0;
    const approved = parseFloat(chart.dataset.approved) || 0;
    const rejected = parseFloat(chart.dataset.rejected) || 0;
    const total = pending + approved + rejected || 1;
    const pendingAngle = (pending / total) * 360;
    const approvedAngle = (approved / total) * 360;
    const rejectedAngle = (rejected / total) * 360;
    chart.style.background = `conic-gradient(
            var(--warning) 0deg ${pendingAngle}deg,
            var(--success) ${pendingAngle}deg ${pendingAngle + approvedAngle}deg,
            var(--error) ${pendingAngle + approvedAngle}deg 360deg
        )`;
  });
}

function initSidebarToggle() {
  const toggleButton = document.querySelector(".sidebar-toggle");
  const sidebar = document.querySelector(".sidebar");

  if (!toggleButton || !sidebar) {
    return;
  }

  toggleButton.addEventListener("click", () => {
    sidebar.classList.toggle("open");
  });

  document.addEventListener("click", (event) => {
    if (
      !sidebar.contains(event.target) &&
      !toggleButton.contains(event.target) &&
      sidebar.classList.contains("open")
    ) {
      sidebar.classList.remove("open");
    }
  });
}

function initDemoLoginButtons() {
  const buttons = document.querySelectorAll("[data-demo-email]");
  const emailInput = document.querySelector("#email");
  const passwordInput = document.querySelector("#password");

  if (!buttons.length || !emailInput || !passwordInput) {
    return;
  }

  buttons.forEach((button) => {
    button.addEventListener("click", () => {
      emailInput.value = button.dataset.demoEmail;
      passwordInput.value = button.dataset.demoPassword;
      document
        .querySelectorAll(".demo-tab")
        .forEach((tab) => tab.classList.remove("active"));
      button.classList.add("active");
    });
  });
}

function confirmAction(message) {
  return window.confirm(message);
}

window.toggleDarkMode = toggleDarkMode;
window.confirmAction = confirmAction;
window.showReviewModal = window.showReviewModal || function () {};
window.hideReviewModal = window.hideReviewModal || function () {};
window.toggleSidebar = () => {
  const sidebar = document.querySelector(".sidebar");
  if (sidebar) sidebar.classList.toggle("open");
};

const style = document.createElement("style");
style.textContent = `
    @keyframes progressFill {
        from { width: 0%; }
        to { width: var(--target-width, 45%); }
    }
`;
document.head.appendChild(style);

window.CompanyFlow = {
  toggleDarkMode,
  confirmAction,
};
