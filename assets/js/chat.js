// Chat functionality
class Chat {
  constructor(userId, otherUserId) {
    this.userId = userId;
    this.otherUserId = otherUserId;
    this.messageContainer = document.querySelector(".chat-messages");
    this.messageForm = document.querySelector(".chat-form");
    this.messageInput = document.querySelector("#message-input");
    this.ws = null;

    this.init();
  }

  init() {
    this.loadMessages();
    this.initWebSocket();
    this.initEventListeners();
    this.markMessagesAsRead();
  }

  async loadMessages() {
    try {
      const response = await API.get(
        `/api/chat.php?action=get-conversation&user_id=${this.otherUserId}`,
      );
      const data = await response;

      if (data.success) {
        this.renderMessages(data.data);
        this.scrollToBottom();
      }
    } catch (error) {
      console.error("Failed to load messages:", error);
    }
  }

  renderMessages(messages) {
    this.messageContainer.innerHTML = messages
      .map((message) => this.createMessageElement(message))
      .join("");
  }

  createMessageElement(message) {
    const isOwn = message.sender_id === this.userId;
    const time = new Date(message.created_at).toLocaleTimeString();

    return `
            <div class="message ${isOwn ? "message-own" : "message-other"}">
                <div class="message-content">
                    <p>${this.escapeHtml(message.message)}</p>
                    <span class="message-time">${time}</span>
                    ${isOwn ? `<span class="message-status">${message.is_read ? "✓✓" : "✓"}</span>` : ""}
                </div>
            </div>
        `;
  }

  escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
  }

  initWebSocket() {
    // Connect to WebSocket server
    try {
      this.ws = new WebSocket(
        `ws://localhost:8080/chat?user_id=${this.userId}&other_user_id=${this.otherUserId}`,
      );

      this.ws.onopen = () => {
        console.log("WebSocket connected");
      };

      this.ws.onmessage = (event) => {
        const data = JSON.parse(event.data);
        if (data.type === "message") {
          this.receiveMessage(data.message);
        }
      };

      this.ws.onclose = () => {
        console.log("WebSocket disconnected");
        // Attempt to reconnect after 5 seconds
        setTimeout(() => this.initWebSocket(), 5000);
      };
    } catch (error) {
      console.error("WebSocket connection failed:", error);
    }
  }

  initEventListeners() {
    // Send message on form submit
    this.messageForm.addEventListener("submit", (e) => {
      e.preventDefault();
      this.sendMessage();
    });

    // Send message on Enter key (but allow Shift+Enter for new line)
    this.messageInput.addEventListener("keydown", (e) => {
      if (e.key === "Enter" && !e.shiftKey) {
        e.preventDefault();
        this.sendMessage();
      }
    });

    // Auto-resize textarea
    this.messageInput.addEventListener("input", () => {
      this.messageInput.style.height = "auto";
      this.messageInput.style.height = this.messageInput.scrollHeight + "px";
    });
  }

  async sendMessage() {
    const message = this.messageInput.value.trim();
    if (!message) return;

    try {
      const response = await API.post("/api/chat.php?action=send", {
        receiver_id: this.otherUserId,
        message: message,
      });

      if (response.success) {
        // Clear input
        this.messageInput.value = "";
        this.messageInput.style.height = "auto";

        // Add message to UI
        const messageElement = this.createMessageElement({
          sender_id: this.userId,
          message: message,
          created_at: new Date().toISOString(),
          is_read: false,
        });
        this.messageContainer.insertAdjacentHTML("beforeend", messageElement);
        this.scrollToBottom();

        // Send via WebSocket
        if (this.ws && this.ws.readyState === WebSocket.OPEN) {
          this.ws.send(
            JSON.stringify({
              type: "message",
              to: this.otherUserId,
              message: message,
            }),
          );
        }
      }
    } catch (error) {
      console.error("Failed to send message:", error);
    }
  }

  receiveMessage(message) {
    const messageElement = this.createMessageElement({
      sender_id: this.otherUserId,
      message: message,
      created_at: new Date().toISOString(),
      is_read: false,
    });
    this.messageContainer.insertAdjacentHTML("beforeend", messageElement);
    this.scrollToBottom();

    // Play notification sound
    this.playNotificationSound();
  }

  async markMessagesAsRead() {
    try {
      await API.post("/api/chat.php?action=mark-read", {
        user_id: this.otherUserId,
      });
    } catch (error) {
      console.error("Failed to mark messages as read:", error);
    }
  }

  scrollToBottom() {
    this.messageContainer.scrollTop = this.messageContainer.scrollHeight;
  }

  playNotificationSound() {
    try {
      const audio = new Audio("/assets/sounds/notification.mp3");
      audio.play();
    } catch (error) {
      // Fallback: use Web Audio API
      try {
        const audioContext = new (
          window.AudioContext || window.webkitAudioContext
        )();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);

        oscillator.frequency.value = 440;
        oscillator.type = "sine";
        gainNode.gain.value = 0.1;

        oscillator.start();
        setTimeout(() => oscillator.stop(), 200);
      } catch (e) {
        console.log("Notification sound not available");
      }
    }
  }
}

// Initialize chat when DOM is ready
document.addEventListener("DOMContentLoaded", function () {
  const chatData = document.querySelector("#chat-data");
  if (chatData) {
    const userId = parseInt(chatData.dataset.userId);
    const otherUserId = parseInt(chatData.dataset.otherUserId);

    if (userId && otherUserId) {
      new Chat(userId, otherUserId);
    }
  }
});
