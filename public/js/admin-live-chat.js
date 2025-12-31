/**
 * Admin Live Chat - JavaScript
 * Features: Load conversations, view detail, send reply, auto-refresh
 */

class AdminLiveChat {
    constructor() {
        this.currentConversationId = null;
        this.conversations = [];
        this.refreshInterval = null;
        this.init();
    }

    init() {
        this.loadConversations();
        this.attachEventListeners();
        this.startAutoRefresh();
    }

    attachEventListeners() {
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.filterConversations(e.target.dataset.status);
            });
        });

        const form = document.getElementById('chat-reply-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.sendReply();
            });
        }
    }

    async loadConversations() {
        try {
            const response = await fetch('/admin/live-chat/conversations', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });
            const data = await response.json();
            if (data.success) {
                this.conversations = data.conversations;
                this.renderConversations();
                this.updateCounts();
            }
        } catch (error) {
            console.error('Error loading conversations:', error);
        }
    }

    renderConversations(filter = 'all') {
        const container = document.getElementById('conversations-list');
        let filtered = this.conversations;
        if (filter !== 'all') {
            filtered = this.conversations.filter(c => c.status === filter);
        }
        if (filtered.length === 0) {
            container.innerHTML = `<div class="conversations-empty"><i class="fa-solid fa-inbox"></i><p>Tidak ada percakapan</p></div>`;
            return;
        }
        container.innerHTML = filtered.map(conv => `
            <div class="conversation-item ${conv.id === this.currentConversationId ? 'active' : ''}" data-id="${conv.id}" onclick="adminLiveChat.selectConversation(${conv.id})">
                <div class="conversation-avatar"><i class="fa-solid fa-user"></i></div>
                <div class="conversation-info">
                    <div class="conversation-name">${conv.user.name}</div>
                    <div class="conversation-message">${conv.last_message ? conv.last_message.message : 'No messages'}</div>
                </div>
                <div class="conversation-meta">
                    <span class="badge badge-${this.getStatusBadgeClass(conv.status)}">${this.getStatusLabel(conv.status)}</span>
                    <span class="conversation-time">${conv.last_message_at || ''}</span>
                </div>
            </div>
        `).join('');
    }

    async selectConversation(id) {
        this.currentConversationId = id;
        const hiddenInput = document.getElementById('current-conversation-id');
        if (hiddenInput) hiddenInput.value = id;

        document.querySelectorAll('.conversation-item').forEach(item => item.classList.remove('active'));
        const activeItem = document.querySelector(`[data-id="${id}"]`);
        if (activeItem) activeItem.classList.add('active');

        await this.loadConversationDetail(id);

        const chatEmpty = document.getElementById('chat-empty');
        const chatDetail = document.getElementById('chat-detail');
        if (chatEmpty) chatEmpty.style.display = 'none';
        if (chatDetail) {
            chatDetail.style.display = 'flex';
            chatDetail.style.flexDirection = 'column';
        }
    }

    async loadConversationDetail(id) {
        try {
            const response = await fetch(`/admin/live-chat/conversations/${id}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });
            const data = await response.json();
            if (data.success) {
                this.renderConversationDetail(data.conversation, data.messages);
            }
        } catch (error) {
            console.error('Error loading conversation detail:', error);
        }
    }

    renderConversationDetail(conversation, messages) {
        const userName = document.getElementById('chat-user-name');
        const userEmail = document.getElementById('chat-user-email');
        const status = document.getElementById('chat-status');

        if (userName) userName.textContent = conversation.user.name;
        if (userEmail) userEmail.textContent = conversation.user.email;
        if (status) {
            status.textContent = this.getStatusLabel(conversation.status);
            status.className = `badge badge-${this.getStatusBadgeClass(conversation.status)}`;
        }

        const container = document.getElementById('chat-messages');
        if (container) {
            container.innerHTML = messages.map(msg => this.createMessageHTML(msg)).join('');
            container.scrollTop = container.scrollHeight;
        }
    }

    createMessageHTML(message) {
        const isAdmin = message.sender_type === 'admin';
        const isBot = message.sender_type === 'bot';
        let avatarHTML = '';
        let senderClass = 'user';

        if (isAdmin) {
            senderClass = 'admin';
            // Use admin photo if available
            if (message.sender_photo) {
                avatarHTML = `<img src="${message.sender_photo}" alt="${message.sender_name}" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">`;
            } else {
                avatarHTML = '<i class="fa-solid fa-user-shield"></i>';
            }
        } else if (isBot) {
            senderClass = 'bot';
            avatarHTML = '<i class="fa-solid fa-robot"></i>';
        } else {
            senderClass = 'user';
            avatarHTML = '<i class="fa-solid fa-user"></i>';
        }

        return `
            <div class="chat-message ${senderClass}">
                <div class="message-avatar">${avatarHTML}</div>
                <div class="message-content">
                    <div class="message-sender">${message.sender_name}</div>
                    <div class="message-bubble">${this.formatMessage(message.message)}</div>
                    <div class="message-time">${message.created_at}</div>
                </div>
            </div>
        `;
    }

    async sendReply() {
        const input = document.getElementById('chat-reply-input');
        const message = input ? input.value.trim() : '';
        const conversationId = this.currentConversationId;

        console.log('Sending reply:', { message, conversationId });

        if (!message || !conversationId) {
            console.error('Missing message or conversation ID');
            alert('Silakan ketik pesan terlebih dahulu');
            return;
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!csrfToken) {
                console.error('CSRF token not found');
                alert('CSRF token tidak ditemukan. Refresh halaman.');
                return;
            }

            console.log('Sending to:', `/admin/live-chat/conversations/${conversationId}/send`);

            const response = await fetch(`/admin/live-chat/conversations/${conversationId}/send`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message })
            });

            console.log('Response status:', response.status);

            if (!response.ok) {
                const errorText = await response.text();
                console.error('Server error:', errorText);
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            console.log('Response data:', data);

            if (data.success) {
                if (input) input.value = '';
                const container = document.getElementById('chat-messages');
                if (container) {
                    container.insertAdjacentHTML('beforeend', this.createMessageHTML(data.message));
                    container.scrollTop = container.scrollHeight;
                }
                this.loadConversations();
            } else {
                alert('Gagal mengirim pesan: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error sending reply:', error);
            alert('Gagal mengirim pesan: ' + error.message);
        }
    }

    filterConversations(status) {
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');
        this.renderConversations(status);
    }

    updateCounts() {
        const all = this.conversations.length;
        const waiting = this.conversations.filter(c => c.status === 'waiting_admin').length;
        const countAll = document.getElementById('count-all');
        const countWaiting = document.getElementById('count-waiting');
        if (countAll) countAll.textContent = all;
        if (countWaiting) countWaiting.textContent = waiting;
    }

    formatMessage(text) {
        return text.replace(/\n/g, '<br>');
    }

    getStatusLabel(status) {
        const labels = {
            'open': 'Terbuka',
            'waiting_admin': 'Menunggu',
            'handled_admin': 'Ditangani',
            'closed': 'Ditutup'
        };
        return labels[status] || status;
    }

    getStatusBadgeClass(status) {
        const classes = {
            'open': 'primary',
            'waiting_admin': 'warning',
            'handled_admin': 'success',
            'closed': 'secondary'
        };
        return classes[status] || 'secondary';
    }

    startAutoRefresh() {
        this.refreshInterval = setInterval(() => {
            this.loadConversations();
            if (this.currentConversationId) {
                this.loadConversationDetail(this.currentConversationId);
            }
        }, 10000);
    }

    stopAutoRefresh() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }
    }
}

let adminLiveChat;
document.addEventListener('DOMContentLoaded', () => {
    adminLiveChat = new AdminLiveChat();
});
