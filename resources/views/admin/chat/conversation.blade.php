{{-- resources/views/admin/chat/conversation.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'محادثة مع ' . $user->name)

@section('content')
<div class="bg-white rounded-xl shadow-md overflow-hidden h-[calc(100vh-200px)]">
    <div class="flex h-full">
        <!-- القائمة الجانبية -->
        <div class="w-80 border-l flex flex-col">
            <div class="p-4 border-b bg-gray-50">
                <h2 class="font-bold text-lg">💬 المحادثات</h2>
            </div>
            <div class="flex-1 overflow-y-auto">
                @foreach($conversations as $conv)
                <a href="{{ route('admin.chat.conversation', $conv['user']) }}" 
                   class="block p-4 border-b hover:bg-gray-50 transition {{ $conv['user']->id == $user->id ? 'bg-blue-50' : '' }}">
                    <div class="flex items-center gap-3">
                        <img src="{{ $conv['user']->avatar_url }}" class="w-10 h-10 rounded-full">
                        <div class="flex-1">
                            <p class="font-semibold">{{ $conv['user']->name }}</p>
                            <p class="text-sm text-gray-500 truncate">{{ Str::limit($conv['last_message']->message, 40) }}</p>
                        </div>
                        @if($conv['unread_count'] > 0)
                        <span class="bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $conv['unread_count'] }}
                        </span>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        
        <!-- منطقة المحادثة -->
        <div class="flex-1 flex flex-col">
            <!-- رأس المحادثة -->
            <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ $user->avatar_url }}" class="w-10 h-10 rounded-full">
                    <div>
                        <h3 class="font-bold">{{ $user->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $user->phone }}</p>
                    </div>
                </div>
                <form action="{{ route('admin.chat.delete-conversation', $user) }}" method="POST"
                      onsubmit="return confirm('حذف المحادثة؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline text-sm">🗑️ حذف المحادثة</button>
                </form>
            </div>
            
            <!-- الرسائل -->
            <div class="flex-1 overflow-y-auto p-4 space-y-3" id="messages-container">
                @foreach($messages as $message)
                <div class="flex {{ $message->sender_id == auth()->id() ? 'justify-end' : 'justify-start' }} message-item" data-id="{{ $message->id }}">
                    <div class="max-w-[70%] {{ $message->sender_id == auth()->id() ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-800' }} rounded-lg p-3">
                        <p class="text-sm">{{ $message->message }}</p>
                        <p class="text-xs {{ $message->sender_id == auth()->id() ? 'text-blue-200' : 'text-gray-400' }} mt-1">
                            {{ $message->created_at->format('H:i') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- إرسال رسالة -->
            <div class="p-4 border-t bg-gray-50">
                <form id="chat-form" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $user->id }}">
                    <input type="text" name="message" id="message-input" 
                           placeholder="اكتب رسالتك هنا..." 
                           class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           autocomplete="off">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        إرسال 📤
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let lastMessageId = {{ $messages->last()->id ?? 0 }};
    let pollingInterval = null;
    let isPolling = false;
    const userId = {{ $user->id }};
    const currentUserId = {{ auth()->id() }};
    
    // تخزين معرفات الرسائل المعروضة لتجنب التكرار
    let displayedMessageIds = new Set();
    
    // تهيئة معرفات الرسائل الموجودة
    document.querySelectorAll('.message-item').forEach(el => {
        const id = parseInt(el.getAttribute('data-id'));
        if (id) displayedMessageIds.add(id);
    });
    
    // إضافة رسالة للواجهة
    function appendMessage(msg) {
        // تجنب إضافة رسالة مكررة
        if (displayedMessageIds.has(msg.id)) {
            return;
        }
        
        const container = document.getElementById('messages-container');
        const div = document.createElement('div');
        const isFromMe = msg.sender_id == currentUserId;
        
        div.className = `flex ${isFromMe ? 'justify-end' : 'justify-start'} message-item`;
        div.setAttribute('data-id', msg.id);
        div.innerHTML = `
            <div class="max-w-[70%] ${isFromMe ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-800'} rounded-lg p-3">
                <p class="text-sm">${escapeHtml(msg.message)}</p>
                <p class="text-xs ${isFromMe ? 'text-blue-200' : 'text-gray-400'} mt-1">
                    ${msg.created_at || msg.time || 'الآن'}
                </p>
            </div>
        `;
        
        container.appendChild(div);
        displayedMessageIds.add(msg.id);
        
        // تحديث lastMessageId
        if (msg.id > lastMessageId) {
            lastMessageId = msg.id;
        }
        
        // تمرير للأسفل
        container.scrollTop = container.scrollHeight;
    }
    
    // إضافة رسالة متعددة (دفعة واحدة)
    function appendMessages(messages) {
        messages.forEach(msg => {
            if (!displayedMessageIds.has(msg.id)) {
                appendMessage(msg);
            }
        });
    }
    
    // الهروب من HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // جلب رسائل جديدة
    async function fetchNewMessages() {
        if (isPolling) return;
        isPolling = true;
        
        try {
            const response = await fetch(`{{ route('admin.chat.get-new') }}?user_id=${userId}&last_id=${lastMessageId}`);
            const data = await response.json();
            
            if (data.success && data.messages && data.messages.length > 0) {
                // تحديث lastMessageId بالقيمة الجديدة من السيرفر
                if (data.last_id && data.last_id > lastMessageId) {
                    lastMessageId = data.last_id;
                }
                appendMessages(data.messages);
            }
        } catch (error) {
            console.error('Error fetching messages:', error);
        } finally {
            isPolling = false;
        }
    }
    
    // إرسال رسالة
    document.getElementById('chat-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const input = document.getElementById('message-input');
        const message = input.value.trim();
        if (!message) return;
        
        // تعطيل الزر مؤقتاً
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'جاري الإرسال...';
        
        try {
            const response = await fetch('{{ route("admin.chat.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    receiver_id: userId,
                    message: message
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // إضافة الرسالة المرسلة فوراً
                appendMessage(data.message);
                input.value = '';
                
                // تحديث lastMessageId
                if (data.message.id > lastMessageId) {
                    lastMessageId = data.message.id;
                }
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert('حدث خطأ في إرسال الرسالة');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'إرسال 📤';
        }
    });
    
    // بدء polling كل 3 ثواني (أبطأ قليلاً لتقليل الضغط)
    pollingInterval = setInterval(fetchNewMessages, 3000);
    
    // جلب الرسائل فور تحميل الصفحة
    fetchNewMessages();
    
    // تمرير للأسفل عند التحميل
    const container = document.getElementById('messages-container');
    container.scrollTop = container.scrollHeight;
    
    // إيقاف polling عند المغادرة
    window.addEventListener('beforeunload', () => {
        if (pollingInterval) {
            clearInterval(pollingInterval);
            pollingInterval = null;
        }
    });
</script>
@endpush
@endsection