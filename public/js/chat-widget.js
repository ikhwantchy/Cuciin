/**
 * Chat Widget - Floating chat button & popup for customer
 * Features: Floating button, chat popup, send message, auto-scroll, typing indicator, auto-refresh with message ID comparison
 */

class ChatWidget {
    constructor() {
        this.isOpen = false;
        this.conversationId = null;
        this.messages = [];
        this.isLoading = false;
        this.adminInfo = null; // Store admin info
        this.init();
    }

    init() {
        this.createWidget();
        this.attachEventListeners();

        // Auto-refresh messages every 2 seconds to receive admin replies
        setInterval(() => {
            if (this.isOpen && this.conversationId) {
                this.loadConversation();
            }
        }, 2000);
    }

    createWidget() {
        const widgetHTML = `
            <div id="chat-button" class="chat-button">
                <i class="fa-solid fa-comments"></i>
                <span class="chat-badge" id="chat-badge" style="display: none;">0</span>
            </div>

            <div id="chat-popup" class="chat-popup" style="display: none;">
                <div class="chat-header">
                    <div class="chat-header-info">
                        <i class="fa-solid fa-robot"></i>
                        <div>
                            <h4>Min-Ci</h4>
                            <span class="chat-status">Online</span>
                        </div>
                    </div>
                    <button id="chat-close" class="chat-close-btn">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>

                <div class="chat-body" id="chat-body">
                    <div class="chat-welcome">
                        <i class="fa-solid fa-comments" style="font-size: 3rem; color: #667eea; margin-bottom: 1rem;"></i>
                        <h3>Halo! 👋</h3>
                        <p>Ada yang bisa kami bantu?</p>
                    </div>
                </div>

                <div class="chat-footer">
                    <div class="chat-typing" id="chat-typing" style="display: none;">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <form id="chat-form" class="chat-input-form">
                        <input 
                            type="text" 
                            id="chat-input" 
                            class="chat-input" 
                            placeholder="Ketik pesan..."
                            autocomplete="off"
                        >
                        <button type="submit" class="chat-send-btn">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', widgetHTML);
    }

    attachEventListeners() {
        document.getElementById('chat-button').addEventListener('click', () => {
            this.toggleChat();
        });
        document.getElementById('chat-close').addEventListener('click', () => {
            this.closeChat();
        });
        document.getElementById('chat-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.sendMessage();
        });
    }

    async toggleChat() {
        if (this.isOpen) {
            this.closeChat();
        } else {
            await this.openChat();
        }
    }

    async openChat() {
        this.isOpen = true;
        document.getElementById('chat-popup').style.display = 'flex';
        document.getElementById('chat-button').classList.add('active');
        if (!this.conversationId) {
            await this.loadConversation();
        }
        document.getElementById('chat-input').focus();
    }

    closeChat() {
        this.isOpen = false;
        document.getElementById('chat-popup').style.display = 'none';
        document.getElementById('chat-button').classList.remove('active');
    }

    async loadConversation() {
        try {
            const response = await fetch('/customer/chat/conversation', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });
            const data = await response.json();
            if (data.success) {
                this.conversationId = data.conversation.id;

                // Update admin info in header
                if (data.admin) {
                    this.adminInfo = data.admin; // Store for later use
                    this.updateAdminInfo(data.admin);
                }

                // Get previous state for comparison
                const previousCount = this.messages.length;
                const lastMsgId = this.messages.length > 0 ?
                    this.messages[this.messages.length - 1].id : null;

                // Update messages
                this.messages = data.messages;

                // Get new state
                const newCount = this.messages.length;
                const newLastMsgId = this.messages.length > 0 ?
                    this.messages[this.messages.length - 1].id : null;

                // Render if there are changes (new messages or different count)
                if (previousCount !== newCount || lastMsgId !== newLastMsgId) {
                    this.renderMessages();
                }
            }
        } catch (error) {
            console.error('Error loading conversation:', error);
        }
    }

    updateAdminInfo(admin) {
        const headerInfo = document.querySelector('.chat-header-info');
        if (!headerInfo) return;

        const iconHtml = admin.photo
            ? `<img src="${admin.photo}" alt="Min-Ci" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">`
            : `<i class="fa-solid fa-robot"></i>`;

        headerInfo.innerHTML = `
            ${iconHtml}
            <div>
                <h4>Min-Ci</h4>
                <span class="chat-status">Online</span>
            </div>
        `;
    }

    async sendMessage() {
        const input = document.getElementById('chat-input');
        const message = input.value.trim();
        if (!message || this.isLoading) return;

        input.value = '';
        this.addMessage({
            sender_type: 'user',
            sender_name: 'Anda',
            message: message,
            created_at: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
        });

        this.showTyping();

        try {
            this.isLoading = true;
            const response = await fetch('/customer/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message })
            });

            const data = await response.json();
            if (data.success && data.bot_message) {
                setTimeout(() => {
                    this.hideTyping();
                    this.addMessage(data.bot_message);
                }, 500);
            } else {
                this.hideTyping();
            }
        } catch (error) {
            console.error('Error sending message:', error);
            this.hideTyping();
        } finally {
            this.isLoading = false;
        }
    }

    addMessage(message) {
        this.messages.push(message);
        this.renderMessages();
    }

    renderMessages() {
        const chatBody = document.getElementById('chat-body');
        if (this.messages.length === 0) return;

        chatBody.innerHTML = '';
        this.messages.forEach(msg => {
            const messageEl = this.createMessageElement(msg);
            chatBody.appendChild(messageEl);
        });
        this.scrollToBottom();
    }

    createMessageElement(message) {
        const div = document.createElement('div');
        div.className = `chat-message ${message.sender_type === 'user' ? 'user' : 'bot'}`;
        const isUser = message.sender_type === 'user';

        // Determine avatar HTML
        let avatarHtml;
        if (isUser) {
            avatarHtml = '<i class="fa-solid fa-user"></i>';
        } else {
            // For bot/admin messages, use admin photo if available
            if (this.adminInfo && this.adminInfo.photo) {
                avatarHtml = `<img src="${this.adminInfo.photo}" alt="Min-Ci" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">`;
            } else {
                avatarHtml = '<i class="fa-solid fa-robot"></i>';
            }
        }

        // Determine sender name for display
        let senderName = '';
        if (!isUser && this.adminInfo) {
            senderName = `<div class="message-sender">Min-Ci, Virtual Assistant Cuciin</div>`;
        }

        div.innerHTML = `
            <div class="message-avatar">
                ${avatarHtml}
            </div>
            <div class="message-content">
                ${senderName}
                <div class="message-bubble">
                    ${this.formatMessage(message.message)}
                </div>
                <div class="message-time">${message.created_at}</div>
            </div>
        `;
        return div;
    }

    formatMessage(text) {
        return text.replace(/\n/g, '<br>');
    }

    showTyping() {
        document.getElementById('chat-typing').style.display = 'flex';
        this.scrollToBottom();
    }

    hideTyping() {
        document.getElementById('chat-typing').style.display = 'none';
    }

    scrollToBottom() {
        const chatBody = document.getElementById('chat-body');
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new ChatWidget();
});
