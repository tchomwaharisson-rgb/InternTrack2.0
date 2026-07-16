// Dashboard specific functionality
class Dashboard {
  constructor() {
    this.autoRefreshInterval = null;
    this.init();
  }

  init() {
    this.initAutoRefresh();
    this.initCharts();
    this.initRealTimeUpdates();
  }

  initAutoRefresh() {
    // Refresh dashboard every 30 seconds
    this.autoRefreshInterval = setInterval(() => {
      this.refreshDashboard();
    }, 30000);
  }

  refreshDashboard() {
    // Update status cards
    this.updateStatusCards();

    // Update activity feed
    this.updateActivityFeed();

    // Update notifications
    this.updateNotifications();
  }

  async updateStatusCards() {
    try {
      const response = await API.get("/api/dashboard/status");
      const data = await response.json();

      if (data.success) {
        this.renderStatusCards(data.data);
      }
    } catch (error) {
      console.error("Failed to update status cards:", error);
    }
  }

  renderStatusCards(data) {
    // Update each status card with new data
    Object.keys(data).forEach((key) => {
      const card = document.querySelector(`.status-card[data-key="${key}"]`);
      if (card) {
        const value = card.querySelector(".status-text");
        if (value) {
          value.textContent = data[key];
        }
      }
    });
  }

  async updateActivityFeed() {
    try {
      const response = await API.get("/api/dashboard/activity");
      const data = await response.json();

      if (data.success) {
        this.renderActivityFeed(data.data);
      }
    } catch (error) {
      console.error("Failed to update activity feed:", error);
    }
  }

  renderActivityFeed(activities) {
    const container = document.querySelector(".activity-timeline");
    if (!container) return;

    container.innerHTML = activities
      .map(
        (activity) => `
            <div class="activity-item">
                <div class="activity-time">${activity.time}</div>
                <div class="activity-content">
                    <span class="activity-type">${activity.type}</span>
                    <span class="activity-description">${activity.description}</span>
                </div>
            </div>
        `,
      )
      .join("");
  }

  async updateNotifications() {
    try {
      const response = await API.get("/api/notifications/unread");
      const data = await response.json();

      if (data.success) {
        const badge = document.querySelector(".notification-bell + .badge");
        if (badge) {
          badge.textContent = data.count;
          badge.style.display = data.count > 0 ? "inline-flex" : "none";
        }
      }
    } catch (error) {
      console.error("Failed to update notifications:", error);
    }
  }

  initCharts() {
    // Initialize any charts using Chart.js or similar
    const chartCanvas = document.querySelector("#weekly-hours-chart");
    if (chartCanvas) {
      this.createWeeklyHoursChart(chartCanvas);
    }
  }

  createWeeklyHoursChart(canvas) {
    // Example chart initialization
    // This would use a charting library like Chart.js
    console.log("Creating weekly hours chart");
  }

  initRealTimeUpdates() {
    // Set up WebSocket or polling for real-time updates
    if (typeof window.WebSocket !== "undefined") {
      this.initWebSocket();
    }
  }

  initWebSocket() {
    // WebSocket connection for real-time updates
    // const ws = new WebSocket('ws://localhost:8080');
    // ws.onmessage = this.handleWebSocketMessage.bind(this);
  }

  handleWebSocketMessage(event) {
    const data = JSON.parse(event.data);

    switch (data.type) {
      case "notification":
        notifications.show(data.message, data.severity);
        break;
      case "status_update":
        this.updateStatusCards();
        break;
      case "new_message":
        this.updateNotifications();
        break;
    }
  }

  destroy() {
    if (this.autoRefreshInterval) {
      clearInterval(this.autoRefreshInterval);
    }
  }
}

// Initialize dashboard when DOM is ready
document.addEventListener("DOMContentLoaded", function () {
  const dashboard = new Dashboard();

  // Clean up on page unload
  window.addEventListener("beforeunload", function () {
    dashboard.destroy();
  });
});
