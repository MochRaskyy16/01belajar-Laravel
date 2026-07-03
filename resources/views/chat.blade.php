@extends('layouts.app')

@section('title', 'Room ' . $room->code . ' - TempChat')

@section('content')
<div class="flex-1 flex flex-col max-w-4xl mx-auto w-full p-4 gap-4 h-screen overflow-hidden">
    {{-- Header --}}
    <div class="bg-surface rounded-lg px-4 py-3 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
            <span class="font-mono text-sm text-accent font-medium">{{ $room->code }}</span>
            <span class="text-secondary/50">|</span>
            <span class="font-mono text-[0.72rem] text-secondary" id="online-count">0 online</span>
        </div>
        <div class="flex items-center gap-3">
            <span class="font-mono text-[0.72rem] text-secondary" id="countdown"></span>
            <button onclick="copyRoomLink()" class="font-mono text-[0.72rem] text-accent hover:brightness-110 transition-all" title="Copy link">
                Copy Link
            </button>
            <button onclick="shareRoom('whatsapp')" class="font-mono text-[0.72rem] text-accent hover:brightness-110 transition-all" title="Share via WhatsApp">
                WA
            </button>
            <button onclick="shareRoom('telegram')" class="font-mono text-[0.72rem] text-accent hover:brightness-110 transition-all" title="Share via Telegram">
                TG
            </button>
            <button onclick="toggleSound()" class="font-mono text-[0.72rem] text-secondary hover:text-primary transition-all" title="Toggle sound" id="sound-toggle">
                Sound: ON
            </button>
            <form action="{{ route('room.leave', $room->code) }}" method="POST" class="inline" onsubmit="return confirm('Leave this room?')">
                @csrf
                <button type="submit" class="font-mono text-[0.72rem] text-accent hover:brightness-110 transition-all">
                    Leave
                </button>
            </form>
        </div>
    </div>

    {{-- Messages --}}
    <div id="messages-container" class="flex-1 bg-surface rounded-lg p-4 overflow-y-auto space-y-3 flex flex-col">
        <div id="empty-state" class="flex-1 flex items-center justify-center text-secondary font-mono text-[0.72rem]">
            No messages yet. Start the conversation!
        </div>
        <div id="messages-list" class="space-y-3 mt-auto"></div>
        <div id="typing-indicator" class="text-secondary font-mono text-[0.72rem] italic hidden">
            <span id="typing-text"></span>
        </div>
    </div>

    {{-- Input --}}
    <div class="bg-surface rounded-lg p-3 flex gap-3 shrink-0">
        <input
            type="text"
            id="message-input"
            maxlength="500"
            placeholder="Type a message..."
            class="flex-1 bg-bg border border-secondary/30 rounded-md px-4 py-3 text-primary font-sans text-sm focus:outline-none focus:border-accent transition-colors placeholder:text-secondary/50"
        >
        <button
            onclick="sendMessage()"
            id="send-btn"
            class="bg-accent text-on-primary font-mono text-sm font-medium rounded-md px-5 py-3 hover:brightness-110 transition-all shrink-0"
        >
            Send
        </button>
    </div>
</div>

{{-- Toast --}}
<div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-surface border border-accent/30 text-primary font-mono text-[0.72rem] px-4 py-3 rounded-md shadow-lg transition-all duration-300 opacity-0 translate-y-4 pointer-events-none">
</div>

<audio id="notification-sound" preload="none">
    <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACAf39/f4B/f39/f3+AgH9/f3+AgH+Af39/gH9/f3+Af39/f4CAf3+AgH9/f3+Af39/gH9/gH9/gICAf39/f39/gH9/f39/f3+Af39/f3+AgH9/f3+Af3+Af3+Af39/f3+Af39/gH9/f39/f3+AgH9/f39/f39/gH9/f39/gH9/f39/gH9/f39/f3+Af39/f39/gH9/f39/gH9/f39/f39/gH+Af39/f39/gH9/f3+Af39/f39/gH9/f39/gH9/f3+Af39/f3+Af3+Af39/gH9/f39/f39/gH9/f39/gH9/f39/gH9/f3+Af39/gH+Af39/f3+Af39/f3+Af39/gH+Af39/gH+Af39/gH9/f3+Af39/f39/gH+Af39/gH9/f3+Af39/f39/gH9/f39/f39/gH9/f39/gH9/f39/f39/f39/gH9/f3+Af39/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/f39/f39/gH9/f3+Af39/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f3+Af39/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH+/v39/f39/gH9/f39/gH9/f39/gH9/f3+Af39/f39/gH9/f39/gH9/f3+Af39/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gH9/f39/gHz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/P/8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pz8/Pw==" type="audio/wav">
</audio>
@endsection

@push('scripts')
<script>
const ROOM_CODE = '{{ $room->code }}';
const CURRENT_USER = '{{ $roomUser->name }}';
const MESSAGES_URL = '{{ route("room.messages.index", $room->code) }}';
const MESSAGES_STORE_URL = '{{ route("room.messages.store", $room->code) }}';
const ONLINE_URL = '{{ route("room.online", $room->code) }}';
const TYPING_URL = '{{ route("room.typing.store", $room->code) }}';
const TYPING_STATUS_URL = '{{ route("room.typing.status", $room->code) }}';
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

let soundEnabled = true;
let lastMessageId = 0;
let typingTimer = null;
let isTyping = false;
let lastTypingStatus = '';
let isAtBottom = true;

function scrollToBottom() {
    const container = document.getElementById('messages-container');
    container.scrollTop = container.scrollHeight;
}

function isUserAtBottom() {
    const container = document.getElementById('messages-container');
    const threshold = 100;
    return container.scrollHeight - container.scrollTop - container.clientHeight < threshold;
}

function fetchMessages() {
    fetch(MESSAGES_URL)
        .then(r => r.json())
        .then(messages => {
            const list = document.getElementById('messages-list');
            const empty = document.getElementById('empty-state');
            const wasAtBottom = isUserAtBottom();

            if (messages.length === 0) {
                empty.classList.remove('hidden');
                list.innerHTML = '';
                return;
            }

            empty.classList.add('hidden');

            const newMessages = messages.filter(m => m.id > lastMessageId);

            if (newMessages.length === 0) return;

            const hasOwnNew = newMessages.some(m => !m.is_system && m.user_name !== CURRENT_USER);

            newMessages.forEach(msg => {
                if (msg.is_system) {
                    const div = document.createElement('div');
                    div.className = 'flex justify-center';
                    div.innerHTML = `
                        <div class="font-mono text-[0.65rem] text-secondary italic">${escapeHtml(msg.message)}</div>
                    `;
                    list.appendChild(div);
                    return;
                }

                const isOwn = msg.user_name === CURRENT_USER;
                const div = document.createElement('div');
                div.className = `flex ${isOwn ? 'justify-end' : 'justify-start'}`;
                div.innerHTML = `
                    <div class="max-w-[75%] ${isOwn ? 'bg-accent/20' : 'bg-bg'} rounded-lg px-4 py-2">
                        ${!isOwn ? `<div class="font-mono text-[0.65rem] text-accent mb-1">${escapeHtml(msg.user_name)}</div>` : ''}
                        <div class="text-primary font-sans text-sm leading-relaxed">${escapeHtml(msg.message)}</div>
                        <div class="font-mono text-[0.6rem] text-secondary text-right mt-1">${msg.time}</div>
                    </div>
                `;
                list.appendChild(div);
            });

            lastMessageId = Math.max(...messages.map(m => m.id));

            if (wasAtBottom || hasOwnNew) {
                scrollToBottom();
            }

            if (hasOwnNew && soundEnabled) {
                playNotificationSound();
            }
        });
}

function fetchOnlineCount() {
    fetch(ONLINE_URL)
        .then(r => r.json())
        .then(data => {
            document.getElementById('online-count').textContent = `${data.online} online`;
        });
}

function sendMessage() {
    const input = document.getElementById('message-input');
    const message = input.value.trim();
    if (!message) return;

    document.getElementById('send-btn').disabled = true;

    fetch(MESSAGES_STORE_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN,
        },
        body: JSON.stringify({ message }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.error) {
            showToast(data.error);
            return;
        }
        input.value = '';
        document.getElementById('send-btn').disabled = false;
        scrollToBottom();
    })
    .catch(() => {
        showToast('Failed to send message.');
    })
    .finally(() => {
        document.getElementById('send-btn').disabled = false;
    });
}

function sendTyping() {
    if (!isTyping) return;
    fetch(TYPING_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN,
        },
        body: JSON.stringify({}),
    });
}

function fetchTypingStatus() {
    fetch(TYPING_STATUS_URL)
        .then(r => r.json())
        .then(data => {
            const typingUsers = data.typing.filter(name => name !== CURRENT_USER);
            const indicator = document.getElementById('typing-indicator');
            const text = document.getElementById('typing-text');

            if (typingUsers.length === 0) {
                indicator.classList.add('hidden');
                return;
            }

            const names = typingUsers.slice(0, 2).join(', ');
            const suffix = typingUsers.length > 2 ? ` and ${typingUsers.length - 2} others` : '';
            text.textContent = `${names}${suffix} typing...`;
            indicator.classList.remove('hidden');
        });
}

function copyRoomLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        showToast('Link copied!');
    });
}

function shareRoom(platform) {
    const url = window.location.href;
    const text = `Join my TempChat room: ${url}`;
    let shareUrl;
    if (platform === 'whatsapp') {
        shareUrl = `https://wa.me/?text=${encodeURIComponent(text)}`;
    } else {
        shareUrl = `https://t.me/share/url?url=${encodeURIComponent(url)}&text=${encodeURIComponent('Join my TempChat room')}`;
    }
    window.open(shareUrl, '_blank', 'width=600,height=400');
}

function toggleSound() {
    soundEnabled = !soundEnabled;
    document.getElementById('sound-toggle').textContent = `Sound: ${soundEnabled ? 'ON' : 'OFF'}`;
}

function playNotificationSound() {
    const audio = document.getElementById('notification-sound');
    audio.currentTime = 0;
    audio.play().catch(() => {});
}

function showToast(message) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.classList.remove('opacity-0', 'translate-y-4');
    toast.classList.add('opacity-100', 'translate-y-0');
    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-4');
        toast.classList.remove('opacity-100', 'translate-y-0');
    }, 3000);
}

function updateCountdown() {
    const expiredAt = new Date('{{ $room->expired_at }}').getTime();
    const now = new Date().getTime();
    const diff = expiredAt - now;

    if (diff <= 0) {
        document.getElementById('countdown').textContent = 'Expired';
        document.getElementById('countdown').classList.add('text-accent');
        return;
    }

    const hours = Math.floor(diff / (1000 * 60 * 60));
    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

    const countdown = document.getElementById('countdown');
    countdown.textContent = `${hours}h ${minutes}m ${seconds}s`;

    if (hours < 1) {
        countdown.classList.add('text-accent');
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.getElementById('message-input').addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
});

document.getElementById('message-input').addEventListener('input', function() {
    if (!isTyping) {
        isTyping = true;
        sendTyping();
    }

    clearTimeout(typingTimer);
    typingTimer = setTimeout(() => {
        isTyping = false;
    }, 300);
});

document.getElementById('messages-container').addEventListener('scroll', function() {
    isAtBottom = isUserAtBottom();
});

fetchMessages();
fetchOnlineCount();
updateCountdown();

setInterval(fetchMessages, 2000);
setInterval(fetchOnlineCount, 2000);
setInterval(fetchTypingStatus, 2000);
setInterval(updateCountdown, 1000);

fetchTypingStatus();
</script>
@endpush
