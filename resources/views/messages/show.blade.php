<x-app-layout>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        .chat-wrapper { display: flex; flex-direction: column; height: calc(100vh - 64px); background: #f0f2f5; font-family: 'Segoe UI', system-ui, sans-serif; }
        .chat-header { display: flex; align-items: center; gap: 14px; padding: 12px 20px; background: #fff; border-bottom: 1px solid #e9ecef; box-shadow: 0 1px 4px rgba(0,0,0,.06); flex-shrink: 0; z-index: 10; }
        .chat-back { color: #198754; font-size: 20px; text-decoration: none; display: flex; align-items: center; padding: 4px; border-radius: 50%; transition: background .15s; }
        .chat-back:hover { background: #f0f2f5; }
        .chat-avatar { width: 44px; height: 44px; border-radius: 50%; background: #198754; color: #fff; font-size: 18px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .chat-header-info { flex: 1; min-width: 0; }
        .chat-header-name { font-weight: 600; font-size: 15px; color: #111; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chat-header-sub { font-size: 12px; color: #6c757d; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chat-logement-badge { display: inline-flex; align-items: center; gap: 6px; background: #e8f5e9; color: #198754; font-size: 12px; font-weight: 500; padding: 4px 10px; border-radius: 20px; text-decoration: none; flex-shrink: 0; border: 1px solid #c8e6c9; transition: background .15s; }
        .chat-logement-badge:hover { background: #c8e6c9; color: #146c43; }
        .chat-body { flex: 1; overflow-y: auto; padding: 20px 16px; display: flex; flex-direction: column; gap: 4px; scroll-behavior: smooth; }
        .chat-body::-webkit-scrollbar { width: 4px; }
        .chat-body::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }
        .date-sep { text-align: center; margin: 12px 0 8px; }
        .date-sep span { background: #e4e6ea; color: #6c757d; font-size: 11.5px; padding: 4px 12px; border-radius: 20px; font-weight: 500; }
        .msg-row { display: flex; margin-bottom: 2px; }
        .msg-row.mine { justify-content: flex-end; }
        .msg-row.theirs { justify-content: flex-start; }
        .bubble { max-width: 68%; padding: 8px 12px 6px; border-radius: 12px; font-size: 14px; line-height: 1.5; position: relative; word-break: break-word; }
        .bubble.mine { background: #dcf8c6; color: #111; border-bottom-right-radius: 3px; }
        .bubble.theirs { background: #fff; color: #111; border-bottom-left-radius: 3px; box-shadow: 0 1px 2px rgba(0,0,0,.08); }
        .bubble-meta { display: flex; align-items: center; justify-content: flex-end; gap: 4px; margin-top: 3px; }
        .bubble-time { font-size: 11px; color: #8a9aaa; }
        .bubble-check { font-size: 13px; color: #53bdeb; }
        .bubble-check.unread { color: #adb5bd; }
        .chat-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #adb5bd; gap: 12px; padding: 40px; }
        .chat-empty i { font-size: 3rem; opacity: .4; }
        .chat-empty p { font-size: 14px; text-align: center; }
        .chat-footer { display: flex; align-items: flex-end; gap: 10px; padding: 12px 16px; background: #f0f2f5; border-top: 1px solid #e9ecef; flex-shrink: 0; }
        .chat-input-wrap { flex: 1; background: #fff; border-radius: 24px; border: 1px solid #e0e0e0; display: flex; align-items: flex-end; padding: 8px 14px; gap: 8px; transition: border-color .2s; }
        .chat-input-wrap:focus-within { border-color: #198754; }
        .chat-textarea { flex: 1; border: none; outline: none; resize: none; font-size: 14px; font-family: inherit; line-height: 1.5; max-height: 120px; background: transparent; color: #111; }
        .chat-textarea::placeholder { color: #adb5bd; }
        .btn-send { width: 44px; height: 44px; border-radius: 50%; border: none; background: #198754; color: #fff; font-size: 18px; display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; transition: background .15s, transform .1s; }
        .btn-send:hover { background: #146c43; }
        .btn-send:active { transform: scale(.94); }
        .btn-send:disabled { background: #adb5bd; cursor: not-allowed; }
        .poll-dot { width: 6px; height: 6px; border-radius: 50%; background: #198754; display: inline-block; animation: pulse 1.4s ease-in-out infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: .4; transform: scale(.7); } }
        @media (max-width: 600px) { .bubble { max-width: 85%; } .chat-logement-badge span { display: none; } }
    </style>
</head>

<div class="chat-wrapper">

    <div class="chat-header">
        <a href="{{ route('messages.index') }}" class="chat-back" title="{{ __('messages.back_to_logements') }}">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="chat-avatar">{{ strtoupper(substr($other->name, 0, 1)) }}</div>
        <div class="chat-header-info">
            <div class="chat-header-name">{{ $other->name }}</div>
            <div class="chat-header-sub">
                <span class="poll-dot" id="pollDot"></span>
                &nbsp;{{ __('messages.online') }}
            </div>
        </div>
        <a href="{{ route('logements.show', $logement->id) }}" class="chat-logement-badge" title="{{ $logement->titre }}">
            <i class="bi bi-house-door-fill"></i>
            <span>{{ Str::limit($logement->titre, 22) }}</span>
        </a>

        {{-- ====== BOUTON SIGNALER (chat header) ====== --}}
        @auth
            @if(auth()->id() !== $other->id)
            <div x-data="{ open: false }" style="position:relative">
                <button @click="open = true"
                        title="Signaler ce compte"
                        style="width:36px;height:36px;border-radius:50%;border:1px solid #e5e7eb;background:white;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;flex-shrink:0"
                        onmouseover="this.style.borderColor='#ef4444';this.style.color='#ef4444'"
                        onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#9ca3af'">
                    <svg style="width:16px;height:16px;color:inherit" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 3l1.664 1.664M21 21l-1.5-1.5m-5.485-1.242L12 17.25 4.5 21V8.742m.164-4.078a2.15 2.15 0 011.743-1.342 48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185V19.5M4.664 4.664L19.5 19.5"/>
                    </svg>
                </button>

                {{-- Modal --}}
                <div x-show="open" x-cloak
                     style="position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.45);padding:1rem">
                    <div @click.outside="open = false"
                         style="background:white;border-radius:1rem;padding:1.5rem;width:100%;max-width:400px;box-shadow:0 20px 60px rgba(0,0,0,.2)">

                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem">
                            <h3 style="font-size:1rem;font-weight:700;color:#1f2937">🚩 Signaler {{ $other->name }}</h3>
                            <button @click="open = false"
                                    style="background:none;border:none;cursor:pointer;color:#9ca3af;font-size:1.2rem;line-height:1">✕</button>
                        </div>

                        @if($other->isReportedBy(Auth::id()))
                            <p style="text-align:center;color:#6b7280;padding:1rem 0;font-size:.875rem">
                                ✅ Vous avez déjà signalé ce compte.
                            </p>
                        @else
                            <form method="POST" action="{{ route('users.report', $other) }}">
                                @csrf
                                <div style="margin-bottom:1rem">
                                    <label style="color:#0d0c0c;display:block;font-size:.75rem;font-weight:600;color:#374151;margin-bottom:.5rem">
                                        Raison <span style="color:#0d0c0c">*</span>
                                    </label>
                                    <select name="reason" required
                                            style="color:#0d0c0c; width:100%;padding:.6rem 1rem;border-radius:.75rem;border:1px solid #e5e7eb;background:#f9fafb;font-size:.875rem;outline:none">
                                        <option value="">-- Choisir une raison --</option>
                                        <option value="fake_profile">Faux profil</option>
                                        <option value="inappropriate_content">Contenu inapproprié</option>
                                        <option value="spam">Spam</option>
                                        <option value="harassment">Harcèlement</option>
                                        <option value="fraud">Arnaque / Fraude</option>
                                        <option value="other">Autre</option>
                                    </select>
                                </div>
                                <div style="margin-bottom:1.25rem">
                                    <label style="color:#0d0c0c;display:block;font-size:.75rem;font-weight:600;color:#374151;margin-bottom:.5rem">
                                        Description <span style="color:#9ca3af;font-weight:400">(optionnel)</span>
                                    </label>
                                    <textarea name="description" rows="3" maxlength="500"
                                              placeholder="Décrivez le problème..."
                                              style="color:#0d0c0c;width:100%;padding:.6rem 1rem;border-radius:.75rem;border:1px solid #e5e7eb;background:#f9fafb;font-size:.875rem;outline:none;resize:none"></textarea>
                                </div>
                                <div style="display:flex;gap:.75rem">
                                    <button type="button" @click="open = false"
                                            style="flex:1;padding:.65rem;border-radius:50px;border:1px solid #e5e7eb;background:white;color:#6b7280;font-size:.875rem;font-weight:500;cursor:pointer">
                                        Annuler
                                    </button>
                                    <button type="submit"
                                            style="flex:1;padding:.65rem;border-radius:50px;border:none;background:#ef4444;color:white;font-size:.875rem;font-weight:600;cursor:pointer">
                                        Envoyer 🚩
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        @endauth
        {{-- ====== FIN BOUTON SIGNALER ====== --}}
    </div>

    <div class="chat-body" id="chatBody">
        @if ($messages->isEmpty())
            <div class="chat-empty">
                <i class="bi bi-chat-dots"></i>
                <p>{{ __('messages.no_messages') }}<br>{{ __('messages.send_first') }}</p>
            </div>
        @else
            @php $lastDate = null; @endphp
            @foreach ($messages as $msg)
                @php $msgDate = $msg->created_at->format('Y-m-d'); $isMine = $msg->sender_id === auth()->id(); @endphp
                @if ($msgDate !== $lastDate)
                    <div class="date-sep">
                        <span>
                            @if ($msg->created_at->isToday()) {{ __('messages.today') }}
                            @elseif ($msg->created_at->isYesterday()) {{ __('messages.yesterday') }}
                            @else {{ $msg->created_at->translatedFormat('d F Y') }}
                            @endif
                        </span>
                    </div>
                    @php $lastDate = $msgDate; @endphp
                @endif
                <div class="msg-row {{ $isMine ? 'mine' : 'theirs' }}">
                    <div class="bubble {{ $isMine ? 'mine' : 'theirs' }}">
                        {{ $msg->contenu }}
                        <div class="bubble-meta">
                            <span class="bubble-time">{{ $msg->created_at->format('H:i') }}</span>
                            @if ($isMine)
                                <i class="bi bi-check2-all bubble-check {{ $msg->lu ? '' : 'unread' }}"></i>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <div class="chat-footer">
        <form id="chatForm"
              action="{{ route('messages.store', ['logement' => $logement->id, 'other' => $other->id]) }}"
              method="POST" style="display:contents;">
            @csrf
            <div class="chat-input-wrap">
                <textarea id="msgInput" name="contenu" class="chat-textarea"
                    placeholder="{{ __('messages.write_message') }}"
                    rows="1" maxlength="2000" required></textarea>
            </div>
            <button type="submit" class="btn-send" id="sendBtn">
                <i class="bi bi-send-fill"></i>
            </button>
        </form>
    </div>

</div>

<script>
const chatBody = document.getElementById('chatBody');
const msgInput = document.getElementById('msgInput');
const chatForm = document.getElementById('chatForm');
const sendBtn  = document.getElementById('sendBtn');
const POLL_URL = "{{ route('messages.poll', ['logement' => $logement->id, 'other' => $other->id]) }}";
const POLL_MS  = 3000;
const SEND_ERROR = "{{ __('messages.send_error') }}";

function scrollBottom(smooth = true) { chatBody.scrollTo({ top: chatBody.scrollHeight, behavior: smooth ? 'smooth' : 'instant' }); }
scrollBottom(false);

msgInput.addEventListener('input', function () { this.style.height = 'auto'; this.style.height = Math.min(this.scrollHeight, 120) + 'px'; });
msgInput.addEventListener('keydown', function (e) { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); if (this.value.trim()) chatForm.requestSubmit(); } });

chatForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    const text = msgInput.value.trim();
    if (!text) return;
    sendBtn.disabled = true;
    const fd = new FormData(chatForm);
    try {
        const res = await fetch(chatForm.action, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd });
        if (!res.ok) throw new Error();
        const data = await res.json();
        appendMessage(data.message);
        msgInput.value = '';
        msgInput.style.height = 'auto';
        scrollBottom();
    } catch (err) {
        alert(SEND_ERROR);
    } finally {
        sendBtn.disabled = false;
        msgInput.focus();
    }
});

let lastRenderedDate = null;
@if ($messages->isNotEmpty()) lastRenderedDate = "{{ $messages->last()->created_at->format('Y-m-d') }}"; @endif

function appendMessage(msg) {
    const empty = chatBody.querySelector('.chat-empty');
    if (empty) empty.remove();
    if (msg.date !== lastRenderedDate) {
        const sep = document.createElement('div');
        sep.className = 'date-sep';
        sep.innerHTML = `<span>${msg.date_label}</span>`;
        chatBody.appendChild(sep);
        lastRenderedDate = msg.date;
    }
    const row = document.createElement('div');
    row.className = 'msg-row mine';
    row.innerHTML = `<div class="bubble mine">${escHtml(msg.contenu)}<div class="bubble-meta"><span class="bubble-time">${msg.time}</span><i class="bi bi-check2-all bubble-check unread"></i></div></div>`;
    chatBody.appendChild(row);
}

function appendIncoming(msg) {
    const empty = chatBody.querySelector('.chat-empty');
    if (empty) empty.remove();
    if (msg.date !== lastRenderedDate) {
        const sep = document.createElement('div');
        sep.className = 'date-sep';
        sep.innerHTML = `<span>${msg.date_label}</span>`;
        chatBody.appendChild(sep);
        lastRenderedDate = msg.date;
    }
    const row = document.createElement('div');
    row.className = 'msg-row theirs';
    row.innerHTML = `<div class="bubble theirs">${escHtml(msg.contenu)}<div class="bubble-meta"><span class="bubble-time">${msg.time}</span></div></div>`;
    chatBody.appendChild(row);
    scrollBottom();
}

function escHtml(str) { return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>'); }

let lastId = {{ $messages->last()->id ?? 0 }};
let pollActive = true;

async function poll() {
    if (!pollActive) return;
    try {
        const res = await fetch(`${POLL_URL}?last_id=${lastId}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!res.ok) return;
        const data = await res.json();
        if (data.messages && data.messages.length > 0) {
            data.messages.forEach(msg => { appendIncoming(msg); lastId = Math.max(lastId, msg.id); });
        }
        if (data.read_ids && data.read_ids.length > 0) {
            document.querySelectorAll('.bubble-check.unread').forEach(el => el.classList.remove('unread'));
        }
    } catch (_) {}
}

setInterval(poll, POLL_MS);
document.addEventListener('visibilitychange', () => { pollActive = !document.hidden; });
</script>
</x-app-layout>