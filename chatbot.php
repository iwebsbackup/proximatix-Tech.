<!-- Proximatix Floating Chatbot Widget (Persistent Chat, English Default) -->
<style>
  :root {
    --px-dark: #0b1b26;
    --px-accent: #1a73e8;
    --px-accent-light: #e8f1fd;
    --px-bg: #f6f8fb;
    --px-white: #ffffff;
    --px-text: #1e293b;
  }

  .px-chat-launcher {
    position: fixed;
    bottom: 85px;
    right: 24px;
    width: 62px;
    height: 62px;
    border-radius: 50%;
    background: var(--px-dark);
    border: 3px solid #1e3a5f;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
    cursor: pointer;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.25s ease;
  }

  .px-chat-launcher:hover {
    transform: scale(1.06);
  }

  .px-chat-launcher::after {
    content: "";
    position: absolute;
    top: 2px;
    right: 2px;
    width: 13px;
    height: 13px;
    background: #22c55e;
    border: 2px solid var(--px-dark);
    border-radius: 50%;
  }

  .px-chat-launcher svg {
    width: 44px;
    height: 44px;
    border-radius: 50%;
  }

  .px-close-icon {
    display: none;
    color: #fff;
    font-size: 26px;
    line-height: 1;
    font-family: Arial, sans-serif;
  }

  .px-chat-launcher.active .px-avatar-icon {
    display: none;
  }

  .px-chat-launcher.active .px-close-icon {
    display: block;
  }

  .px-chat-window {
    position: fixed;
    bottom: 160px;
    right: 24px;
    width: 365px;
    max-width: calc(100vw - 32px);
    height: 510px;
    max-height: 75vh;
    background: var(--px-bg);
    border-radius: 16px;
    box-shadow: 0 12px 36px rgba(11, 27, 38, 0.25);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 9999;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    border: 1px solid #dce3ec;
  }

  .px-chat-window.open {
    display: flex;
    animation: pxFadeIn 0.2s ease-out;
  }

  @keyframes pxFadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .px-chat-header {
    background: linear-gradient(135deg, #0b1b26 0%, #132f4c 100%);
    color: var(--px-white);
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .px-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .px-header-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #1a73e8;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
  }

  .px-header-info h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #fff;
  }

  .px-header-status {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: #cbd5e1;
    margin-top: 2px;
  }

  .px-online-dot {
    width: 8px;
    height: 8px;
    background: #22c55e;
    border-radius: 50%;
    display: inline-block;
  }

  .px-clear-btn {
    background: rgba(255, 255, 255, 0.14);
    border: none;
    color: #f1f5f9;
    font-size: 11.5px;
    padding: 5px 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.2s ease;
  }

  .px-clear-btn:hover {
    background: rgba(255, 255, 255, 0.26);
  }

  .px-chat-body {
    flex: 1;
    padding: 16px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .px-msg {
    max-width: 86%;
    padding: 12px 14px;
    border-radius: 14px;
    font-size: 13.5px;
    line-height: 1.5;
    word-wrap: break-word;
  }

  .px-msg.bot {
    background: var(--px-white);
    color: var(--px-text);
    border: 1px solid #e2e8f0;
    align-self: flex-start;
    border-bottom-left-radius: 4px;
  }

  .px-msg.user {
    background: var(--px-accent);
    color: var(--px-white);
    align-self: flex-end;
    border-bottom-right-radius: 4px;
  }

  .px-quick-replies {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .px-chip {
    background: var(--px-white);
    border: 1px solid #cbd5e1;
    color: var(--px-text);
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .px-chip:hover {
    background: var(--px-accent-light);
    border-color: var(--px-accent);
    color: var(--px-accent);
  }

  .px-chat-footer {
    padding: 10px 12px;
    background: var(--px-white);
    border-top: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .px-chat-input {
    flex: 1;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 13.5px;
    outline: none;
  }

  .px-chat-input:focus {
    border-color: var(--px-accent);
  }

  .px-send-btn {
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 10px;
    background: var(--px-accent);
    color: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease;
  }

  .px-send-btn:hover {
    background: #1557b0;
  }
</style>

<button class="px-chat-launcher" id="pxChatLauncher" aria-label="Open Chat">
  <svg class="px-avatar-icon" viewBox="0 0 64 64" fill="none">
    <circle cx="32" cy="32" r="32" fill="#cfa255"/>
    <path d="M18 33c0-9 6-15 14-15s14 6 14 15v13H18V33z" fill="#2b1b17"/>
    <path d="M14 64c0-10 7.5-16.5 18-16.5S50 54 50 64H14z" fill="#12202b"/>
    <polygon points="27,48 37,48 32,56" fill="#ffffff"/>
    <rect x="28.5" y="42" width="7" height="7" rx="3" fill="#f3c6a2"/>
    <ellipse cx="32" cy="32" rx="10.5" ry="12" fill="#f3c6a2"/>
    <path d="M21.5 31c1-6.5 5.5-10 10.5-10 5 0 9.5 3.5 10.5 10-2.5-3.5-6-5-10.5-5s-8 1.5-10.5 5z" fill="#2b1b17"/>
    <circle cx="28.2" cy="33" r="1.5" fill="#2b1b17"/>
    <circle cx="35.8" cy="33" r="1.5" fill="#2b1b17"/>
    <path d="M29.2 37.8c1 1.5 4.6 1.5 5.6 0" fill="none" stroke="#9e3b3b" stroke-width="1.6" stroke-linecap="round"/>
    <path d="M20.5 32c0-6.8 5.2-12 11.5-12s11.5 5.2 11.5 12" fill="none" stroke="#eef2f5" stroke-width="2.4" stroke-linecap="round"/>
    <rect x="18.5" y="29" width="4" height="8" rx="2" fill="#ffffff"/>
    <rect x="41.5" y="29" width="4" height="8" rx="2" fill="#ffffff"/>
    <path d="M43.5 35c0 4.5-3.5 6.8-8.5 7.2" fill="none" stroke="#eef2f5" stroke-width="1.8" stroke-linecap="round"/>
    <circle cx="34.5" cy="42.2" r="1.8" fill="#ffffff"/>
  </svg>
  <span class="px-close-icon">&times;</span>
</button>

<div class="px-chat-window" id="pxChatWindow">
  <div class="px-chat-header">
    <div class="px-header-left">
      <div class="px-header-avatar">
        <svg width="40" height="40" viewBox="0 0 64 64" fill="none">
          <circle cx="32" cy="32" r="32" fill="#cfa255"/>
          <path d="M18 33c0-9 6-15 14-15s14 6 14 15v13H18V33z" fill="#2b1b17"/>
          <path d="M14 64c0-10 7.5-16.5 18-16.5S50 54 50 64H14z" fill="#12202b"/>
          <polygon points="27,48 37,48 32,56" fill="#ffffff"/>
          <rect x="28.5" y="42" width="7" height="7" rx="3" fill="#f3c6a2"/>
          <ellipse cx="32" cy="32" rx="10.5" ry="12" fill="#f3c6a2"/>
          <path d="M21.5 31c1-6.5 5.5-10 10.5-10 5 0 9.5 3.5 10.5 10-2.5-3.5-6-5-10.5-5s-8 1.5-10.5 5z" fill="#2b1b17"/>
          <circle cx="28.2" cy="33" r="1.5" fill="#2b1b17"/>
          <circle cx="35.8" cy="33" r="1.5" fill="#2b1b17"/>
          <path d="M29.2 37.8c1 1.5 4.6 1.5 5.6 0" fill="none" stroke="#9e3b3b" stroke-width="1.6" stroke-linecap="round"/>
          <path d="M20.5 32c0-6.8 5.2-12 11.5-12s11.5 5.2 11.5 12" fill="none" stroke="#eef2f5" stroke-width="2.4" stroke-linecap="round"/>
          <rect x="18.5" y="29" width="4" height="8" rx="2" fill="#ffffff"/>
          <rect x="41.5" y="29" width="4" height="8" rx="2" fill="#ffffff"/>
          <path d="M43.5 35c0 4.5-3.5 6.8-8.5 7.2" fill="none" stroke="#eef2f5" stroke-width="1.8" stroke-linecap="round"/>
          <circle cx="34.5" cy="42.2" r="1.8" fill="#ffffff"/>
        </svg>
      </div>
      <div class="px-header-info">
        <h4>Proxi</h4>
        <div class="px-header-status">
          <span class="px-online-dot"></span>
          <span>AI Virtual Assistant · Proximatix Technology</span>
        </div>
      </div>
    </div>
    <button class="px-clear-btn" id="pxClearChat" title="Start New Chat">New Chat</button>
  </div>

  <div class="px-chat-body" id="pxChatBody"></div>

  <div class="px-chat-footer">
    <input type="text" class="px-chat-input" id="pxChatInput" placeholder="Type your message here..." />
    <button class="px-send-btn" id="pxSendBtn" aria-label="Send">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
        <line x1="22" y1="2" x2="11" y2="13"></line>
        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
      </svg>
    </button>
  </div>
</div>

<script>
  (function () {
    const STORAGE_KEY = 'proximatix_chat_history_v2';
    const STATE_KEY = 'proximatix_chat_open_v2';

    const launcher = document.getElementById('pxChatLauncher');
    const chatWindow = document.getElementById('pxChatWindow');
    const chatBody = document.getElementById('pxChatBody');
    const chatInput = document.getElementById('pxChatInput');
    const sendBtn = document.getElementById('pxSendBtn');
    const clearBtn = document.getElementById('pxClearChat');

    let chatHistory = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');

    function saveHistory() {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(chatHistory));
    }

    function renderInitialWelcome() {
      const welcomeDiv = document.createElement('div');
      welcomeDiv.className = 'px-msg bot';
      welcomeDiv.innerHTML =
        '👋 Hi, I am <strong>Proxi</strong>, your personal AI assistant.<br>' +
        'Welcome to <strong>Proximatix Technology</strong>. We help businesses with software engineering, mobile apps, AI solutions, cloud &amp; automation.<br><br>' +
        'How can we help you today?';
      chatBody.appendChild(welcomeDiv);

      if (chatHistory.length === 0) {
        const chipsDiv = document.createElement('div');
        chipsDiv.className = 'px-quick-replies';
        chipsDiv.innerHTML = `
          <button class="px-chip" data-text="I am looking to build a mobile app">📱 Mobile App</button>
          <button class="px-chip" data-text="I need custom software or CRM/ERP">💻 Software / CRM</button>
          <button class="px-chip" data-text="I want to explore AI & automation">🤖 AI & Automation</button>
          <button class="px-chip" data-text="I need web, cloud, or IT support">🌐 Web & Cloud</button>
        `;
        chipsDiv.addEventListener('click', (e) => {
          const btn = e.target.closest('.px-chip');
          if (btn) sendToBot(btn.dataset.text);
        });
        chatBody.appendChild(chipsDiv);
      }
    }

    function appendBubble(text, sender) {
      const msgDiv = document.createElement('div');
      msgDiv.className = `px-msg ${sender}`;
      msgDiv.innerHTML = text.replace(/\n/g, '<br>');
      chatBody.appendChild(msgDiv);
      chatBody.scrollTop = chatBody.scrollHeight;
      return msgDiv;
    }

    function loadSavedChat() {
      chatBody.innerHTML = '';
      renderInitialWelcome();
      chatHistory.forEach(item => {
        appendBubble(item.text, item.role === 'user' ? 'user' : 'bot');
      });
      if (localStorage.getItem(STATE_KEY) === 'open') {
        launcher.classList.add('active');
        chatWindow.classList.add('open');
      }
    }

    launcher.addEventListener('click', () => {
      const isOpen = chatWindow.classList.toggle('open');
      launcher.classList.toggle('active', isOpen);
      localStorage.setItem(STATE_KEY, isOpen ? 'open' : 'closed');
      if (isOpen) chatInput.focus();
    });

    clearBtn.addEventListener('click', () => {
      chatHistory = [];
      localStorage.removeItem(STORAGE_KEY);
      loadSavedChat();
    });

    async function sendToBot(userText) {
      const safeText = userText.replace(/</g, "&lt;").replace(/>/g, "&gt;");
      appendBubble(safeText, 'user');

      chatHistory.push({ role: 'user', text: safeText });
      saveHistory();

      const typingMsg = appendBubble("<em>Typing...</em>", 'bot');

      try {
        const res = await fetch('/chat-api.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            message: userText,
            history: chatHistory.slice(0, -1)
          })
        });
        const data = await res.json();
        const reply = data.reply || "Could you share a bit more about what you're planning?";

        typingMsg.innerHTML = reply.replace(/\n/g, '<br>');
        chatHistory.push({ role: 'model', text: reply });
        saveHistory();
      } catch (err) {
        const errMsg = "Unable to connect right now. Please try again shortly or reach us at +91 9990107112.";
        typingMsg.innerHTML = errMsg;
        chatHistory.push({ role: 'model', text: errMsg });
        saveHistory();
      }
      chatBody.scrollTop = chatBody.scrollHeight;
    }

    function handleSend() {
      const text = chatInput.value.trim();
      if (!text) return;
      chatInput.value = '';
      sendToBot(text);
    }

    sendBtn.addEventListener('click', handleSend);
    chatInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') handleSend();
    });

    loadSavedChat();
  })();
</script>