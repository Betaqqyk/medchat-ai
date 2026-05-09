// ==========================================
// หมอเมย์ AI - Frontend Application
// ==========================================

const App = (() => {
    // State
    let conversations = {};
    let currentConvId = null;
    let isGenerating = false;
    let abortController = null;
    let currentModel = 'mo-may-1';
    let currentUser = null;

    // DOM Elements
    const $ = (s) => document.querySelector(s);
    const $$ = (s) => document.querySelectorAll(s);

    // ===== INIT =====
    function init() {
        // Check login state
        const savedUser = localStorage.getItem('momay_user');
        if (savedUser) {
            try {
                currentUser = JSON.parse(savedUser);
                showApp();
            } catch { showLogin(); }
        } else {
            showLogin();
        }

        // Load saved model
        const savedModel = localStorage.getItem('momay_model');
        if (savedModel) currentModel = savedModel;

        loadConversations();
        bindEvents();
        renderChatHistory();
        updateModelUI();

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

    // ===== AUTH =====
    function showLogin() {
        $('#loginScreen').style.display = '';
        $('#loginScreen').classList.remove('hidden');
        const appWrapper = $('#appWrapper');
        if (appWrapper) appWrapper.style.display = 'none';
    }

    function showApp() {
        $('#loginScreen').classList.add('hidden');
        const appWrapper = $('#appWrapper');
        if (appWrapper) appWrapper.style.display = '';
        updateUserProfile();
    }

    function handleGoogleLogin() {
        // Try Google Identity Services
        if (typeof google !== 'undefined' && google.accounts) {
            google.accounts.id.initialize({
                client_id: 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com',
                callback: handleGoogleCredential,
            });
            google.accounts.id.prompt();
        } else {
            // Fallback: simulate Google login for demo
            const demoUser = {
                name: 'Demo User',
                email: 'demo@gmail.com',
                picture: 'https://ui-avatars.com/api/?name=Demo+User&background=10b981&color=fff&size=64',
                provider: 'demo'
            };
            loginWithUser(demoUser);
        }
    }

    function handleGoogleCredential(response) {
        // Decode JWT token from Google
        try {
            const payload = JSON.parse(atob(response.credential.split('.')[1]));
            const user = {
                name: payload.name,
                email: payload.email,
                picture: payload.picture,
                provider: 'google'
            };
            loginWithUser(user);
        } catch (e) {
            showToast('❌ เข้าสู่ระบบไม่สำเร็จ');
        }
    }

    function handleGuestLogin() {
        const guestUser = {
            name: 'Guest',
            email: 'guest',
            picture: 'https://ui-avatars.com/api/?name=G&background=64748b&color=fff&size=64',
            provider: 'guest'
        };
        loginWithUser(guestUser);
    }

    function loginWithUser(user) {
        currentUser = user;
        localStorage.setItem('momay_user', JSON.stringify(user));
        showApp();
        showToast('🎉 ยินดีต้อนรับค่ะ ' + user.name);
    }

    function logout() {
        currentUser = null;
        localStorage.removeItem('momay_user');
        showLogin();
    }

    function updateUserProfile() {
        const profileEl = $('#userProfile');
        if (!currentUser || currentUser.provider === 'guest') {
            profileEl.style.display = 'none';
            return;
        }
        profileEl.style.display = '';
        $('#userAvatar').src = currentUser.picture || '';
        $('#userName').textContent = currentUser.name;
    }

    // ===== EVENT BINDINGS =====
    function bindEvents() {
        // Login
        $('#googleLoginBtn').addEventListener('click', handleGoogleLogin);
        $('#guestLoginBtn').addEventListener('click', handleGuestLogin);
        $('#logoutBtn')?.addEventListener('click', logout);

        // Sidebar
        $('#menuToggle').addEventListener('click', () => $('#sidebar').classList.add('show'));
        $('#sidebarCloseBtn').addEventListener('click', () => $('#sidebar').classList.remove('show'));
        $('#newChatBtn').addEventListener('click', startNewChat);
        $('#clearChatBtn').addEventListener('click', clearCurrentChat);

        // Model selector
        $$('.model-option').forEach(btn => {
            btn.addEventListener('click', () => {
                const model = btn.dataset.model;
                if (model) selectModel(model);
            });
        });

        // Input
        $('#messageInput').addEventListener('input', handleInputChange);
        $('#messageInput').addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        $('#sendBtn').addEventListener('click', () => {
            if (isGenerating) stopGeneration();
            else sendMessage();
        });

        // Feature cards & quick prompts
        $$('.feature-card').forEach(card => {
            card.addEventListener('click', () => {
                const prompt = card.dataset.prompt;
                if (prompt) { $('#messageInput').value = prompt; sendMessage(); }
            });
        });
        $$('.quick-prompt').forEach(btn => {
            btn.addEventListener('click', () => {
                const prompt = btn.dataset.prompt;
                if (prompt) { $('#messageInput').value = prompt; sendMessage(); }
            });
        });

        // BMI Modal
        $('#bmiToolBtn').addEventListener('click', () => openModal($('#bmiModal')));
        $('#bmiModalClose').addEventListener('click', () => closeModal($('#bmiModal')));
        $('#bmiForm').addEventListener('submit', handleBmiSubmit);
        $('#bmiChatBtn').addEventListener('click', sendBmiToChat);

        // Emergency Modal
        $('#emergencyBtn').addEventListener('click', () => openModal($('#emergencyModal')));
        $('#emergencyModalClose').addEventListener('click', () => closeModal($('#emergencyModal')));

        // Close modals on overlay click
        [$('#bmiModal'), $('#emergencyModal')].forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal(modal);
            });
        });

        // Close sidebar on outside click (mobile)
        document.addEventListener('click', (e) => {
            const sidebar = $('#sidebar');
            if (window.innerWidth <= 768 && sidebar.classList.contains('show') &&
                !sidebar.contains(e.target) && e.target !== $('#menuToggle')) {
                sidebar.classList.remove('show');
            }
        });
    }

    // ===== MODEL SELECTION =====
    function selectModel(modelKey) {
        currentModel = modelKey;
        localStorage.setItem('momay_model', modelKey);
        updateModelUI();
        showToast('🤖 เปลี่ยนเป็น ' + getModelName(modelKey));
    }

    function updateModelUI() {
        // Sidebar buttons
        $$('.model-option').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.model === currentModel);
        });

        // Header
        const names = { 'mo-may-1': 'หมอเมย์ 1.0', 'mo-may-plus': 'หมอเมย์ Plus' };
        const badges = { 'mo-may-1': 'Standard', 'mo-may-plus': 'Plus' };
        
        $('#headerModelName').textContent = names[currentModel] || 'หมอเมย์ 1.0';
        const badgeEl = $('#headerModelBadge');
        badgeEl.textContent = badges[currentModel] || 'Standard';
        badgeEl.className = 'model-badge' + (currentModel === 'mo-may-plus' ? ' badge-plus' : '');
    }

    function getModelName(key) {
        const names = { 'mo-may-1': 'หมอเมย์ 1.0', 'mo-may-plus': 'หมอเมย์ Plus' };
        return names[key] || 'หมอเมย์ 1.0';
    }

    // ===== INPUT HANDLING =====
    function handleInputChange() {
        const input = $('#messageInput');
        const len = input.value.length;
        $('#charCount').textContent = `${len}/4000`;
        $('#sendBtn').disabled = len === 0 && !isGenerating;

        // Auto-resize
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 150) + 'px';
    }

    // ===== CONVERSATIONS =====
    function loadConversations() {
        try {
            const data = localStorage.getItem('momay_conversations');
            if (data) conversations = JSON.parse(data);
            currentConvId = localStorage.getItem('momay_currentConv');
        } catch { conversations = {}; }
    }

    function saveConversations() {
        localStorage.setItem('momay_conversations', JSON.stringify(conversations));
        localStorage.setItem('momay_currentConv', currentConvId || '');
    }

    function generateId() {
        return 'conv_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);
    }

    function startNewChat() {
        currentConvId = null;
        $('#welcomeScreen').style.display = '';
        $('#messagesArea').innerHTML = '';
        $('#messagesArea').classList.add('hidden');
        $('#messageInput').value = '';
        handleInputChange();
        renderChatHistory();
        $('#sidebar').classList.remove('show');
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

        $('#welcomeScreen').style.display = 'none';
        $('#messagesArea').classList.remove('hidden');
        $('#messagesArea').innerHTML = '';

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
        const list = $('#chatHistoryList');
        list.innerHTML = '';
        const sorted = Object.entries(conversations)
            .sort((a, b) => b[1].updatedAt - a[1].updatedAt);

        if (sorted.length === 0) {
            list.innerHTML = '<div style="padding:16px;text-align:center;color:var(--text-muted);font-size:12px;">ยังไม่มีประวัติแชท</div>';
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
            list.appendChild(item);
        });
    }

    // ===== MESSAGES =====
    function appendMessage(role, content, animate = true) {
        const div = document.createElement('div');
        div.className = `message ${role}`;
        if (!animate) div.style.animation = 'none';

        const avatarContent = role === 'user' ? 'คุณ' :
            `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>`;
        const senderName = role === 'user' ? 'คุณ' : 'หมอเมย์ AI';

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

        $('#messagesArea').appendChild(div);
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
                <div class="sender-name">หมอเมย์ AI</div>
                <div class="typing-indicator"><span></span><span></span><span></span></div>
            </div>`;
        $('#messagesArea').appendChild(div);
        scrollToBottom();
        return div;
    }

    function removeTypingIndicator() {
        const el = document.getElementById('typingMsg');
        if (el) el.remove();
    }

    // ===== SEND MESSAGE =====
    async function sendMessage() {
        const input = $('#messageInput');
        const text = input.value.trim();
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
            $('#welcomeScreen').style.display = 'none';
            $('#messagesArea').classList.remove('hidden');
        }

        // Add user message
        conversations[currentConvId].messages.push({ role: 'user', content: text });
        conversations[currentConvId].updatedAt = Date.now();
        appendMessage('user', text);
        saveConversations();
        renderChatHistory();

        // Clear input
        input.value = '';
        handleInputChange();
        scrollToBottom();

        // Start generation
        isGenerating = true;
        const sendBtn = $('#sendBtn');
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
                body: JSON.stringify({ messages: apiMessages, model: currentModel })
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
        sendBtn.disabled = input.value.trim().length === 0;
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

    // ===== BMI =====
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
                $('#bmiResult').dataset.bmiData = JSON.stringify({ weight, height, age, gender, ...data });
            } else {
                showToast('❌ ' + data.error);
            }
        } catch {
            showToast('❌ ไม่สามารถคำนวณได้');
        }
    }

    function displayBmiResult(data) {
        const result = $('#bmiResult');
        result.classList.remove('hidden');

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
        const raw = $('#bmiResult').dataset.bmiData;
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

        closeModal($('#bmiModal'));
        $('#messageInput').value = msg;
        sendMessage();
    }

    // ===== MODALS =====
    function openModal(modal) { modal.classList.add('active'); }
    function closeModal(modal) { modal.classList.remove('active'); }

    // ===== UTILITIES =====
    function scrollToBottom() {
        const container = $('#chatContainer');
        requestAnimationFrame(() => {
            container.scrollTop = container.scrollHeight;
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
