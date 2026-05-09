// ==========================================
// MedChat AI - Frontend Application
// ==========================================

const App = (() => {
    // State
    let conversations = {};
    let currentConvId = null;
    let isGenerating = false;
    let abortController = null;

    // DOM Elements
    const $ = (s) => document.querySelector(s);
    const sidebar = $('#sidebar');
    const menuToggle = $('#menuToggle');
    const sidebarCloseBtn = $('#sidebarCloseBtn');
    const newChatBtn = $('#newChatBtn');
    const chatHistoryList = $('#chatHistoryList');
    const welcomeScreen = $('#welcomeScreen');
    const messagesArea = $('#messagesArea');
    const chatContainer = $('#chatContainer');
    const messageInput = $('#messageInput');
    const sendBtn = $('#sendBtn');
    const charCount = $('#charCount');
    const clearChatBtn = $('#clearChatBtn');
    const bmiToolBtn = $('#bmiToolBtn');
    const bmiModal = $('#bmiModal');
    const bmiModalClose = $('#bmiModalClose');
    const bmiForm = $('#bmiForm');
    const bmiResult = $('#bmiResult');
    const emergencyBtn = $('#emergencyBtn');
    const emergencyModal = $('#emergencyModal');
    const emergencyModalClose = $('#emergencyModalClose');

    // Initialize
    function init() {
        loadConversations();
        bindEvents();
        renderChatHistory();

        if (currentConvId && conversations[currentConvId]) {
            loadConversation(currentConvId);
        }

        // Configure marked
        if (typeof marked !== 'undefined') {
            marked.setOptions({
                highlight: (code, lang) => {
                    if (typeof hljs !== 'undefined' && lang && hljs.getLanguage(lang)) {
                        return hljs.highlight(code, { language: lang }).value;
                    }
                    return code;
                },
                breaks: true,
                gfm: true
            });
        }
    }

    // Event Bindings
    function bindEvents() {
        // Sidebar
        menuToggle.addEventListener('click', () => sidebar.classList.add('show'));
        sidebarCloseBtn.addEventListener('click', () => sidebar.classList.remove('show'));
        newChatBtn.addEventListener('click', startNewChat);
        clearChatBtn.addEventListener('click', clearCurrentChat);

        // Input
        messageInput.addEventListener('input', handleInputChange);
        messageInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        sendBtn.addEventListener('click', () => {
            if (isGenerating) stopGeneration();
            else sendMessage();
        });

        // Feature cards & quick prompts
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('click', () => {
                const prompt = card.dataset.prompt;
                if (prompt) { messageInput.value = prompt; sendMessage(); }
            });
        });
        document.querySelectorAll('.quick-prompt').forEach(btn => {
            btn.addEventListener('click', () => {
                const prompt = btn.dataset.prompt;
                if (prompt) { messageInput.value = prompt; sendMessage(); }
            });
        });

        // BMI Modal
        bmiToolBtn.addEventListener('click', () => openModal(bmiModal));
        bmiModalClose.addEventListener('click', () => closeModal(bmiModal));
        bmiForm.addEventListener('submit', handleBmiSubmit);
        $('#bmiChatBtn').addEventListener('click', sendBmiToChat);

        // Emergency Modal
        emergencyBtn.addEventListener('click', () => openModal(emergencyModal));
        emergencyModalClose.addEventListener('click', () => closeModal(emergencyModal));

        // Close modals on overlay click
        [bmiModal, emergencyModal].forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal(modal);
            });
        });

        // Close sidebar on outside click (mobile)
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && sidebar.classList.contains('show') &&
                !sidebar.contains(e.target) && e.target !== menuToggle) {
                sidebar.classList.remove('show');
            }
        });
    }

    // Input handling
    function handleInputChange() {
        const len = messageInput.value.length;
        charCount.textContent = `${len}/4000`;
        sendBtn.disabled = len === 0 && !isGenerating;

        // Auto-resize
        messageInput.style.height = 'auto';
        messageInput.style.height = Math.min(messageInput.scrollHeight, 150) + 'px';
    }

    // Conversations
    function loadConversations() {
        try {
            const data = localStorage.getItem('medchat_conversations');
            if (data) conversations = JSON.parse(data);
            currentConvId = localStorage.getItem('medchat_currentConv');
        } catch { conversations = {}; }
    }

    function saveConversations() {
        localStorage.setItem('medchat_conversations', JSON.stringify(conversations));
        localStorage.setItem('medchat_currentConv', currentConvId || '');
    }

    function generateId() {
        return 'conv_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);
    }

    function startNewChat() {
        currentConvId = null;
        welcomeScreen.style.display = '';
        messagesArea.innerHTML = '';
        messagesArea.classList.add('hidden');
        messageInput.value = '';
        handleInputChange();
        renderChatHistory();
        sidebar.classList.remove('show');
        saveConversations();
    }

    function clearCurrentChat() {
        if (!currentConvId) return;
        if (confirm('ต้องการล้างแชทนี้หรือไม่?')) {
            delete conversations[currentConvId];
            saveConversations();
            startNewChat();
        }
    }

    function loadConversation(convId) {
        currentConvId = convId;
        const conv = conversations[convId];
        if (!conv) return;

        welcomeScreen.style.display = 'none';
        messagesArea.classList.remove('hidden');
        messagesArea.innerHTML = '';

        conv.messages.forEach(msg => {
            appendMessage(msg.role, msg.content, false);
        });

        renderChatHistory();
        saveConversations();
        scrollToBottom();
    }

    function deleteConversation(convId, e) {
        e.stopPropagation();
        delete conversations[convId];
        if (currentConvId === convId) startNewChat();
        else renderChatHistory();
        saveConversations();
    }

    function renderChatHistory() {
        chatHistoryList.innerHTML = '';
        const sorted = Object.entries(conversations)
            .sort((a, b) => b[1].updatedAt - a[1].updatedAt);

        if (sorted.length === 0) {
            chatHistoryList.innerHTML = '<div style="padding:16px;text-align:center;color:var(--text-muted);font-size:12px;">ยังไม่มีประวัติแชท</div>';
            return;
        }

        sorted.forEach(([id, conv]) => {
            const item = document.createElement('div');
            item.className = 'chat-history-item' + (id === currentConvId ? ' active' : '');
            item.innerHTML = `
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <span class="item-text">${escapeHtml(conv.title)}</span>
                <button class="delete-btn" title="ลบ">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>`;
            item.addEventListener('click', () => loadConversation(id));
            item.querySelector('.delete-btn').addEventListener('click', (e) => deleteConversation(id, e));
            chatHistoryList.appendChild(item);
        });
    }

    // Messages
    function appendMessage(role, content, animate = true) {
        const div = document.createElement('div');
        div.className = `message ${role}`;
        if (!animate) div.style.animation = 'none';

        const avatarContent = role === 'user' ? 'คุณ' :
            `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>`;
        const senderName = role === 'user' ? 'คุณ' : 'MedChat AI';

        let renderedContent = content;
        if (role === 'assistant' && typeof marked !== 'undefined') {
            try { renderedContent = marked.parse(content); } catch { renderedContent = content; }
        } else {
            renderedContent = escapeHtml(content).replace(/\n/g, '<br>');
        }

        div.innerHTML = `
            <div class="message-avatar">${avatarContent}</div>
            <div class="message-content">
                <div class="sender-name">${senderName}</div>
                <div class="message-text">${renderedContent}</div>
                <div class="message-actions">
                    <button class="msg-action-btn copy-btn" title="คัดลอก">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                        </svg>
                        คัดลอก
                    </button>
                </div>
            </div>`;

        div.querySelector('.copy-btn').addEventListener('click', () => {
            navigator.clipboard.writeText(content).then(() => showToast('คัดลอกข้อความแล้ว'));
        });

        messagesArea.appendChild(div);
        return div;
    }

    function appendTypingIndicator() {
        const div = document.createElement('div');
        div.className = 'message assistant';
        div.id = 'typingMsg';
        div.innerHTML = `
            <div class="message-avatar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            </div>
            <div class="message-content">
                <div class="sender-name">MedChat AI</div>
                <div class="typing-indicator"><span></span><span></span><span></span></div>
            </div>`;
        messagesArea.appendChild(div);
        scrollToBottom();
        return div;
    }

    function removeTypingIndicator() {
        const el = document.getElementById('typingMsg');
        if (el) el.remove();
    }

    // Send Message
    async function sendMessage() {
        const text = messageInput.value.trim();
        if (!text || isGenerating) return;

        // Create conversation if new
        if (!currentConvId) {
            currentConvId = generateId();
            conversations[currentConvId] = {
                title: text.substring(0, 50),
                messages: [],
                createdAt: Date.now(),
                updatedAt: Date.now()
            };
            welcomeScreen.style.display = 'none';
            messagesArea.classList.remove('hidden');
        }

        // Add user message
        conversations[currentConvId].messages.push({ role: 'user', content: text });
        conversations[currentConvId].updatedAt = Date.now();
        appendMessage('user', text);
        saveConversations();
        renderChatHistory();

        // Clear input
        messageInput.value = '';
        handleInputChange();
        scrollToBottom();

        // Start generation
        isGenerating = true;
        sendBtn.disabled = false;
        sendBtn.classList.add('stop-btn-style');
        sendBtn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="6" width="12" height="12" rx="2"/></svg>`;

        appendTypingIndicator();

        try {
            const apiMessages = conversations[currentConvId].messages.map(m => ({
                role: m.role,
                content: m.content
            }));

            const response = await fetch('api/chat.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ messages: apiMessages })
            });

            const data = await response.json();
            removeTypingIndicator();

            if (data.success) {
                conversations[currentConvId].messages.push({ role: 'assistant', content: data.message });
                const msgEl = appendMessage('assistant', data.message);
                // Typing effect for text reveal
                animateMessageReveal(msgEl);
            } else {
                const errorMsg = '❌ เกิดข้อผิดพลาด: ' + (data.error || 'ไม่สามารถเชื่อมต่อได้');
                conversations[currentConvId].messages.push({ role: 'assistant', content: errorMsg });
                appendMessage('assistant', errorMsg);
            }
        } catch (err) {
            removeTypingIndicator();
            const errorMsg = '❌ ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้ กรุณาตรวจสอบการเชื่อมต่อ';
            conversations[currentConvId].messages.push({ role: 'assistant', content: errorMsg });
            appendMessage('assistant', errorMsg);
        }

        isGenerating = false;
        sendBtn.classList.remove('stop-btn-style');
        sendBtn.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>`;
        sendBtn.disabled = messageInput.value.trim().length === 0;
        saveConversations();
        scrollToBottom();
    }

    function animateMessageReveal(msgEl) {
        const textEl = msgEl.querySelector('.message-text');
        if (!textEl) return;
        textEl.style.opacity = '0';
        textEl.style.transform = 'translateY(8px)';
        requestAnimationFrame(() => {
            textEl.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            textEl.style.opacity = '1';
            textEl.style.transform = 'translateY(0)';
        });
        scrollToBottom();
    }

    function stopGeneration() {
        if (abortController) abortController.abort();
        isGenerating = false;
    }

    // BMI
    async function handleBmiSubmit(e) {
        e.preventDefault();
        const weight = parseFloat($('#bmiWeight').value);
        const height = parseFloat($('#bmiHeight').value);
        const age = $('#bmiAge').value ? parseInt($('#bmiAge').value) : null;
        const gender = $('#bmiGender').value || null;

        try {
            const res = await fetch('api/bmi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ weight, height, age, gender })
            });
            const data = await res.json();

            if (data.success) {
                displayBmiResult(data);
                // Store for chat
                bmiResult.dataset.bmiData = JSON.stringify({ weight, height, age, gender, ...data });
            } else {
                showToast('❌ ' + data.error);
            }
        } catch {
            showToast('❌ ไม่สามารถคำนวณได้');
        }
    }

    function displayBmiResult(data) {
        bmiResult.classList.remove('hidden');

        // Animate BMI value
        const bmiValueEl = $('#bmiValue');
        animateNumber(bmiValueEl, 0, data.bmi, 800);
        bmiValueEl.style.color = data.color;

        $('#bmiCategory').textContent = data.category;
        $('#bmiCategory').style.color = data.color;

        $('#bmiRisk').textContent = data.riskLevel;
        $('#bmiRisk').style.color = data.color;

        $('#bmiIdealWeight').textContent = `${data.idealWeight.min} - ${data.idealWeight.max} กก.`;

        if (data.bmr) {
            $('#bmrCard').style.display = '';
            $('#bmiBmr').textContent = data.bmr.toLocaleString();
        }

        $('#bmiAdvice').textContent = data.advice;

        // Animate needle
        const needle = document.getElementById('bmiNeedle');
        // BMI range: 15-40, angle range: -90 to 90
        const bmiClamped = Math.max(15, Math.min(40, data.bmi));
        const angle = -90 + ((bmiClamped - 15) / 25) * 180;
        needle.style.transition = 'transform 1s ease';
        needle.setAttribute('transform', `rotate(${angle}, 100, 100)`);
    }

    function animateNumber(el, start, end, duration) {
        const startTime = performance.now();
        const animate = (now) => {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = (start + (end - start) * eased).toFixed(1);
            if (progress < 1) requestAnimationFrame(animate);
        };
        requestAnimationFrame(animate);
    }

    function sendBmiToChat() {
        const raw = bmiResult.dataset.bmiData;
        if (!raw) return;
        const data = JSON.parse(raw);

        let msg = `ผลการคำนวณ BMI ของฉัน:\n`;
        msg += `- น้ำหนัก: ${data.weight} กก.\n`;
        msg += `- ส่วนสูง: ${data.height} ซม.\n`;
        if (data.age) msg += `- อายุ: ${data.age} ปี\n`;
        if (data.gender) msg += `- เพศ: ${data.gender === 'male' ? 'ชาย' : 'หญิง'}\n`;
        msg += `- BMI: ${data.bmi}\n`;
        msg += `- ระดับ: ${data.category}\n\n`;
        msg += `ช่วยวิเคราะห์ผล BMI ของฉันอย่างละเอียด พร้อมแนะนำอาหารและการออกกำลังกายที่เหมาะสมให้หน่อย`;

        closeModal(bmiModal);
        messageInput.value = msg;
        sendMessage();
    }

    // Modals
    function openModal(modal) { modal.classList.add('active'); }
    function closeModal(modal) { modal.classList.remove('active'); }

    // Utilities
    function scrollToBottom() {
        requestAnimationFrame(() => {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        });
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function showToast(message) {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.textContent = message;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    // Boot
    document.addEventListener('DOMContentLoaded', init);
})();
