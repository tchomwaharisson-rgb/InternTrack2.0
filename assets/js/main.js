// Main application script
document.addEventListener("DOMContentLoaded", function () {
  // Initialize tooltips
  initTooltips();

  // Initialize form validation
  initFormValidation();

  // Initialize data tables
  initDataTables();
});

function initTooltips() {
  document.querySelectorAll("[data-tooltip]").forEach((element) => {
    element.addEventListener("mouseenter", function (e) {
      const tooltip = document.createElement("div");
      tooltip.className = "tooltip";
      tooltip.textContent = this.dataset.tooltip;
      document.body.appendChild(tooltip);

      const rect = this.getBoundingClientRect();
      tooltip.style.left =
        rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + "px";
      tooltip.style.top = rect.bottom + 8 + "px";
    });

    element.addEventListener("mouseleave", function () {
      document.querySelector(".tooltip")?.remove();
    });
  });
}

function initFormValidation() {
  document.querySelectorAll("form[data-validate]").forEach((form) => {
    form.addEventListener("submit", function (e) {
      let isValid = true;

      this.querySelectorAll("[required]").forEach((field) => {
        if (!field.value.trim()) {
          isValid = false;
          field.classList.add("error");

          const error = document.createElement("span");
          error.className = "error-message";
          error.textContent = "This field is required";
          field.parentElement.appendChild(error);
        }
      });

      if (!isValid) {
        e.preventDefault();
      }
    });

    form.querySelectorAll("[required]").forEach((field) => {
      field.addEventListener("input", function () {
        this.classList.remove("error");
        this.parentElement.querySelector(".error-message")?.remove();
      });
    });
  });
}

function initDataTables() {
  document.querySelectorAll(".data-table").forEach((table) => {
    // Add search functionality
    const searchInput = document.createElement("input");
    searchInput.type = "text";
    searchInput.placeholder = "Search...";
    searchInput.className = "table-search";
    searchInput.addEventListener("input", function () {
      const searchText = this.value.toLowerCase();
      table.querySelectorAll("tbody tr").forEach((row) => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchText) ? "" : "none";
      });
    });

    table.parentElement.insertBefore(searchInput, table);
  });
}

// Notification system
class NotificationSystem {
  constructor() {
    this.container = document.createElement("div");
    this.container.className = "notification-container";
    document.body.appendChild(this.container);
  }

  show(message, type = "info", duration = 5000) {
    const notification = document.createElement("div");
    notification.className = `notification notification-${type}`;
    notification.textContent = message;

    const closeBtn = document.createElement("button");
    closeBtn.className = "notification-close";
    closeBtn.innerHTML = "×";
    closeBtn.addEventListener("click", () => this.remove(notification));

    notification.appendChild(closeBtn);
    this.container.appendChild(notification);

    setTimeout(() => this.remove(notification), duration);
  }

  remove(notification) {
    notification.style.opacity = "0";
    notification.style.transform = "translateX(100%)";
    setTimeout(() => notification.remove(), 300);
  }
}

const notifications = new NotificationSystem();

// API Helper
class API {
  static async request(endpoint, options = {}) {
    try {
      const response = await fetch(endpoint, {
        ...options,
        headers: {
          "Content-Type": "application/json",
          ...options.headers,
        },
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || "An error occurred");
      }

      return data;
    } catch (error) {
      notifications.show(error.message, "error");
      throw error;
    }
  }

  static get(endpoint) {
    return this.request(endpoint);
  }

  static post(endpoint, data) {
    return this.request(endpoint, {
      method: "POST",
      body: JSON.stringify(data),
    });
  }
}

// Export for use in other scripts
window.API = API;
window.notifications = notifications;
