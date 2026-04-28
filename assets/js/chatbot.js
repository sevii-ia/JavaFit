/* Author: Vsevolod Zyabkin */

(function () {
  'use strict';

  const STORAGE_KEY = 'javafit_chat_history';
  const MAX_HISTORY = 200;

  const widget   = document.querySelector('.chat-widget');
  const toggle   = document.querySelector('.chat-toggle');
  const messages = document.querySelector('.chat-messages');
  const form     = document.querySelector('.chat-box form');
  const input    = document.querySelector('.chat-input');
  const sendBtn  = document.querySelector('.chat-send');
  const clearBtn = document.querySelector('.chat-clear');
  const badge    = document.querySelector('.chat-badge');
  const empty    = document.querySelector('.chat-empty');

  if (!widget || !toggle || !form || !input || !sendBtn || !clearBtn || !messages) return;

  let history   = loadHistory();
  let isOpen    = false;
  let isLoading = false;
  let hasUnread = false;

  function isMobileViewport() {
    return window.matchMedia('(max-width: 480px)').matches;
  }

  renderHistory();

  toggle.addEventListener('click', () => {
    isOpen = !isOpen;
    widget.classList.toggle('is-open', isOpen);

    if (isOpen) {
      badge.classList.remove('visible');
      hasUnread = false;
      scrollToBottom();
      if (!isMobileViewport()) {
        input.focus();
      }
    }
  });

  document.addEventListener('click', (e) => {
    if (isOpen && !widget.contains(e.target)) {
      isOpen = false;
      widget.classList.remove('is-open');
    }
  });

  clearBtn.addEventListener('click', () => {
    if (!confirm('¿Borrar el historial del chat?')) return;
    history = [];
    saveHistory();
    messages.innerHTML = '';
    showEmpty(true);
  });

  // Maneja el envío del formulario
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text || isLoading) return;

    input.value = '';
    setLoading(true);
    showEmpty(false);

    appendMessage('user', text);
    addToHistory('user', text);

    const typingEl = appendTyping();

    try {
      const fd = new FormData();
      fd.append('message', text);
      // mandamos solo rol y content para evitar enviar timestamps y otros datos innecesarios
      fd.append('history', JSON.stringify(
        history.map(m => ({ role: m.role, content: m.content }))
      ));

      const csrfToken = document.querySelector('input[name="csrf_token"]')?.value ||
                        document.querySelector('meta[name="csrf-token"]')?.content;
      if (csrfToken) {
        fd.append('csrf_token', csrfToken);
      }

      const chatbotPath = 'assets/php/chatbot.php';

      const res = await fetch(chatbotPath, {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
      });

      if (!res.ok) {
        let errorData = {};
        try {
          errorData = await res.json();
        } catch (e) {
        }
        throw new Error(errorData.error || `HTTP ${res.status}`);
      }

      const data = await res.json();
      typingEl.remove();

      if (data.reply) {
        appendMessage('bot', data.reply);
        addToHistory('bot', data.reply);

        if (!isOpen) {
          hasUnread = true;
          badge.classList.add('visible');
        }
      } else if (data.error) {
        appendMessage('bot', data.error);
      } else {
        appendMessage('bot', 'Ha ocurrido un error. Inténtalo de nuevo.');
      }
    } catch (error) {
      typingEl.remove();
      appendMessage('bot', 'No se pudo conectar con el asistente. Verifica tu conexión.');
    }

    setLoading(false);
  });

  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      form.dispatchEvent(new Event('submit'));
    }
  });

  // Funciones auxiliares
  function appendMessage(role, content, scroll = true) {
    const now  = new Date();
    const time = now.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });

    const wrap   = document.createElement('div');
    wrap.className = `chat-msg ${role}`;

    const bubble = document.createElement('div');
    bubble.className = 'chat-bubble';
    bubble.textContent = content;

    const ts = document.createElement('span');
    ts.className = 'chat-time';
    ts.textContent = time;

    wrap.appendChild(bubble);
    wrap.appendChild(ts);
    messages.appendChild(wrap);

    if (scroll) {
      if (role === 'bot') {
        messages.scrollTop = wrap.offsetTop - messages.offsetTop;
      } else {
        scrollToBottom();
      }
    }
    return wrap;
  }

  function appendTyping() {
    const wrap   = document.createElement('div');
    wrap.className = 'chat-msg bot typing';

    const bubble = document.createElement('div');
    bubble.className = 'chat-bubble';
    bubble.innerHTML = '<div class="chat-typing-dots"><span></span><span></span><span></span></div>';

    wrap.appendChild(bubble);
    messages.appendChild(wrap);
    scrollToBottom();
    return wrap;
  }

  function renderHistory() {
    messages.innerHTML = '';
    if (history.length === 0) { showEmpty(true); return; }
    showEmpty(false);
    history.forEach(m => appendMessage(m.role, m.content, false));
    scrollToBottom();
  }

  // Guarda solo una versión truncada del mensaje para el historial, pero muestra el completo en el chat
  function addToHistory(role, content) {
    const stored = content.length > 200 ? content.substring(0, 200) + '...' : content;
    history.push({ role, content: stored, time: Date.now() });
    if (history.length > MAX_HISTORY) history = history.slice(-MAX_HISTORY);
    saveHistory();
  }

  function scrollToBottom() { messages.scrollTop = messages.scrollHeight; }

  function showEmpty(show) {
    if (empty) empty.style.display = show ? 'flex' : 'none';
  }

  function setLoading(state) {
    isLoading        = state;
    sendBtn.disabled = state;
    input.disabled   = state;
  }

  function loadHistory() {
    try {
      const raw = sessionStorage.getItem(STORAGE_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch { return []; }
  }

  // Guarda solo los últimos MAX_HISTORY mensajes para evitar exceder el almacenamiento
  function saveHistory() {
    try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history));
    } catch {
        history = history.slice(-20);
        try { sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history)); } catch {}
    }
  }
})();
