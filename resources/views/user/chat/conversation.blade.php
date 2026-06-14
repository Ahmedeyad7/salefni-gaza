{{-- resources/views/user/chat/conversation.blade.php --}}
@extends('layouts.app')

@section('title', 'محادثة مع ' . $user->name)

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-2xl shadow-md overflow-hidden" style="margin-top: 100px">
            <!-- Header -->
            <div class="bg-gradient-to-r from-pal-green to-pal-green-light px-6 py-4 text-white">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <img src="{{ $user->avatar_url }}" class="w-10 h-10 rounded-full border-2 border-white">
                        <div>
                            <h2 class="font-bold">{{ $user->name }}</h2>
                            <p class="text-xs text-green-100">{{ $user->location_area }}</p>
                        </div>
                    </div>
                    <div class="text-sm bg-white/20 px-3 py-1 rounded-full">
                        <i class="fas fa-exchange-alt ml-1"></i> عرض على: {{ $offer->item->name }}
                    </div>
                </div>
            </div>
            
            <!-- معلومات التواصل -->
            <div class="bg-yellow-50 border-b border-yellow-200 px-6 py-3">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-4">
                        <div>
                            <p class="text-sm text-gray-600">📞 رقم الهاتف:</p>
                            <p class="font-mono font-bold text-pal-black dir-ltr">{{ $user->phone }}</p>
                        </div>
                        @if($user->email)
                        <div>
                            <p class="text-sm text-gray-600">📧 البريد الإلكتروني:</p>
                            <p class="font-medium text-pal-black">{{ $user->email }}</p>
                        </div>
                        @endif
                    </div>
                    <a href="https://wa.me/{{ $user->phone }}" target="_blank" 
                       class="bg-green-500 text-white px-4 py-2 rounded-full text-sm hover:bg-green-600 transition flex items-center gap-2">
                        <i class="fab fa-whatsapp"></i> تواصل عبر واتساب
                    </a>
                </div>
            </div>
            
            <!-- Messages Area -->
            <div class="h-96 overflow-y-auto p-4 space-y-3 bg-gray-50" id="messages-container">
                @foreach($messages as $message)
                <div class="flex {{ $message->sender_id == auth()->id() ? 'justify-end' : 'justify-start' }} message-item" data-id="{{ $message->id }}">
                    <div class="max-w-[70%] {{ $message->sender_id == auth()->id() ? 'bg-pal-green text-white' : 'bg-white text-gray-800 shadow' }} rounded-2xl p-3">
                        <p class="text-sm">{{ $message->message }}</p>
                        <p class="text-xs {{ $message->sender_id == auth()->id() ? 'text-green-100' : 'text-gray-400' }} mt-1">
                            {{ $message->created_at->format('H:i') }}
                            @if($message->sender_id == auth()->id())
                                @if($message->is_read)
                                    <i class="fas fa-check-double mr-1"></i>
                                @else
                                    <i class="fas fa-check mr-1"></i>
                                @endif
                            @endif
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Input Area -->
            <div class="p-4 border-t bg-white">
                <form id="chat-form" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $user->id }}">
                    <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                    <input type="text" name="message" id="message-input" 
                           placeholder="اكتب رسالتك هنا..." 
                           class="flex-1 px-4 py-3 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-pal-green"
                           autocomplete="off">
                    <button type="submit" class="bg-pal-green text-white px-6 py-3 rounded-full hover:bg-pal-green-light transition">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <div class="mt-4 text-center">
            <a href="{{ route('user.chat.index') }}" class="text-pal-green hover:underline text-sm">
                <i class="fas fa-arrow-right ml-1"></i> العودة إلى المحادثات
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let lastMessageId = {{ $messages->last()->id ?? 0 }};
    let pollingInterval = null;
    const userId = {{ $user->id }};
    const currentUserId = {{ auth()->id() }};
    let displayedMessageIds = new Set();
    
    // تهيئة المعرفات الموجودة
    document.querySelectorAll('.message-item').forEach(el => {
        const id = parseInt(el.getAttribute('data-id'));
        if (id) displayedMessageIds.add(id);
    });
    
    function appendMessage(msg, isFromMe = false) {
        if (displayedMessageIds.has(msg.id)) return;
        
        const container = document.getElementById('messages-container');
        const div = document.createElement('div');
        div.className = `flex ${isFromMe ? 'justify-end' : 'justify-start'} message-item`;
        div.setAttribute('data-id', msg.id);
        div.innerHTML = `
            <div class="max-w-[70%] ${isFromMe ? 'bg-pal-green text-white' : 'bg-white text-gray-800 shadow'} rounded-2xl p-3">
                <p class="text-sm">${escapeHtml(msg.message)}</p>
                <p class="text-xs ${isFromMe ? 'text-green-100' : 'text-gray-400'} mt-1">
                    ${msg.created_at}
                    ${isFromMe ? '<i class="fas fa-check mr-1"></i>' : ''}
                </p>
            </div>
        `;
        container.appendChild(div);
        displayedMessageIds.add(msg.id);
        if (msg.id > lastMessageId) lastMessageId = msg.id;
        container.scrollTop = container.scrollHeight;
    }
    
    function appendMessages(messages) {
        messages.forEach(msg => {
            if (!displayedMessageIds.has(msg.id)) {
                appendMessage(msg, msg.is_from_me);
            }
        });
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    async function fetchNewMessages() {
        try {
            const response = await fetch(`{{ route('user.chat.new-messages') }}?user_id=${userId}&last_id=${lastMessageId}`);
            const data = await response.json();
            if (data.success && data.messages.length > 0) {
                appendMessages(data.messages);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }
    
    document.getElementById('chat-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const input = document.getElementById('message-input');
        const message = input.value.trim();
        if (!message) return;
        
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        
        try {
            const response = await fetch('{{ route("user.chat.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    receiver_id: userId,
                    message: message,
                    offer_id: {{ $offer->id }}
                })
            });
            
            const data = await response.json();
            if (data.success) {
                appendMessage(data.message, true);
                input.value = '';
                if (data.message.id > lastMessageId) lastMessageId = data.message.id;
            }
        } catch (error) {
            console.error('Error:', error);
        } finally {
            submitBtn.disabled = false;
        }
    });
    
    pollingInterval = setInterval(fetchNewMessages, 3000);
    
    const container = document.getElementById('messages-container');
    container.scrollTop = container.scrollHeight;
    
    window.addEventListener('beforeunload', () => {
        if (pollingInterval) clearInterval(pollingInterval);
    });
</script>
@endpush
@endsection