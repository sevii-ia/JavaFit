/* Author: Vsevolod Zyabkin */

(function () {
  'use strict';

  const STORAGE_KEY = 'javafit_chat_history';
  const MAX_HISTORY = 200;

  const widget = document.querySelector('.chat-widget');
  const toggle = document.querySelector('.chat-toggle');
  const messages = document.querySelector('.chat-messages');
  const form = document.querySelector('.chat-box form');
  const input = document.querySelector('.chat-input');
  const sendBtn = document.querySelector('.chat-send');
  const clearBtn = document.querySelector('.chat-clear');
  const badge = document.querySelector('.chat-badge');
  const empty = document.querySelector('.chat-empty');
  const messageTemplate = document.getElementById('chat-message-template');
  const typingTemplate = document.getElementById('chat-typing-template');
  const cookieBanner = document.getElementById('cookie-banner');
  const endpoint = widget?.dataset.chatEndpoint || 'assets/php/chatbot.php';

  if (!widget || !toggle || !form || !input || !sendBtn || !clearBtn || !messages || !empty) return;

  let history = loadHistory();
  let isOpen = false;
  let isLoading = false;
  let hasUnread = false;

  function isMobileViewport() {
    return window.matchMedia('(max-width: 480px)').matches;
  }

  function getBannerOffset() {
    if (!cookieBanner) return 0;

    const bannerHidden = cookieBanner.classList.contains('cookie-hidden') || cookieBanner.hidden;
    if (bannerHidden) return 0;

    const rect = cookieBanner.getBoundingClientRect();
    return rect.height > 0 ? rect.height + 8 : 0;
  }

  function applyFloatingLayout() {
    const mobile = isMobileViewport();
    const horizontalOffset = mobile ? 8 : 12;
    const baseOffset = mobile ? 10 : 20;
    const boxOffsetBase = mobile ? 56 : 68;
    const bannerOffset = getBannerOffset();
    const edgeOffsetPx = bannerOffset > 0 ? bannerOffset : baseOffset;
    const boxOffsetPx = edgeOffsetPx + (boxOffsetBase - baseOffset);
    const rightOffset = `${horizontalOffset}px`;
    const edgeOffset = `${edgeOffsetPx}px`;
    const boxOffset = `${boxOffsetPx}px`;
    const boxMaxHeight = mobile ? 'min(58vh, 460px)' : 'min(520px, calc(100vh - 124px))';
    const boxWidth = mobile
      ? 'min(320px, calc(100vw - 24px - env(safe-area-inset-right, 0px)))'
      : '360px';
    const boxRadius = mobile ? '14px' : '16px';

    widget.style.setProperty('position', 'fixed', 'important');
    widget.style.setProperty('right', rightOffset, 'important');
    widget.style.setProperty('bottom', edgeOffset, 'important');
    widget.style.setProperty('left', 'auto', 'important');
    widget.style.setProperty('top', 'auto', 'important');
    widget.style.setProperty('z-index', '10001', 'important');
    widget.style.setProperty('display', 'block', 'important');
    widget.style.setProperty('visibility', 'visible', 'important');
    widget.style.setProperty('opacity', '1', 'important');
    widget.style.setProperty('pointer-events', 'auto', 'important');
    widget.style.setProperty('margin', '0', 'important');
    widget.style.setProperty('transform', 'none', 'important');

    toggle.style.setProperty('position', 'fixed', 'important');
    toggle.style.setProperty('right', rightOffset, 'important');
    toggle.style.setProperty('bottom', edgeOffset, 'important');
    toggle.style.setProperty('left', 'auto', 'important');
    toggle.style.setProperty('top', 'auto', 'important');
    toggle.style.setProperty('z-index', '10002', 'important');
    toggle.style.setProperty('display', 'flex', 'important');
    toggle.style.setProperty('visibility', 'visible', 'important');
    toggle.style.setProperty('opacity', '1', 'important');

    const box = widget.querySelector('.chat-box');
    if (box) {
      box.style.setProperty('position', 'fixed', 'important');
      box.style.setProperty('right', rightOffset, 'important');
      box.style.setProperty('bottom', boxOffset, 'important');
      box.style.setProperty('left', 'auto', 'important');
      box.style.setProperty('top', 'auto', 'important');
      box.style.setProperty('width', boxWidth, 'important');
      box.style.setProperty('max-height', boxMaxHeight, 'important');
      box.style.setProperty('border-radius', boxRadius, 'important');
      box.style.setProperty('transform-origin', 'bottom right', 'important');
    }
  }

  function ensureWidgetPlacement() {
    applyFloatingLayout();
  }

  ensureWidgetPlacement();
  renderHistory();
  window.addEventListener('load', ensureWidgetPlacement);
  window.addEventListener('resize', ensureWidgetPlacement);

  if (cookieBanner) {
    const bannerObserver = new MutationObserver(ensureWidgetPlacement);
    bannerObserver.observe(cookieBanner, {
      attributes: true,
      attributeFilter: ['class', 'hidden', 'style']
    });
  }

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
    messages.replaceChildren(empty);
    showEmpty(true);
  });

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
      fd.append('history', JSON.stringify(
        history.map(m => ({ role: m.role, content: m.content }))
      ));

      const csrfToken = form.querySelector('input[name="csrf_token"]')?.value ||
        document.querySelector('meta[name="csrf-token"]')?.content;
      if (csrfToken) {
        fd.append('csrf_token', csrfToken);
      }

      const res = await fetch(endpoint, {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
      });

      if (!res.ok) {
        let errorData = {};
        try {
          errorData = await res.json();
        } catch (err) {
        }
        throw new Error(errorData.error || `HTTP ${res.status}`);
      }

      const data = await res.json();
      typingEl?.remove();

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
      typingEl?.remove();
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

  function appendMessage(role, content, scroll = true) {
    if (!messageTemplate) return null;

    const now = new Date();
    const time = now.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
    const wrap = messageTemplate.content.firstElementChild.cloneNode(true);

    wrap.classList.add(role);
    wrap.querySelector('.chat-bubble').textContent = content;
    wrap.querySelector('.chat-time').textContent = time;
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
    if (!typingTemplate) return null;

    const wrap = typingTemplate.content.firstElementChild.cloneNode(true);
    messages.appendChild(wrap);
    scrollToBottom();
    return wrap;
  }

  function renderHistory() {
    messages.replaceChildren();
    if (history.length === 0) {
      showEmpty(true);
      return;
    }

    showEmpty(false);
    history.forEach(m => appendMessage(m.role, m.content, false));
    scrollToBottom();
  }

  function addToHistory(role, content) {
    const stored = content.length > 200 ? content.substring(0, 200) + '...' : content;
    history.push({ role, content: stored, time: Date.now() });
    if (history.length > MAX_HISTORY) history = history.slice(-MAX_HISTORY);
    saveHistory();
  }

  function scrollToBottom() {
    messages.scrollTop = messages.scrollHeight;
  }

  function showEmpty(show) {
    if (show) {
      if (empty.parentNode !== messages) {
        messages.prepend(empty);
      }
      empty.hidden = false;
      empty.style.display = 'flex';
    } else {
      empty.hidden = true;
      empty.style.display = 'none';
    }
  }

  function setLoading(state) {
    isLoading = state;
    sendBtn.disabled = state;
    input.disabled = state;
  }

  function loadHistory() {
    try {
      const raw = sessionStorage.getItem(STORAGE_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch {
      return [];
    }
  }

  function saveHistory() {
    try {
      sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history));
    } catch {
      history = history.slice(-20);
      try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history));
      } catch {
      }
    }
  }
})();
