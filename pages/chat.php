<?php
/** Halaman: Chat AI. JS memanggil api/chat.php (kunci API kekal di pelayan). */
$initial = trim((string)($_GET['q'] ?? ''));
?>
<div class="card !p-0 overflow-hidden flex flex-col" style="height:650px">
    <div class="bg-blue-900 p-5 text-white flex items-center justify-between">
        <div>
            <h2 class="font-black text-lg"><i class="fas fa-robot mr-2"></i>Pembantu e-Asrama AI</h2>
            <p class="text-xs opacity-70">Rujukan SKPA, ProKEM &amp; SOP KPM</p>
        </div>
        <button id="clear" type="button" class="text-xs bg-white/10 px-4 py-2 rounded-xl hover:bg-white/20 font-bold">Baru</button>
    </div>
    <div id="log" class="flex-1 p-5 overflow-y-auto space-y-3 bg-slate-50" aria-live="polite">
        <div class="bubble-ai">Selamat sejahtera. Saya e-Asrama AI. Ada sebarang soalan mengenai pengurusan harian asrama?</div>
    </div>
    <form id="form" class="p-4 bg-white border-t flex gap-3">
        <input id="msg" class="input" maxlength="1000" autocomplete="off" placeholder="Tanya soalan SOP atau pengurusan..." required>
        <button class="btn" type="submit" id="send"><i class="fas fa-paper-plane"></i></button>
    </form>
</div>
<style>
.bubble-ai,.bubble-user{padding:.9rem 1rem;border-radius:1rem;max-width:85%;font-size:.9rem;white-space:pre-wrap;line-height:1.5}
.bubble-ai{background:#fff;border:1px solid #e2e8f0}
.bubble-user{background:#1e3a8a;color:#fff;margin-left:auto}
</style>
<script>
const csrf = <?= json_encode(csrf_token()) ?>;
const log = document.getElementById('log'), form = document.getElementById('form'),
      msg = document.getElementById('msg'), send = document.getElementById('send');

function add(cls, text) {
  const d = document.createElement('div');
  d.className = cls;
  d.textContent = text;           // textContent: selamat daripada XSS
  log.appendChild(d);
  log.scrollTop = log.scrollHeight;
  return d;
}

async function ask(text) {
  add('bubble-user', text);
  const bubble = add('bubble-ai', 'Sedang meneliti rujukan rasmi...');
  send.disabled = true;
  try {
    const res = await fetch('api/chat.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({message: text, csrf})
    });
    const data = await res.json();
    bubble.textContent = data.reply || data.error || 'Ralat tidak diketahui.';
  } catch (err) {
    bubble.textContent = 'Maaf, sistem AI sedang mengalami gangguan. Sila cuba lagi.';
  }
  send.disabled = false;
}

form.addEventListener('submit', e => {
  e.preventDefault();
  const t = msg.value.trim();
  if (t) { msg.value = ''; ask(t); }
});
document.getElementById('clear').onclick = () => { log.innerHTML = ''; add('bubble-ai', 'Chat dikosongkan. Sila ajukan soalan anda.'); };

const initial = <?= json_encode($initial) ?>;
if (initial) ask(initial);
</script>
