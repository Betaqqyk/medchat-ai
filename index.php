<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="description" content="MedChat AI - ผู้ช่วยแพทย์อัจฉริยะ วินิจฉัยโรคเบื้องต้น แนะนำอาหาร คำนวณ BMI">
    <title>MedChat AI - ผู้ช่วยแพทย์อัจฉริยะ</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Markdown Parser -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    
    <!-- Highlight.js for code blocks -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                    </svg>
                </div>
                <span class="logo-text">MedChat AI</span>
            </div>
            <button class="sidebar-close-btn" id="sidebarCloseBtn" title="ปิดเมนู">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>
        </div>

        <button class="new-chat-btn" id="newChatBtn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>แชทใหม่</span>
        </button>

        <div class="sidebar-section">
            <div class="sidebar-section-title">ประวัติการแชท</div>
            <div class="chat-history-list" id="chatHistoryList">
                <!-- Dynamically populated -->
            </div>
        </div>

        <div class="sidebar-tools">
            <div class="sidebar-section-title">เครื่องมือ</div>
            <button class="tool-btn" id="bmiToolBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="3" width="20" height="18" rx="2"/><path d="M12 8v8"/><path d="M8 12h8"/>
                </svg>
                <span>คำนวณ BMI</span>
            </button>
            <button class="tool-btn" id="emergencyBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
                <span>เบอร์ฉุกเฉิน</span>
            </button>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-footer-info">
                <span class="powered-by">Powered by Gemini AI</span>
                <span class="version">v1.0</span>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Header -->
        <header class="chat-header" id="chatHeader">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle" title="เปิดเมนู">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div class="header-model-info">
                    <span class="model-name">MedChat AI</span>
                    <span class="model-badge">Medical Expert</span>
                </div>
            </div>
            <div class="header-right">
                <button class="header-btn" id="clearChatBtn" title="ล้างแชท">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                </button>
            </div>
        </header>

        <!-- Chat Messages -->
        <div class="chat-container" id="chatContainer">
            <!-- Welcome Screen -->
            <div class="welcome-screen" id="welcomeScreen">
                <div class="welcome-glow"></div>
                <div class="welcome-icon">
                    <div class="welcome-icon-pulse"></div>
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                    </svg>
                </div>
                <h1 class="welcome-title">สวัสดีครับ! ผม <span class="gradient-text">MedChat AI</span></h1>
                <p class="welcome-subtitle">ผู้ช่วยแพทย์อัจฉริยะ พร้อมดูแลสุขภาพคุณ</p>
                
                <div class="feature-cards">
                    <div class="feature-card" data-prompt="ฉันไม่สบาย อยากให้ช่วยวินิจฉัยอาการให้หน่อยครับ">
                        <div class="feature-card-icon">🩺</div>
                        <div class="feature-card-content">
                            <div class="feature-card-title">วินิจฉัยโรค</div>
                            <div class="feature-card-desc">บอกอาการ แล้วผมจะช่วยวินิจฉัยเบื้องต้น</div>
                        </div>
                    </div>
                    <div class="feature-card" data-prompt="อยากได้คำแนะนำเรื่องอาหารที่เหมาะกับสุขภาพของฉันครับ">
                        <div class="feature-card-icon">🥗</div>
                        <div class="feature-card-content">
                            <div class="feature-card-title">แนะนำอาหาร</div>
                            <div class="feature-card-desc">อาหารที่เหมาะสมกับสุขภาพของคุณ</div>
                        </div>
                    </div>
                    <div class="feature-card" data-prompt="อยากคำนวณ BMI และวิเคราะห์สุขภาพร่างกายครับ">
                        <div class="feature-card-icon">📊</div>
                        <div class="feature-card-content">
                            <div class="feature-card-title">คำนวณ BMI</div>
                            <div class="feature-card-desc">วิเคราะห์ดัชนีมวลกายพร้อมคำแนะนำ</div>
                        </div>
                    </div>
                    <div class="feature-card" data-prompt="อยากสอบถามข้อมูลเกี่ยวกับโรคและการดูแลสุขภาพครับ">
                        <div class="feature-card-icon">💊</div>
                        <div class="feature-card-content">
                            <div class="feature-card-title">ข้อมูลโรค</div>
                            <div class="feature-card-desc">อาการ สาเหตุ และวิธีรักษาของโรคต่างๆ</div>
                        </div>
                    </div>
                </div>

                <div class="quick-prompts">
                    <button class="quick-prompt" data-prompt="ฉันมีอาการปวดท้อง อยากปรึกษาหมอครับ">ปรึกษาอาการปวดท้อง 🤔</button>
                    <button class="quick-prompt" data-prompt="อยากปรึกษาเรื่องความดันโลหิตครับ">ปรึกษาเรื่องความดัน 💪</button>
                    <button class="quick-prompt" data-prompt="อยากปรึกษาเรื่องการดูแลสุขภาพทั่วไปครับ">ดูแลสุขภาพทั่วไป 🍊</button>
                    <button class="quick-prompt" data-prompt="มีปัญหาเรื่องการนอนหลับ อยากปรึกษาครับ">ปัญหาการนอนหลับ 😴</button>
                </div>
            </div>

            <!-- Messages Area -->
            <div class="messages-area" id="messagesArea">
                <!-- Messages will be inserted here -->
            </div>
        </div>

        <!-- Input Area -->
        <div class="input-area" id="inputArea">
            <div class="input-container">
                <div class="input-wrapper">
                    <textarea 
                        id="messageInput" 
                        class="message-input" 
                        placeholder="พิมพ์อาการหรือคำถามทางการแพทย์..." 
                        rows="1"
                        maxlength="4000"
                    ></textarea>
                    <div class="input-actions">
                        <span class="char-count" id="charCount">0/4000</span>
                        <button class="send-btn" id="sendBtn" disabled title="ส่งข้อความ">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="input-disclaimer">
                    ⚕️ MedChat AI เป็นเครื่องมือช่วยเหลือเบื้องต้น ไม่ใช่การวินิจฉัยจากแพทย์จริง กรุณาปรึกษาแพทย์สำหรับปัญหาสุขภาพที่รุนแรง
                </div>
            </div>
        </div>
    </main>

    <!-- BMI Modal -->
    <div class="modal-overlay" id="bmiModal">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="3" width="20" height="18" rx="2"/><path d="M12 8v8"/><path d="M8 12h8"/>
                    </svg>
                    คำนวณ BMI
                </h2>
                <button class="modal-close" id="bmiModalClose">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <form id="bmiForm" class="bmi-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="bmiWeight">น้ำหนัก (กก.)</label>
                            <input type="number" id="bmiWeight" placeholder="เช่น 65" step="0.1" min="20" max="300" required>
                        </div>
                        <div class="form-group">
                            <label for="bmiHeight">ส่วนสูง (ซม.)</label>
                            <input type="number" id="bmiHeight" placeholder="เช่น 170" step="0.1" min="100" max="250" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="bmiAge">อายุ (ปี)</label>
                            <input type="number" id="bmiAge" placeholder="เช่น 30" min="1" max="150">
                        </div>
                        <div class="form-group">
                            <label for="bmiGender">เพศ</label>
                            <select id="bmiGender">
                                <option value="">-- เลือก --</option>
                                <option value="male">ชาย</option>
                                <option value="female">หญิง</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="bmi-submit-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                        </svg>
                        คำนวณ BMI
                    </button>
                </form>

                <div class="bmi-result hidden" id="bmiResult">
                    <div class="bmi-gauge-container">
                        <div class="bmi-gauge">
                            <svg viewBox="0 0 200 120" class="bmi-gauge-svg">
                                <defs>
                                    <linearGradient id="gaugeGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" style="stop-color:#3b82f6"/>
                                        <stop offset="30%" style="stop-color:#10b981"/>
                                        <stop offset="55%" style="stop-color:#f59e0b"/>
                                        <stop offset="75%" style="stop-color:#f97316"/>
                                        <stop offset="100%" style="stop-color:#ef4444"/>
                                    </linearGradient>
                                </defs>
                                <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="12" stroke-linecap="round"/>
                                <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="url(#gaugeGradient)" stroke-width="12" stroke-linecap="round"/>
                                <line id="bmiNeedle" x1="100" y1="100" x2="100" y2="30" stroke="white" stroke-width="2.5" stroke-linecap="round" transform="rotate(-90, 100, 100)"/>
                                <circle cx="100" cy="100" r="5" fill="white"/>
                            </svg>
                        </div>
                        <div class="bmi-value" id="bmiValue">0.0</div>
                        <div class="bmi-category" id="bmiCategory">-</div>
                    </div>
                    <div class="bmi-details">
                        <div class="bmi-detail-card">
                            <div class="bmi-detail-label">ระดับความเสี่ยง</div>
                            <div class="bmi-detail-value" id="bmiRisk">-</div>
                        </div>
                        <div class="bmi-detail-card">
                            <div class="bmi-detail-label">น้ำหนักที่เหมาะสม</div>
                            <div class="bmi-detail-value" id="bmiIdealWeight">-</div>
                        </div>
                        <div class="bmi-detail-card" id="bmrCard" style="display:none">
                            <div class="bmi-detail-label">BMR (แคลอรี/วัน)</div>
                            <div class="bmi-detail-value" id="bmiBmr">-</div>
                        </div>
                    </div>
                    <div class="bmi-advice" id="bmiAdvice"></div>
                    <button class="bmi-chat-btn" id="bmiChatBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                        ส่งผล BMI ไปวิเคราะห์ในแชท
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Emergency Modal -->
    <div class="modal-overlay" id="emergencyModal">
        <div class="modal modal-emergency">
            <div class="modal-header">
                <h2 class="modal-title emergency-title">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    เบอร์โทรฉุกเฉิน
                </h2>
                <button class="modal-close" id="emergencyModalClose">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="emergency-list">
                    <a href="tel:1669" class="emergency-item emergency-primary">
                        <div class="emergency-icon">🚑</div>
                        <div class="emergency-info">
                            <div class="emergency-name">สายด่วนฉุกเฉินการแพทย์</div>
                            <div class="emergency-number">1669</div>
                        </div>
                    </a>
                    <a href="tel:1323" class="emergency-item">
                        <div class="emergency-icon">🏥</div>
                        <div class="emergency-info">
                            <div class="emergency-name">กรมสุขภาพจิต</div>
                            <div class="emergency-number">1323</div>
                        </div>
                    </a>
                    <a href="tel:1422" class="emergency-item">
                        <div class="emergency-icon">🩺</div>
                        <div class="emergency-info">
                            <div class="emergency-name">กรมควบคุมโรค</div>
                            <div class="emergency-number">1422</div>
                        </div>
                    </a>
                    <a href="tel:1646" class="emergency-item">
                        <div class="emergency-icon">☠️</div>
                        <div class="emergency-info">
                            <div class="emergency-name">ศูนย์พิษวิทยา (รามาธิบดี)</div>
                            <div class="emergency-number">1646</div>
                        </div>
                    </a>
                    <a href="tel:191" class="emergency-item">
                        <div class="emergency-icon">🚔</div>
                        <div class="emergency-info">
                            <div class="emergency-name">แจ้งเหตุฉุกเฉินตำรวจ</div>
                            <div class="emergency-number">191</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div class="toast-container" id="toastContainer"></div>

    <script src="js/app.js"></script>
</body>
</html>
