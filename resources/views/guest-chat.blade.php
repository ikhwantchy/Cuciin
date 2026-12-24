<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>Chat dengan Admin - Dosbros</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Inter', Roboto, 'Inter', 'Inter', 'Inter';
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('/images/hero-background.jpg') center/cover fixed;
            height: 100vh;
            overflow: hidden;
        }

        .chat-container {
            display: flex;
            flex-direction: column;
            height: 100vh;
            max-width: 100%;
            margin: 0 auto;
            background: white;
        }

        /* Header */
        .chat-header {
            background: #047857;
            color: white;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .back-button {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .chat-header-info {
            flex: 1;
        }

        .chat-header-title {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .chat-header-status {
            font-size: 0.875rem;
            opacity: 0.9;
        }

        /* Welcome Screen */
        .welcome-screen {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            text-align: center;
        }

        .welcome-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #047857 0%, #064e3b 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .welcome-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 0.75rem;
        }

        .welcome-subtitle {
            font-size: 1rem;
            color: #666;
            margin-bottom: 2rem;
            max-width: 400px;
        }

        .name-input-group {
            width: 100%;
            max-width: 400px;
        }

        .name-input {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }

        .name-input:focus {
            outline: none;
            border-color: #047857;
            box-shadow: 0 0 0 4px rgba(4, 120, 87, 0.1);
        }

        .start-chat-button {
            width: 100%;
            padding: 1rem 2rem;
            background: #047857;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.125rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }

        .start-chat-button:hover {
            background: #064e3b;
            transform: translateY(-1px);
        }

        /* Chat Messages */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            background: #f9fafb;
            display: none;
        }

        .chat-messages.active {
            display: block;
        }

        .message {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* User messages on the right */
        .message.user,
        .message.guest {
            flex-direction: row-reverse;
        }

        /* Bot and admin messages on the left */
        .message.bot,
        .message.admin {
            flex-direction: row;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.25rem;
        }

        .message.admin .message-avatar {
            background: #047857;
            color: white;
        }

        .message.bot .message-avatar {
            background: #8b5cf6;
            color: white;
        }

        .message.guest .message-avatar,
        .message.customer .message-avatar,
        .message.user .message-avatar {
            background: #10b981;
            color: white;
        }

        .message-content {
            max-width: 70%;
        }

        .message-bubble {
            background: white;
            padding: 0.875rem 1.125rem;
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            word-wrap: break-word;
        }

        .message.guest .message-bubble,
        .message.user .message-bubble {
            background: #047857;
            color: white;
        }

        .message-time {
            font-size: 0.75rem;
            color: #9ca3af;
            margin-top: 0.375rem;
            padding: 0 0.25rem;
        }

        .message.guest .message-time,
        .message.user .message-time {
            text-align: right;
        }

        /* Chat Input */
        .chat-input-container {
            padding: 1rem;
            background: white;
            border-top: 1px solid #e5e7eb;
            border-radius: 0 0 16px 16px;
            display: none;
        }

        .chat-input-container.active {
            display: block;
        }

        .chat-input-form {
            display: flex;
            gap: 0.75rem;
        }

        .chat-input {
            flex: 1;
            padding: 0.875rem 1.125rem;
            border: 2px solid #e0e0e0;
            border-radius: 24px;
            font-size: 0.9375rem;
            font-family: 'Inter', sans-serif;
            resize: none;
            max-height: 100px;
            transition: all 0.3s;
        }

        .chat-input:focus {
            outline: none;
            border-color: #047857;
        }

        .send-button {
            width: 48px;
            height: 48px;
            background: #047857;
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            flex-shrink: 0;
        }

        .send-button:hover {
            background: #064e3b;
            transform: scale(1.05);
        }

        .send-button:disabled {
            background: #d1d5db;
            cursor: not-allowed;
            transform: none;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #9ca3af;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        @media (min-width: 768px) {
            .chat-container {
                max-width: 600px;
                margin: 2rem auto;
                border-radius: 16px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
                height: calc(100vh - 4rem);
            }

            .chat-header {
                border-radius: 16px 16px 0 0;
            }
        }

        /* Mobile: Not full screen */
        @media (max-width: 767px) {
            body {
                background: white;
            }

            .chat-container {
                height: auto;
                min-height: 100vh;
                max-height: none;
            }

            .chat-messages {
                max-height: calc(100vh - 250px);
                min-height: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <!-- Header -->
        <div class="chat-header">
            <button class="back-button" onclick="window.location.href='{{ route('home') }}'">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="chat-header-info">
                <div class="chat-header-title">Chat dengan Admin</div>
                <div class="chat-header-status">
                    <i class="fas fa-circle" style="font-size: 0.5rem;"></i> Online
                </div>
            </div>
        </div>

        <!-- Welcome Screen -->
        <div class="welcome-screen" id="welcomeScreen">
            <div class="welcome-icon">
                <i class="fas fa-comments"></i>
            </div>
            <h2 class="welcome-title">Halo!</h2>
            <p class="welcome-subtitle">
                Masukkan nama Anda untuk memulai chat dengan admin kami
            </p>
            <div class="name-input-group">
                <input 
                    type="text" 
                    id="guestName" 
                    class="name-input" 
                    placeholder="Nama Anda" 
                    maxlength="50"
                    required
                >
                <button class="start-chat-button" onclick="startChat()">
                    Mulai Chat
                </button>
            </div>
        </div>

        <!-- Chat Messages -->
        <div class="chat-messages" id="chatMessages">
            <div class="empty-state">
                <i class="fas fa-comments"></i>
                <p>Mulai percakapan dengan admin</p>
            </div>
        </div>

        <!-- Chat Input -->
        <div class="chat-input-container" id="chatInputContainer">
            <form class="chat-input-form" onsubmit="sendMessage(event)">
                <textarea 
                    id="messageInput" 
                    class="chat-input" 
                    placeholder="Ketik pesan..."
                    rows="1"
                    maxlength="1000"
                ></textarea>
                <button type="submit" class="send-button" id="sendButton">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        let conversationId = null;
        let guestName = null;
        let pollingInterval = null;

        // Auto-resize textarea
        document.getElementById('messageInput')?.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 100) + 'px';
        });

        // Start chat
        async function startChat() {
            const nameInput = document.getElementById('guestName');
            const name = nameInput.value.trim();

            if (!name) {
                alert('Silakan masukkan nama Anda');
                return;
            }

            try {
                const response = await fetch('{{ route('guest-chat.initiate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ guest_name: name })
                });

                const data = await response.json();

                if (data.success) {
                    conversationId = data.conversation_id;
                    guestName = data.guest_name;

                    // Hide welcome, show chat
                    document.getElementById('welcomeScreen').style.display = 'none';
                    document.getElementById('chatMessages').classList.add('active');
                    document.getElementById('chatInputContainer').classList.add('active');

                    // Start polling for new messages
                    loadMessages();
                    startPolling();
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memulai chat. Silakan coba lagi.');
            }
        }

        // Load messages
        async function loadMessages() {
            try {
                const response = await fetch('{{ route('guest-chat.conversation') }}');
                const data = await response.json();

                const messagesContainer = document.getElementById('chatMessages');
                messagesContainer.innerHTML = '';

                if (data.messages.length === 0) {
                    messagesContainer.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-comments"></i>
                            <p>Mulai percakapan dengan admin</p>
                        </div>
                    `;
                } else {
                    data.messages.forEach(msg => {
                        appendMessage(msg);
                    });
                    scrollToBottom();
                }
            } catch (error) {
                console.error('Error loading messages:', error);
            }
        }

        // Send message
        async function sendMessage(event) {
            event.preventDefault();

            const input = document.getElementById('messageInput');
            const message = input.value.trim();

            if (!message) return;

            const sendButton = document.getElementById('sendButton');
            sendButton.disabled = true;

            try {
                const response = await fetch('{{ route('guest-chat.send') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ message })
                });

                const data = await response.json();

                if (data.success) {
                    input.value = '';
                    input.style.height = 'auto';
                    
                    // Append all messages (user + bot reply if any)
                    data.messages.forEach(msg => {
                        appendMessage(msg);
                    });
                    
                    scrollToBottom();
                } else {
                    // Show error from server
                    alert(data.error || data.message || 'Gagal mengirim pesan');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal mengirim pesan. Error: ' + error.message);
            } finally {
                sendButton.disabled = false;
                input.focus();
            }
        }

        // Append message to chat
        function appendMessage(msg) {
            const messagesContainer = document.getElementById('chatMessages');
            const emptyState = messagesContainer.querySelector('.empty-state');
            if (emptyState) emptyState.remove();

            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${msg.sender_type}`;
            
            let icon = 'user';
            if (msg.sender_type === 'admin') icon = 'user-shield';
            if (msg.sender_type === 'bot') icon = 'robot';
            
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fas fa-${icon}"></i>
                </div>
                <div class="message-content">
                    <div class="message-bubble">${escapeHtml(msg.message).replace(/\n/g, '<br>')}</div>
                    <div class="message-time">${msg.created_at}</div>
                </div>
            `;
            messagesContainer.appendChild(messageDiv);
        }

        // Scroll to bottom
        function scrollToBottom() {
            const messagesContainer = document.getElementById('chatMessages');
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Start polling for new messages
        function startPolling() {
            pollingInterval = setInterval(loadMessages, 3000); // Poll every 3 seconds
        }

        // Stop polling when leaving page
        window.addEventListener('beforeunload', () => {
            if (pollingInterval) {
                clearInterval(pollingInterval);
            }
        });

        // Enter to send (Shift+Enter for new line)
        document.getElementById('messageInput')?.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage(e);
            }
        });
    </script>
</body>
</html>
