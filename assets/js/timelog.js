// Time Tracking functionality
class TimeTracker {
  constructor(internId) {
    this.internId = internId;
    this.timerInterval = null;
    this.breakTimerInterval = null;
    this.currentStatus = null;
    this.elapsedSeconds = 0;
    this.breakElapsedSeconds = 0;

    this.init();
  }

  init() {
    this.loadTodayLog();
    this.initEventListeners();
    this.initTimer();
  }

  async loadTodayLog() {
    try {
      const response = await fetch(
        `/api/timelog.php?action=get-today&intern_id=${this.internId}`,
      );
      const data = await response.json();

      if (data.success && data.data) {
        this.currentStatus = data.data.status;
        this.updateUI(data.data);

        if (
          this.currentStatus === "clocked_in" ||
          this.currentStatus === "on_break"
        ) {
          this.startTimer();
        }

        if (this.currentStatus === "on_break") {
          this.startBreakTimer();
        }
      }
    } catch (error) {
      console.error("Failed to load today's log:", error);
    }
  }

  updateUI(logData) {
    // Update status display
    const statusElement = document.querySelector(".current-status");
    if (statusElement) {
      statusElement.textContent = this.formatStatus(logData.status);
      statusElement.className = `current-status status-${logData.status}`;
    }

    // Update time display
    if (logData.clock_in) {
      const clockInTime = new Date(logData.clock_in);
      document.querySelector(".clock-in-time").textContent =
        this.formatTime(clockInTime);
    }

    if (logData.clock_out) {
      const clockOutTime = new Date(logData.clock_out);
      document.querySelector(".clock-out-time").textContent =
        this.formatTime(clockOutTime);
    }

    // Update total hours
    if (logData.total_hours) {
      document.querySelector(".total-hours").textContent =
        logData.total_hours.toFixed(2) + "h";
    }

    // Update break duration
    if (logData.break_duration) {
      document.querySelector(".break-duration").textContent =
        this.formatDuration(logData.break_duration);
    }

    // Update action buttons
    this.updateActionButtons(logData.status);
  }

  updateActionButtons(status) {
    const actionsContainer = document.querySelector(".time-actions");
    if (!actionsContainer) return;

    let buttons = "";

    switch (status) {
      case null:
      case "clocked_out":
        buttons = `
                    <button class="btn btn-primary" onclick="timeTracker.clockIn()">
                        <span class="icon">⏰</span> Clock In
                    </button>
                `;
        break;
      case "clocked_in":
        buttons = `
                    <button class="btn btn-warning" onclick="timeTracker.startBreak()">
                        <span class="icon">☕</span> Start Break
                    </button>
                    <button class="btn btn-danger" onclick="timeTracker.clockOut()">
                        <span class="icon">🚪</span> Clock Out
                    </button>
                `;
        break;
      case "on_break":
        buttons = `
                    <button class="btn btn-success" onclick="timeTracker.endBreak()">
                        <span class="icon">✅</span> End Break
                    </button>
                `;
        break;
    }

    actionsContainer.innerHTML = buttons;
  }

  async clockIn() {
    try {
      const response = await fetch("/api/timelog.php?action=clock-in", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          intern_id: this.internId,
        }),
      });

      const data = await response.json();

      if (data.success) {
        this.currentStatus = "clocked_in";
        this.startTimer();
        this.loadTodayLog();

        // Show success notification
        showNotification("Clock in successful!", "success");
      } else {
        showNotification(data.message, "error");
      }
    } catch (error) {
      console.error("Clock in failed:", error);
      showNotification("Failed to clock in. Please try again.", "error");
    }
  }

  async startBreak() {
    try {
      const response = await fetch("/api/timelog.php?action=start-break", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          intern_id: this.internId,
        }),
      });

      const data = await response.json();

      if (data.success) {
        this.currentStatus = "on_break";
        this.startBreakTimer();
        this.loadTodayLog();
        showNotification("Break started!", "success");
      } else {
        showNotification(data.message, "error");
      }
    } catch (error) {
      console.error("Start break failed:", error);
      showNotification("Failed to start break. Please try again.", "error");
    }
  }

  async endBreak() {
    try {
      const response = await fetch("/api/timelog.php?action=end-break", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          intern_id: this.internId,
        }),
      });

      const data = await response.json();

      if (data.success) {
        this.currentStatus = "clocked_in";
        this.stopBreakTimer();
        this.loadTodayLog();
        showNotification("Break ended!", "success");
      } else {
        showNotification(data.message, "error");
      }
    } catch (error) {
      console.error("End break failed:", error);
      showNotification("Failed to end break. Please try again.", "error");
    }
  }

  async clockOut() {
    try {
      const response = await fetch("/api/timelog.php?action=clock-out", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          intern_id: this.internId,
        }),
      });

      const data = await response.json();

      if (data.success) {
        this.currentStatus = "clocked_out";
        this.stopTimer();
        this.loadTodayLog();
        showNotification("Clock out successful!", "success");
      } else {
        showNotification(data.message, "error");
      }
    } catch (error) {
      console.error("Clock out failed:", error);
      showNotification("Failed to clock out. Please try again.", "error");
    }
  }

  startTimer() {
    if (this.timerInterval) return;

    this.elapsedSeconds = 0;
    this.timerInterval = setInterval(() => {
      this.elapsedSeconds++;
      this.updateTimerDisplay();
    }, 1000);
  }

  stopTimer() {
    if (this.timerInterval) {
      clearInterval(this.timerInterval);
      this.timerInterval = null;
    }
  }

  startBreakTimer() {
    if (this.breakTimerInterval) return;

    this.breakElapsedSeconds = 0;
    this.breakTimerInterval = setInterval(() => {
      this.breakElapsedSeconds++;
      this.updateBreakTimerDisplay();
    }, 1000);
  }

  stopBreakTimer() {
    if (this.breakTimerInterval) {
      clearInterval(this.breakTimerInterval);
      this.breakTimerInterval = null;
    }
  }

  updateTimerDisplay() {
    const timerElement = document.querySelector(".work-timer");
    if (timerElement) {
      timerElement.textContent = this.formatDuration(this.elapsedSeconds / 60);
    }
  }

  updateBreakTimerDisplay() {
    const timerElement = document.querySelector(".break-timer");
    if (timerElement) {
      timerElement.textContent = this.formatDuration(
        this.breakElapsedSeconds / 60,
      );
    }
  }

  formatStatus(status) {
    const statusMap = {
      clocked_in: "🟢 Working",
      on_break: "🔵 On Break",
      clocked_out: "🔴 Clocked Out",
    };
    return statusMap[status] || "Not Started";
  }

  formatTime(date) {
    return date.toLocaleTimeString("en-US", {
      hour: "2-digit",
      minute: "2-digit",
    });
  }

  formatDuration(minutes) {
    const hours = Math.floor(minutes / 60);
    const mins = Math.floor(minutes % 60);
    return `${hours}h ${mins}m`;
  }
}

// Initialize time tracker
let timeTracker;

document.addEventListener("DOMContentLoaded", function () {
  const trackerData = document.querySelector("#tracker-data");
  if (trackerData) {
    const internId = parseInt(trackerData.dataset.internId);
    if (internId) {
      timeTracker = new TimeTracker(internId);
    }
  }
});
