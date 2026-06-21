<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Driver - FoodCourt</title>
    <script src="https://cdn.tailwindcss.com"></script> 
    <style>
        .scroll-area::-webkit-scrollbar { width: 5px; }
        .scroll-area::-webkit-scrollbar-track { background: transparent; }
        .scroll-area::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 px-4 py-3 shadow-sm">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="text-xl">🛵</span>
                <h1 class="text-lg font-bold text-slate-800">Driver Hub <span class="text-orange-500">FoodCourt</span></h1>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-semibold bg-rose-50 text-rose-600 px-3 py-1.5 rounded-lg hover:bg-rose-100 transition">
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto p-4 space-y-6">
        
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm p-3 rounded-xl shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Profil Pengantar</span>
                <h2 class="text-xl font-bold text-slate-800 mt-1">{{ $user->name }}</h2>
                <p class="text-sm text-slate-500">NIM: {{ $user->nim }}</p>
            </div>

            <form action="{{ route('driver.toggle.status') }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <button type="submit" class="w-full text-center px-5 py-3 rounded-xl font-bold text-sm transition shadow-sm {{ $user->is_online ? 'bg-emerald-500 text-white hover:bg-emerald-600' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                    Status: {{ $user->is_online ? '🟢 ONLINE (Siap Antar)' : '🔴 OFFLINE' }}
                </button>
            </form>
        </div>

        <div id="orders-container">
            <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-3">Tugas Pengantaran Hari Ini</h3>

            {{-- Wrapper Kosong --}}
            <div id="empty-order-state" class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-slate-400 {{ $orders->isEmpty() ? '' : 'hidden' }}">
                <span class="text-3xl block mb-2">📦</span>
                <p class="text-sm">Belum ada pesanan yang ditugaskan kepada Anda hari ini.</p>
            </div>

            {{-- Wrapper Daftar Pesanan --}}
            <div id="orders-list" class="space-y-4 {{ $orders->isEmpty() ? 'hidden' : '' }}">
                @foreach($orders as $order)
                    <div id="order-card-{{ $order->id }}" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm relative overflow-hidden">
                        
                        <div class="absolute top-4 right-4">
                            <span id="status-badge-{{ $order->id }}" class="text-xs px-2.5 py-1 rounded-full font-bold uppercase 
                                {{ $order->status === 'selesai' ? 'bg-emerald-50 text-emerald-600' : 
                                   ($order->status === 'dikirim' ? 'bg-amber-50 text-amber-600' : 
                                   ($order->status === 'diproses' ? 'bg-blue-50 text-blue-600' : 'bg-slate-100 text-slate-600')) }}">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div class="border-b border-slate-100 pb-3 mb-3">
                            <span class="text-xs text-slate-400 font-mono">ID PESANAN: #{{ $order->id }}</span>
                            <h4 class="font-bold text-slate-700 mt-0.5">Pemesan: {{ $order->user->name }}</h4>
                            <p class="text-xs text-slate-500">Waktu Order: {{ $order->created_at->format('H:i') }} WIB</p>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-xl mb-4 text-xs text-slate-600 space-y-1">
                            <div><strong class="text-slate-700">Catatan Lokasi:</strong> {{ $order->delivery_notes ?? 'Tidak ada catatan khusus.' }}</div>
                            <div><strong class="text-slate-700">Metode Bayar:</strong> {{ $order->payment_method ?? 'COD' }}</div>
                            <div><strong class="text-slate-700">Total Tagihan:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                        </div>

                        <div class="mb-4">
                            <p class="text-xs font-bold text-slate-400 mb-1">Item yang diantar:</p>
                            <ul class="text-xs text-slate-600 space-y-1 list-disc list-inside">
                                @foreach($order->items as $item)
                                    <li>{{ $item->quantity }}x {{ $item->menu->name }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div id="action-container-{{ $order->id }}">
                            @if(strtolower($order->status) !== 'selesai')
                                <form onsubmit="updateOrderStatus(event, this, {{ $order->id }})">
                                    @csrf
                                    
                                    @if(strtolower($order->status) === 'pending')
                                        <input type="hidden" name="status" value="diproses">
                                        <button type="submit" class="w-full text-center bg-blue-500 hover:bg-blue-600 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition shadow-sm">
                                            👨‍🍳 Ambil & Siapkan Makanan
                                        </button>
                                        
                                    @elseif(strtolower($order->status) === 'diproses')
                                        <input type="hidden" name="status" value="dikirim">
                                        <button type="submit" class="w-full text-center bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition shadow-sm">
                                            🚀 Mulai Menuju ke Kelas
                                        </button>
                                        
                                    @elseif(strtolower($order->status) === 'dikirim')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="w-full text-center bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition shadow-sm">
                                            ✔ Tandai Sudah Sampai / Selesai
                                        </button>
                                    @endif
                                </form>
                            @else
                                <div class="text-center text-xs text-emerald-600 font-medium bg-emerald-50/50 py-2 rounded-xl border border-emerald-100 mb-2">
                                    Pesanan ini telah sukses diantarkan ✨
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <button type="button" onclick="toggleChatBox({{ $order->id }})" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2 px-3 rounded-xl text-xs flex items-center justify-center gap-1.5 transition">
                                💬 Chat Pembeli ({{ $order->user->name }}) 
                                <span id="chat-alert-{{ $order->id }}" class="hidden w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                            </button>
                            
                            <div id="chat-box-{{ $order->id }}" class="hidden mt-3 border border-slate-200 rounded-xl bg-slate-50 flex flex-col h-64 overflow-hidden shadow-inner transition duration-200">
                                <div class="bg-slate-200 px-3 py-2 text-[11px] font-bold text-slate-700 flex justify-between items-center border-b border-slate-300">
                                    <span>Pelanggan: {{ $order->user->name }}</span>
                                    <span class="text-[9px] bg-emerald-500 text-white px-1.5 py-0.5 rounded font-mono uppercase tracking-widest">Live</span>
                                </div>
                                <div id="chat-messages-{{ $order->id }}" class="flex-1 p-3 overflow-y-auto space-y-2 text-xs scroll-area flex flex-col">
                                    @if($order->messages && $order->messages->count() > 0)
                                        @foreach($order->messages as $msg)
                                            <div class="flex flex-col {{ $msg->user_id == $user->id ? 'items-end' : 'items-start' }}">
                                                <div class="p-2.5 rounded-2xl max-w-[85%] break-words shadow-sm {{ $msg->user_id == $user->id ? 'bg-orange-500 text-white rounded-tr-none' : 'bg-white text-slate-700 border border-slate-200 rounded-tl-none' }}">
                                                    {{ $msg->message }}
                                                </div>
                                                <span class="text-[8px] text-gray-400 mt-0.5 px-1">{{ $msg->created_at->format('H:i') }}</span>
                                            </div>
                                        @endforeach
                                    @else
                                        <p id="chat-empty-{{ $order->id }}" class="text-center text-slate-400 text-[10px] py-12 my-auto">Belum ada percakapan. Kirim pesan untuk menyapa konsumen.</p>
                                    @endif
                                </div>
                                
                                <div id="chat-input-container-{{ $order->id }}" class="w-full">
                                    @if(strtolower($order->status) === 'selesai')
                                        <div class="p-2.5 border-t border-slate-200 bg-slate-100 text-center flex items-center justify-center">
                                            <span class="text-[10px] text-slate-500 font-bold">🔒 Obrolan berakhir (Pesanan Selesai)</span>
                                        </div>
                                    @else
                                        <form onsubmit="sendLiveMessage(event, {{ $order->id }})" class="p-2 border-t border-slate-200 bg-white flex gap-1.5 items-center">
                                            @csrf
                                            <input type="text" id="chat-input-{{ $order->id }}" placeholder="Ketik pesan ke konsumen..." class="flex-1 px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-orange-400 bg-slate-50" autocomplete="off">
                                            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition flex-none shadow-sm">Kirim</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </main>

    @vite(['resources/js/app.js'])
    
    <script>
        const CURRENT_USER_ID = "{{ $user->id }}";

        function toggleChatBox(orderId) {
            const chatBox = document.getElementById(`chat-box-${orderId}`);
            const alertBadge = document.getElementById(`chat-alert-${orderId}`);
            if (chatBox) {
                chatBox.classList.toggle('hidden');
                if (!chatBox.classList.contains('hidden')) {
                    if(alertBadge) alertBadge.classList.add('hidden');
                    scrollChatBottom(orderId);
                }
            }
        }

        function scrollChatBottom(orderId) {
            const container = document.getElementById(`chat-messages-${orderId}`);
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        }

        function sendLiveMessage(event, orderId) {
            event.preventDefault();
            const inputEl = document.getElementById(`chat-input-${orderId}`);
            const text = inputEl.value.trim();
            if (!text) return;

            inputEl.value = ''; 

            fetch(`/orders/${orderId}/chat`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: text })
            })
            .catch(err => console.error('Gagal mengirim pesan:', err));
        }

        // UPDATE STATUS TANPA RELOAD
        function updateOrderStatus(event, form, orderId) {
            event.preventDefault();
            
            const formData = new FormData(form);
            const nextStatus = formData.get('status');
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.innerText = "Memproses...";
            btn.disabled = true;

            fetch(`/driver/order/${orderId}/update-status`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ status: nextStatus })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    updateOrderUI(orderId, nextStatus);
                } else {
                    btn.innerText = originalText;
                    btn.disabled = false;
                }
            })
            .catch(err => {
                console.error('Gagal update status:', err);
                btn.innerText = originalText;
                btn.disabled = false;
            });
        }

        function updateOrderUI(orderId, status) {
            const badge = document.getElementById(`status-badge-${orderId}`);
            if (badge) {
                badge.innerText = status;
                let colorClass = 'bg-slate-100 text-slate-600';
                if (status === 'selesai') colorClass = 'bg-emerald-50 text-emerald-600';
                else if (status === 'dikirim') colorClass = 'bg-amber-50 text-amber-600';
                else if (status === 'diproses') colorClass = 'bg-blue-50 text-blue-600';
                
                badge.className = `text-xs px-2.5 py-1 rounded-full font-bold uppercase ${colorClass}`;
            }

            const actionContainer = document.getElementById(`action-container-${orderId}`);
            if (actionContainer) {
                if (status === 'diproses') {
                    actionContainer.innerHTML = `
                        <form onsubmit="updateOrderStatus(event, this, ${orderId})">
                            <input type="hidden" name="status" value="dikirim">
                            <button type="submit" class="w-full text-center bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition shadow-sm">
                                🚀 Mulai Menuju ke Kelas
                            </button>
                        </form>`;
                } else if (status === 'dikirim') {
                    actionContainer.innerHTML = `
                        <form onsubmit="updateOrderStatus(event, this, ${orderId})">
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit" class="w-full text-center bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition shadow-sm">
                                ✔ Tandai Sudah Sampai / Selesai
                            </button>
                        </form>`;
                } else if (status === 'selesai') {
                    actionContainer.innerHTML = `
                        <div class="text-center text-xs text-emerald-600 font-medium bg-emerald-50/50 py-2 rounded-xl border border-emerald-100 mb-2">
                            Pesanan ini telah sukses diantarkan ✨
                        </div>`;
                    
                    const chatInputContainer = document.getElementById(`chat-input-container-${orderId}`);
                    if (chatInputContainer) {
                        chatInputContainer.innerHTML = `
                            <div class="p-2.5 border-t border-slate-200 bg-slate-100 text-center flex items-center justify-center">
                                <span class="text-[10px] text-slate-500 font-bold">🔒 Obrolan berakhir (Pesanan Selesai)</span>
                            </div>`;
                    }
                }
            }
        }

        // BINDING CHAT REALTIME (Dibuat reusable untuk pesanan baru)
        function bindEchoChat(orderId) {
            if (typeof window.Echo !== 'undefined') {
                window.Echo.channel(`order-chat.${orderId}`)
                    .listen('.MessageSent', (data) => {
                        const chatContainer = document.getElementById(`chat-messages-${orderId}`);
                        const emptyText = document.getElementById(`chat-empty-${orderId}`);
                        
                        if (emptyText) emptyText.remove();

                        const isMe = data.message.user_id == CURRENT_USER_ID;
                        const bubbleWrapper = document.createElement('div');
                        bubbleWrapper.className = `flex flex-col ${isMe ? 'items-end' : 'items-start'}`;

                        const now = new Date();
                        const formattedTime = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');

                        bubbleWrapper.innerHTML = `
                            <div class="p-2.5 rounded-2xl max-w-[85%] break-words shadow-sm ${isMe ? 'bg-orange-500 text-white rounded-tr-none' : 'bg-white text-slate-700 border border-slate-200 rounded-tl-none'}">
                                ${data.message.message}
                            </div>
                            <span class="text-[8px] text-gray-400 mt-0.5 px-1">${formattedTime}</span>
                        `;

                        if (chatContainer) {
                            chatContainer.appendChild(bubbleWrapper);
                            scrollChatBottom(orderId);
                        }

                        const chatBox = document.getElementById(`chat-box-${orderId}`);
                        if (chatBox && chatBox.classList.contains('hidden')) {
                            const alertBadge = document.getElementById(`chat-alert-${orderId}`);
                            if (alertBadge) alertBadge.classList.remove('hidden');
                        }
                    });
            }
        }

        // FUNGSI TARIK PESANAN BARU OTOMATIS TANPA REFRESH HALAMAN (SMART DOM FETCH)
        async function syncNewOrdersAutomatic() {
            try {
                const res = await fetch(window.location.href);
                const html = await res.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                const fetchedList = doc.getElementById('orders-list');
                const currentList = document.getElementById('orders-list');
                const emptyState = document.getElementById('empty-order-state');

                // Jika server mengirimkan list pesanan yang tidak kosong
                if (fetchedList && fetchedList.children.length > 0) {
                    if (emptyState) emptyState.classList.add('hidden');
                    if (currentList) currentList.classList.remove('hidden');

                    Array.from(fetchedList.children).forEach(newCard => {
                        if (newCard.id && newCard.id.startsWith('order-card-')) {
                            const orderId = newCard.id.split('-')[2];
                            const existingCard = document.getElementById(newCard.id);

                            // Jika ini kartu pesanan baru, langsung suntik ke posisi paling atas
                            if (!existingCard) {
                                currentList.insertBefore(newCard, currentList.firstChild);
                                // Sambungkan koneksi socket chat ke pesanan baru ini
                                bindEchoChat(orderId);
                            }
                        }
                    });
                }
            } catch(e) {
                console.error("Gagal sinkronisasi pesanan masuk:", e);
            }
        }

        // Jalankan polling setiap 5 detik
        setInterval(syncNewOrdersAutomatic, 5000);

        // Bind chat saat pertama kali halaman dimuat (untuk pesanan yang sudah ada)
        document.addEventListener('DOMContentLoaded', () => {
            @foreach($orders as $order)
                bindEchoChat({{ $order->id }});
            @endforeach
        });

    </script>
</body>
</html>