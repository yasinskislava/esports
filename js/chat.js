/* Gemini help chat widget (markup in includes/footer.php, server in api/chat.php).
   The conversation is kept in the PHP session and rendered into each page by the footer.
   sessionStorage remembers, per tab, whether the panel is open, the unsent draft,
   and a message still waiting for its answer when the visitor moved to another page. */
(() => {
  const API = 'api/chat.php';
  const toggle = document.getElementById('bo');
  const log = document.getElementById('chat-log');
  const form = document.getElementById('chat-form');
  const input = document.getElementById('chat-input');
  const reset = document.getElementById('chat-reset');
  if (!log || !form || !input) return;
  const sendBtn = form.querySelector('button');
  const greeting = log.querySelector('.m')?.cloneNode(true);
  const store = {
    get: (k) => { try { return JSON.parse(sessionStorage.getItem('chat.' + k)); } catch { return null; } },
    set: (k, v) => { try { v == null ? sessionStorage.removeItem('chat.' + k) : sessionStorage.setItem('chat.' + k, JSON.stringify(v)); } catch {} },
  };

  async function api(body) {
    const res = await fetch(API, body
      ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) }
      : { cache: 'no-store' });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw Object.assign(new Error(data.error || 'Request failed'), { data });
    return data;
  }

  function addLine(who, text) {
    const div = document.createElement('div');
    div.className = 'm' + (who === 'user' ? ' u' : who === 'error' ? ' err' : '');
    div.textContent = text; // textContent, not innerHTML: avoids XSS
    log.append(div);
    log.scrollTop = log.scrollHeight;
    return div;
  }

  function typing() {
    const div = addLine('bot', '');
    div.classList.add('typing');
    div.setAttribute('aria-label', 'Gemini is typing');
    div.innerHTML = '<i></i><i></i><i></i>';
    return div;
  }

  function busy(on) {
    sendBtn.disabled = on;
    input.disabled = on;
    if (!on) input.focus();
  }

  function render(history) {
    log.replaceChildren(...(greeting ? [greeting.cloneNode(true)] : []));
    history.forEach((t) => addLine(t.who, t.text));
  }

  /* ---- open/closed state and draft survive page changes ---- */
  if (toggle) {
    if (store.get('open')) toggle.checked = true;
    toggle.addEventListener('change', () => {
      store.set('open', toggle.checked || null);
      if (toggle.checked) { log.scrollTop = log.scrollHeight; input.focus(); }
    });
  }
  input.value = store.get('draft') || '';
  input.addEventListener('input', () => store.set('draft', input.value || null));
  log.scrollTop = log.scrollHeight;

  /* ---- sending ---- */
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    addLine('user', text);
    input.value = '';
    store.set('draft', null);
    store.set('pending', { text, seq: Number(log.dataset.seq || 0), at: Date.now() });
    busy(true);
    const dots = typing();
    try {
      const data = await api({ message: text });
      dots.remove();
      addLine('bot', data.reply);
      log.dataset.seq = data.seq;
    } catch (err) {
      dots.remove();
      addLine('error', err.message);
      if (err.data?.seq) log.dataset.seq = err.data.seq;
    } finally {
      store.set('pending', null);
      busy(false);
    }
  });

  /* ---- new conversation ---- */
  reset?.addEventListener('click', async () => {
    try {
      const data = await api({ reset: true });
      log.dataset.seq = data.seq;
      store.set('pending', null);
      render([]);
      busy(false);
    } catch (err) {
      addLine('error', err.message);
    }
  });

  /* ---- page loaded while a reply was still on its way: wait for it ---- */
  const pending = store.get('pending');
  if (pending && Number(log.dataset.seq || 0) > pending.seq) {
    store.set('pending', null); // answer arrived before this page rendered
  } else if (pending && Date.now() - pending.at < 90000) {
    addLine('user', pending.text);
    busy(true);
    const dots = typing();
    const poll = async () => {
      try {
        const data = await api();
        if (data.seq > pending.seq) {
          render(data.history);
          log.dataset.seq = data.seq;
          const last = data.history[data.history.length - 1];
          if (!last || last.who !== 'bot') addLine('error', 'The chatbot is unavailable right now.');
          return finish();
        }
      } catch {}
      if (Date.now() - pending.at < 90000) return setTimeout(poll, 1500);
      dots.remove();
      addLine('error', 'No reply arrived. Please ask again.');
      finish();
    };
    const finish = () => { store.set('pending', null); busy(false); };
    setTimeout(poll, 800);
  } else if (pending) {
    store.set('pending', null);
  }
})();
