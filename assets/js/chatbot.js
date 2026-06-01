/**
 * Chatbot JavaScript - Kemilau Pesawaran
 */
const ChatBot = {
    isOpen: false,
    isTyping: false,
    baseUrl: document.querySelector('meta[name="base-url"]')?.content || window.location.origin + '/ProjectPesawaran',
    logoUrl: '',

    init() {
        this.fab = document.getElementById('chatbotFab');
        this.window = document.getElementById('chatbotWindow');
        this.messages = document.getElementById('chatbotMessages');
        this.input = document.getElementById('chatbotInput');
        this.sendBtn = document.getElementById('chatbotSend');
        this.closeBtn = document.getElementById('chatbotClose');
        this.resetBtn = document.getElementById('chatbotReset');
        this.logoUrl = this.baseUrl + '/assets/img/logo-kemilau.png';

        if (!this.fab) return;

        this.fab.addEventListener('click', () => this.toggle());
        this.closeBtn.addEventListener('click', () => this.close());
        this.resetBtn.addEventListener('click', () => this.reset());
        this.sendBtn.addEventListener('click', () => this.send());
        this.input.addEventListener('keypress', (e) => { if (e.key === 'Enter') this.send(); });

        // Show greeting on first open
        this.hasGreeted = false;
    },

    toggle() {
        this.isOpen ? this.close() : this.open();
    },

    open() {
        this.isOpen = true;
        this.window.classList.add('open');
        this.fab.classList.add('hidden');
        this.input.focus();
        if (!this.hasGreeted) {
            this.showGreeting();
            this.hasGreeted = true;
        }
    },

    close() {
        this.isOpen = false;
        this.window.classList.remove('open');
        this.fab.classList.remove('hidden');
    },

    reset() {
        this.messages.innerHTML = '';
        this.hasGreeted = false;
        this.showGreeting();
        this.hasGreeted = true;
    },

    showGreeting() {
        const greetings = [
            "Halo! 👋 Selamat datang di Kemilau Pesawaran.\nMau cari wisata apa hari ini?",
        ];
        const suggestions = ['🏖️ Pantai murah', '💧 Air terjun', '🤿 Snorkeling', '📸 Spot foto', '🌿 Wisata alam', '🍽️ Kuliner'];
        this.addBotMessage(greetings[0], suggestions);
    },

    async send() {
        const message = this.input.value.trim();
        if (!message || this.isTyping) return;

        this.addUserMessage(message);
        this.input.value = '';
        this.showTyping();

        try {
            const resp = await fetch(this.baseUrl + '/api/chatbot.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message })
            });
            const data = await resp.json();
            this.hideTyping();

            if (data.status === 'success' && data.response) {
                this.renderResponse(data.response);
            } else {
                this.addBotMessage('Maaf, terjadi kesalahan. Coba lagi ya! 🙏');
            }
        } catch (err) {
            this.hideTyping();
            this.addBotMessage('Maaf, tidak dapat terhubung ke server. 😔');
        }
    },

    sendQuickReply(text) {
        this.input.value = text.replace(/^[^\w\s]*\s*/, ''); // Remove leading emoji
        this.send();
    },

    renderResponse(response) {
        const { type, text, destinations, suggestions } = response;

        if (type === 'destination_detail' && response.destination) {
            this.addBotMessage(text, suggestions || []);
            return;
        }

        if (destinations && destinations.length > 0) {
            this.addBotMessage(text || '');
            destinations.forEach(dest => this.addDestinationCard(dest));
            if (suggestions && suggestions.length > 0) {
                this.addSuggestions(suggestions);
            }
        } else {
            this.addBotMessage(text || 'Tidak ada hasil.', suggestions || []);
        }
    },

    getBotAvatarHtml() {
        return `<div class="avatar"><img src="${this.logoUrl}" alt="Bot"></div>`;
    },

    addUserMessage(text) {
        const div = document.createElement('div');
        div.className = 'chat-msg user';
        div.innerHTML = `<div class="avatar">👤</div><div class="chat-bubble">${this.escapeHtml(text)}</div>`;
        this.messages.appendChild(div);
        this.scrollToBottom();
    },

    addBotMessage(text, suggestions = []) {
        const div = document.createElement('div');
        div.className = 'chat-msg bot';
        let html = `${this.getBotAvatarHtml()}<div class="chat-bubble">${this.formatText(text)}`;
        if (suggestions.length > 0) {
            html += `<div class="chat-suggestions">${suggestions.map(s => 
                `<span class="chat-suggestion" onclick="ChatBot.sendQuickReply('${s.replace(/'/g, "\\'")}')">${s}</span>`
            ).join('')}</div>`;
        }
        html += `</div>`;
        div.innerHTML = html;
        this.messages.appendChild(div);
        this.scrollToBottom();
    },

    addDestinationCard(dest) {
        const div = document.createElement('div');
        div.className = 'chat-msg bot';
        div.innerHTML = `
            ${this.getBotAvatarHtml()}
            <div class="chat-bubble" style="padding:8px;">
                <a href="${this.baseUrl}/detail.php?slug=${dest.slug}" class="chat-dest-card" style="text-decoration:none;display:block;">
                    <div class="dest-name">${dest.icon || '📍'} ${this.escapeHtml(dest.nama)}</div>
                    <div class="dest-meta">
                        <span class="price">💰 ${dest.harga_formatted}</span>
                        <span class="rating">⭐ ${dest.rating}</span>
                        <span>📍 ${this.escapeHtml(dest.kecamatan)}</span>
                    </div>
                </a>
            </div>`;
        this.messages.appendChild(div);
        this.scrollToBottom();
    },

    addSuggestions(suggestions) {
        const div = document.createElement('div');
        div.className = 'chat-msg bot';
        div.innerHTML = `<div class="avatar" style="visibility:hidden"><img src="${this.logoUrl}" alt=""></div>
            <div class="chat-suggestions">${suggestions.map(s => 
                `<span class="chat-suggestion" onclick="ChatBot.sendQuickReply('${s.replace(/'/g, "\\'")}')">${s}</span>`
            ).join('')}</div>`;
        this.messages.appendChild(div);
        this.scrollToBottom();
    },

    showTyping() {
        this.isTyping = true;
        const div = document.createElement('div');
        div.className = 'chat-msg bot';
        div.id = 'typingIndicator';
        div.innerHTML = `${this.getBotAvatarHtml()}<div class="chat-bubble"><div class="typing-indicator"><span></span><span></span><span></span></div></div>`;
        this.messages.appendChild(div);
        this.scrollToBottom();
    },

    hideTyping() {
        this.isTyping = false;
        const typing = document.getElementById('typingIndicator');
        if (typing) typing.remove();
    },

    formatText(text) {
        return this.escapeHtml(text)
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
    },

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },

    scrollToBottom() {
        setTimeout(() => { this.messages.scrollTop = this.messages.scrollHeight; }, 50);
    }
};

document.addEventListener('DOMContentLoaded', () => ChatBot.init());
