async function sendChat(message) {
  const res = await fetch('/api/chat.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ message }),
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || 'Request failed');
  return data.reply;
}

const form = document.getElementById('chat-form');
const input = document.getElementById('chat-input');
const log = document.getElementById('chat-log');

function addLine(who, text) {
  const p = document.createElement('p');
  p.className = who;
  p.textContent = text; // textContent, not innerHTML: avoids XSS
  log.append(p);
  log.scrollTop = log.scrollHeight;
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const text = input.value.trim();
  if (!text) return;
  addLine('user', text);
  input.value = '';
  form.querySelector('button').disabled = true;
  try {
    addLine('bot', await sendChat(text));
  } catch (err) {
    addLine('bot error', err.message);
  } finally {
    form.querySelector('button').disabled = false;
    input.focus();
  }
});
