<!-- Chatbot FAB -->
<button class="chatbot-fab" id="chatbotFab" aria-label="Buka chatbot">
    <img src="<?= BASE_URL ?>/assets/img/logo-kemilau.png" alt="Chat">
</button>

<!-- Chatbot Window -->
<div class="chatbot-window" id="chatbotWindow">
    <div class="chatbot-header">
        <div class="chatbot-header-info">
            <div class="chatbot-avatar">
                <img src="<?= BASE_URL ?>/assets/img/logo-kemilau.png" alt="Kemilau Pesawaran">
            </div>
            <div class="chatbot-header-text">
                <h4>Kemilau Pesawaran</h4>
                <span>Online</span>
            </div>
        </div>
        <div class="chatbot-actions">
            <button id="chatbotReset" title="Reset chat"><i class="fas fa-redo-alt"></i></button>
            <button id="chatbotClose" title="Tutup"><i class="fas fa-times"></i></button>
        </div>
    </div>
    <div class="chatbot-messages" id="chatbotMessages"></div>
    <div class="chatbot-input-area">
        <input type="text" id="chatbotInput" placeholder="Ketik pertanyaan Anda..." autocomplete="off">
        <button class="chatbot-send" id="chatbotSend" aria-label="Kirim"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>
