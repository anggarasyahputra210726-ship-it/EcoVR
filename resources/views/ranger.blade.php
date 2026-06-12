@extends('layouts.app')
@section('title', 'Ranger AI')

@section('styles')
<style>
.bubble-user { background: #3ECF6A; color: #050F07; border-radius: 16px 4px 16px 16px; }
.bubble-bot  { background: #0F1F11; border: 1px solid #1A3A1D; border-radius: 4px 16px 16px 16px; }
#chatBox { height: 440px; overflow-y: auto; }
#chatBox::-webkit-scrollbar { width: 3px; }
#chatBox::-webkit-scrollbar-thumb { background: #1A3A1D; }
.typing-dot { animation: blink 1s infinite; }
.typing-dot:nth-child(2) { animation-delay: 0.2s; }
.typing-dot:nth-child(3) { animation-delay: 0.4s; }
@keyframes blink { 0%,100%{opacity:0.2} 50%{opacity:1} }
</style>
@endsection

@section('content')

<div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-2xl bg-eco-card border border-eco-border flex items-center justify-center text-2xl">🌿</div>
        <div>
            <h2 class="text-2xl font-black text-white">Ranger Borneo</h2>
            <p class="text-eco-muted text-sm">AI Asisten Hutan Kalimantan · Powered by Groq Llama 3</p>
        </div>
        <div class="ml-auto flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-eco-green animate-pulse"></div>
            <span class="text-eco-green text-xs">Online</span>
        </div>
    </div>

    <!-- Quick questions -->
    <div class="flex flex-wrap gap-2 mb-4">
        @php
        $quickQ = ['Apa itu deforestasi?','Mengapa orangutan terancam?','Dampak kebakaran hutan?','Cara menjaga hutan?','Berapa luas hutan Kalimantan?'];
        @endphp
        @foreach($quickQ as $q)
        <button onclick="sendQuick('{{ $q }}')" class="btn-ghost text-xs py-2 px-3">{{ $q }}</button>
        @endforeach
    </div>

    <!-- Chat box -->
    <div class="card mb-4">
        <div id="chatBox" class="p-4 flex flex-col gap-3">
            <!-- Welcome message -->
            <div class="flex gap-3">
                <span class="text-xl mt-1">🌿</span>
                <div class="bubble-bot p-4 text-sm leading-relaxed max-w-lg">
                    Halo! Saya <strong>Ranger Borneo</strong>, asisten AI khusus hutan Kalimantan. 🦧<br><br>
                    Tanyakan apa saja tentang deforestasi, satwa liar, atau cara menjaga hutan. Saya siap membantu!
                </div>
            </div>
        </div>
    </div>

    <!-- Input -->
    <div class="card p-3 flex gap-3 items-end">
        <textarea id="msgInput" rows="2" placeholder="Tanya tentang hutan Kalimantan..."
            class="flex-1 bg-transparent text-eco-text text-sm resize-none outline-none placeholder-eco-muted"
            onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendMessage();}"></textarea>
        <button onclick="sendMessage()" id="btnSend"
            class="btn-primary text-sm px-5 py-2 flex-shrink-0">➤ Kirim</button>
    </div>
    <p class="text-eco-muted text-xs text-center mt-2">Enter untuk kirim · Shift+Enter untuk baris baru</p>
</div>

@endsection

@section('scripts')
<script>
var chatHistory = [];

function sendQuick(q) {
    document.getElementById('msgInput').value = q;
    sendMessage();
}

function sendMessage() {
    var input = document.getElementById('msgInput');
    var msg = input.value.trim();
    if (!msg) return;
    input.value = '';

    // Tampilkan pesan user
    appendUserMessage(msg);

    // Tampilkan loading
    var loadingId = appendBotLoading();

    // Kirim ke backend Laravel
    fetch('/api/ranger', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message: msg, history: chatHistory })
    })
    .then(r => r.json())
    .then(data => {
        removeLoading(loadingId);
        if (data.reply) {
            appendBotMessage(data.reply);
            chatHistory.push({role:'user', content: msg});
            chatHistory.push({role:'assistant', content: data.reply});
            if (chatHistory.length > 20) chatHistory = chatHistory.slice(-20);
        } else {
            appendBotMessage('❌ ' + (data.error || 'Terjadi kesalahan. Coba lagi.'));
        }
    })
    .catch(() => {
        removeLoading(loadingId);
        appendBotMessage('❌ Gagal terhubung. Pastikan server Laravel berjalan dan API key Groq sudah diisi.');
    });
}

function appendUserMessage(text) {
    var box = document.getElementById('chatBox');
    var div = document.createElement('div');
    div.className = 'flex justify-end';
    div.innerHTML = '<div class="bubble-user p-4 text-sm max-w-sm">' + escapeHtml(text) + '</div>';
    box.appendChild(div);
    scrollDown();
}

function appendBotMessage(text) {
    var box = document.getElementById('chatBox');
    var div = document.createElement('div');
    div.className = 'flex gap-3';
    div.innerHTML = '<span class="text-xl mt-1">🌿</span>' +
        '<div class="bubble-bot p-4 text-sm leading-relaxed max-w-lg">' + escapeHtml(text).replace(/\n/g,'<br>') + '</div>';
    box.appendChild(div);
    scrollDown();
}

function appendBotLoading() {
    var id = 'loading-' + Date.now();
    var box = document.getElementById('chatBox');
    var div = document.createElement('div');
    div.id = id;
    div.className = 'flex gap-3';
    div.innerHTML = '<span class="text-xl mt-1">🌿</span>' +
        '<div class="bubble-bot p-4 flex gap-1 items-center">' +
        '<span class="typing-dot text-eco-green text-xl">●</span>' +
        '<span class="typing-dot text-eco-green text-xl">●</span>' +
        '<span class="typing-dot text-eco-green text-xl">●</span>' +
        '</div>';
    box.appendChild(div);
    scrollDown();
    return id;
}

function removeLoading(id) {
    var el = document.getElementById(id);
    if (el) el.remove();
}

function scrollDown() {
    var box = document.getElementById('chatBox');
    box.scrollTop = box.scrollHeight;
}

function escapeHtml(text) {
    return text.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}
</script>
@endsection
