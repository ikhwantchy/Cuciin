# 💬 CARA AKTIFKAN CHAT INTERNAL DI LANDING PAGE

## ✅ Yang Sudah Dilakukan:

1. ✅ **Tombol "Chat WhatsApp" sudah diganti** jadi "Chat dengan Admin"
2. ✅ **Link sudah diubah** dari WhatsApp eksternal ke sistem internal
3. ✅ **Auto-redirect** ke login jika belum login

## 🔧 Cara Kerja Sekarang:

### **Untuk User yang Belum Login:**
- Klik "Chat dengan Admin" → Redirect ke halaman login
- Setelah login → Masuk ke dashboard

### **Untuk User yang Sudah Login:**
- Klik "Chat dengan Admin" → Langsung ke dashboard dengan hash `#chat`

## 📝 Cara Mengaktifkan Chat di Dashboard:

### **Opsi 1: Tambah Floating Chat Button**

Tambahkan floating chat button di `resources/views/layouts/customer.blade.php`:

```blade
{{-- Floating Chat Button --}}
<div class="floating-chat-btn" id="chatFloatingBtn">
    <i class="fa-solid fa-comments"></i>
    <span class="chat-badge" id="chatBadge" style="display: none;">0</span>
</div>

{{-- Chat Modal --}}
<div class="chat-modal" id="chatModal">
    <div class="chat-modal-header">
        <h5><i class="fa-solid fa-comments me-2"></i>Chat dengan Admin</h5>
        <button class="chat-close-btn" id="chatCloseBtn">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    <div class="chat-modal-body" id="chatMessages">
        {{-- Messages will be loaded here --}}
    </div>
    <div class="chat-modal-footer">
        <form id="chatForm">
            @csrf
            <input type="text" id="chatInput" placeholder="Ketik pesan..." required>
            <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
        </form>
    </div>
</div>

<style>
.floating-chat-btn {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    z-index: 999;
    transition: all 0.3s ease;
}

.floating-chat-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
}

.chat-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ef4444;
    color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
}

.chat-modal {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 350px;
    height: 500px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    display: none;
    flex-direction: column;
    z-index: 1000;
    overflow: hidden;
}

.chat-modal.active {
    display: flex;
}

.chat-modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chat-close-btn {
    background: none;
    border: none;
    color: white;
    font-size: 20px;
    cursor: pointer;
}

.chat-modal-body {
    flex: 1;
    padding: 1rem;
    overflow-y: auto;
    background: #f9fafb;
}

.chat-modal-footer {
    padding: 1rem;
    border-top: 1px solid #e5e7eb;
}

.chat-modal-footer form {
    display: flex;
    gap: 0.5rem;
}

.chat-modal-footer input {
    flex: 1;
    padding: 0.75rem;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    outline: none;
}

.chat-modal-footer button {
    padding: 0.75rem 1rem;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

@media (max-width: 768px) {
    .chat-modal {
        width: calc(100% - 40px);
        height: calc(100vh - 160px);
    }
}
</style>

<script>
// Toggle chat modal
document.getElementById('chatFloatingBtn').addEventListener('click', function() {
    document.getElementById('chatModal').classList.toggle('active');
});

document.getElementById('chatCloseBtn').addEventListener('click', function() {
    document.getElementById('chatModal').classList.remove('active');
});

// Auto-open chat if hash is #chat
if (window.location.hash === '#chat') {
    document.getElementById('chatModal').classList.add('active');
}

// Chat form submit
document.getElementById('chatForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const message = document.getElementById('chatInput').value;
    
    // Send message via AJAX
    fetch('{{ route("customer.chat.send") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message: message })
    })
    .then(response => response.json())
    .then(data => {
        // Add message to chat
        document.getElementById('chatInput').value = '';
        loadMessages();
    });
});

// Load messages
function loadMessages() {
    fetch('{{ route("customer.chat.conversation") }}')
        .then(response => response.json())
        .then(data => {
            const chatBody = document.getElementById('chatMessages');
            chatBody.innerHTML = '';
            
            data.messages.forEach(msg => {
                const messageDiv = document.createElement('div');
                messageDiv.className = msg.is_admin ? 'chat-message admin' : 'chat-message customer';
                messageDiv.innerHTML = `
                    <div class="message-content">${msg.message}</div>
                    <div class="message-time">${msg.time}</div>
                `;
                chatBody.appendChild(messageDiv);
            });
            
            chatBody.scrollTop = chatBody.scrollHeight;
        });
}

// Load messages every 5 seconds
setInterval(loadMessages, 5000);
loadMessages();
</script>
```

### **Opsi 2: Redirect ke Halaman Chat Terpisah**

Jika sudah ada halaman chat terpisah, ubah link di `welcome.blade.php`:

```blade
@auth
    <a href="{{ route('customer.chat.index') }}" class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-bold text-primary">
        <i class="fa-solid fa-comments me-2"></i> Chat dengan Admin
    </a>
@else
    <a href="{{ route('login') }}?redirect=chat" class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-bold text-primary">
        <i class="fa-solid fa-comments me-2"></i> Chat dengan Admin
    </a>
@endauth
```

## 🎯 Rekomendasi:

**Gunakan Opsi 1 (Floating Chat Button)** karena:
- ✅ Lebih modern dan user-friendly
- ✅ Tidak perlu pindah halaman
- ✅ Bisa diakses dari mana saja
- ✅ Real-time updates

## 📝 Checklist:

- [x] Ubah tombol WhatsApp jadi Chat Internal
- [ ] Tambah floating chat button (Opsi 1)
- [ ] Test chat functionality
- [ ] Pastikan route chat sudah ada
- [ ] Test di mobile view

---

**Status:** ✅ Tombol sudah diubah! Tinggal pilih opsi implementasi chat.

Mau pakai floating chat button (Opsi 1) atau redirect ke halaman chat (Opsi 2)?
