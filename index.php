<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="description" content="หมอเมย์ AI - ผู้ช่วยแพทย์อัจฉริยะ วินิจฉัยโรคเบื้องต้น แนะนำอาหาร คำนวณ BMI">
    <title>หมอเมย์ AI - ผู้ช่วยแพทย์อัจฉริยะ</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Markdown Parser -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    
    <!-- Google Identity Services -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    
    <!-- Styles -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ===== LOGIN SCREEN ===== -->
    <div class="login-screen" id="loginScreen">
        <div class="login-glow"></div>
        <div class="login-container">
            <div class="login-logo">
                <div class="login-logo-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                    </svg>
                </div>
                <h1 class="login-title">หมอเมย์ <span class="gradient-text">AI</span></h1>
                <p class="login-subtitle">ผู้ช่วยแพทย์อัจฉริยะ พร้อมดูแลสุขภาพคุณ</p>
            </div>
            
            <div class="login-features">
                <div class="login-feature"><span>🩺</span> วินิจฉัยโรคเบื้องต้น</div>
                <div class="login-feature"><span>🥗</span> แนะนำอาหารเพื่อสุขภาพ</div>
                <div class="login-feature"><span>📊</span> คำนวณ BMI / BMR</div>
                <div class="login-feature"><span>💊</span> ข้อมูลยาและการรักษา</div>
            </div>

            <div class="login-actions">
                <button class="google-login-btn" id="googleLoginBtn">
                    <svg width="20" height="20" viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    เข้าสู่ระบบด้วย Google
                </button>
                <button class="guest-login-btn" id="guestLoginBtn">
                    ใช้งานแบบ Guest
                </button>
            </div>
            
            <p class="login-disclaimer">ข้อมูลทางการแพทย์เป็นการวินิจฉัยเบื้องต้นเท่านั้น ควรพบแพทย์จริงเพื่อการรักษาที่ถูกต้อง</p>
        </div>
    </div>

    <!-- ===== MAIN APP ===== -->
    <div class="app-wrapper" id="appWrapper" style="display:none;">
        
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                        </svg>
                    </div>
                    <span class="logo-text">หมอเมย์ AI</span>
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

            <!-- Model Selector -->
            <div class="model-selector-section">
                <div class="sidebar-section-title">เลือกโมเดล</div>
                <div class="model-options" id="modelOptions">
                    <button class="model-option active" data-model="mo-may-1">
                        <span class="model-option-icon">💚</span>
                        <div class="model-option-info">
                            <span class="model-option-name">หมอเมย์ 1.0</span>
                            <span class="model-option-desc">ตอบไว กระชับ</span>
                        </div>
                        <span class="model-option-badge">Standard</span>
                    </button>
                    <button class="model-option" data-model="mo-may-plus">
                        <span class="model-option-icon">⭐</span>
                        <div class="model-option-info">
                            <span class="model-option-name">หมอเมย์ Plus</span>
                            <span class="model-option-desc">ตอบละเอียดกว่า</span>
                        </div>
                        <span class="model-option-badge badge-plus">Plus</span>
                    </button>
                </div>
            </div>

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
                <div class="user-profile" id="userProfile" style="display:none;">
                    <img class="user-avatar" id="userAvatar" src="" alt="avatar">
                    <div class="user-info">
                        <span class="user-name" id="userName"></span>
                        <button class="logout-btn" id="logoutBtn">ออกจากระบบ</button>
                    </div>
                </div>
                <div class="sidebar-footer-info">
                    <span class="powered-by">Powered by AI</span>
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
                        <span class="model-name" id="headerModelName">หมอเมย์ 1.0</span>
                        <span class="model-badge" id="headerModelBadge">Standard</span>
                    </div>
                </div>
                <button class="header-btn" id="clearChatBtn" title="ล้างแชท">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                </button>
            </header>

            <!-- Chat Container -->
            <div class="chat-container" id="chatContainer">
                <!-- Welcome Screen -->
                <div class="welcome-screen" id="welcomeScreen">
                    <div class="welcome-glow"></div>
                    <div class="welcome-icon">
                        <div class="welcome-icon-pulse"></div>
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:relative;z-index:1;">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                        </svg>
                    </div>
                    <h1 class="welcome-title">สวัสดีค่ะ! ฉันคือ <span class="gradient-text">หมอเมย์ AI</span></h1>
                    <p class="welcome-subtitle">ผู้ช่วยแพทย์อัจฉริยะ พร้อมดูแลสุขภาพคุณ</p>
                    
                    <div class="feature-cards">
                        <div class="feature-card" data-prompt="ฉันไม่สบาย อยากให้ช่วยวินิจฉัยอาการให้หน่อย">
                            <div class="feature-card-icon">🩺</div>
                            <div class="feature-card-content">
                                <div class="feature-card-title">วินิจฉัยโรค</div>
                                <div class="feature-card-desc">บอกอาการ แล้วหมอเมย์จะช่วยวินิจฉัยเบื้องต้นค่ะ</div>
                            </div>
                        </div>
                        <div class="feature-card" data-prompt="อยากได้คำแนะนำเรื่องอาหารที่เหมาะกับสุขภาพของฉัน">
                            <div class="feature-card-icon">🥗</div>
                            <div class="feature-card-content">
                                <div class="feature-card-title">แนะนำอาหาร</div>
                                <div class="feature-card-desc">แนะนำอาหารที่ดีตามโรคประจำตัวค่ะ</div>
                            </div>
                        </div>
                        <div class="feature-card" data-prompt="อยากคำนวณ BMI และวิเคราะห์สุขภาพร่างกาย">
                            <div class="feature-card-icon">📊</div>
                            <div class="feature-card-content">
                                <div class="feature-card-title">คำนวณ BMI</div>
                                <div class="feature-card-desc">วิเคราะห์ดัชนีมวลกายพร้อมคำแนะนำค่ะ</div>
                            </div>
                        </div>
                        <div class="feature-card" data-prompt="อยากสอบถามข้อมูลเกี่ยวกับโรคและการดูแลสุขภาพ">
                            <div class="feature-card-icon">💊</div>
                            <div class="feature-card-content">
                                <div class="feature-card-title">ข้อมูลโรค</div>
                                <div class="feature-card-desc">ข้อมูลโรค อาการ สาเหตุ วิธีรักษาค่ะ</div>
                            </div>
                        </div>
                    </div>

                    <div class="quick-prompts">
                        <button class="quick-prompt" data-prompt="ฉันมีอาการปวดท้อง อยากปรึกษาหมอ">ปรึกษาอาการปวดท้อง 🤔</button>
                        <button class="quick-prompt" data-prompt="อยากปรึกษาเรื่องความดันโลหิต">ปรึกษาเรื่องความดัน 💪</button>
                        <button class="quick-prompt" data-prompt="อยากปรึกษาเรื่องการดูแลสุขภาพทั่วไป">ดูแลสุขภาพทั่วไป 🍊</button>
                        <button class="quick-prompt" data-prompt="มีปัญหาเรื่องการนอนหลับ อยากปรึกษา">ปัญหาการนอนหลับ 😴</button>
                    </div>
                </div>

                <!-- Messages Area -->
                <div class="messages-area hidden" id="messagesArea"></div>
            </div>

            <!-- Input Area -->
            <div class="input-area" id="inputArea">
                <div class="input-container">
                    <div class="input-wrapper">
                        <textarea class="message-input" id="messageInput" 
                            placeholder="พิมพ์อาการหรือคำถามสุขภาพ..." 
                            rows="1" maxlength="4000"></textarea>
                        <div class="input-actions">
                            <span class="char-count" id="charCount">0/4000</span>
                            <button class="send-btn" id="sendBtn" disabled title="ส่ง">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="input-disclaimer">หมอเมย์ AI เป็นการวินิจฉัยเบื้องต้นเท่านั้น ควรปรึกษาแพทย์จริงเพื่อการรักษาที่ถูกต้อง</div>
                </div>
            </div>
        </main>
    </div>

    <!-- BMI Modal -->
    <div class="modal-overlay" id="bmiModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">📊 คำนวณ BMI</div>
                <button class="modal-close" id="bmiModalClose">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <form class="bmi-form" id="bmiForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label>น้ำหนัก (กก.)</label>
                            <input type="number" id="bmiWeight" step="0.1" min="20" max="300" required placeholder="เช่น 65">
                        </div>
                        <div class="form-group">
                            <label>ส่วนสูง (ซม.)</label>
                            <input type="number" id="bmiHeight" step="0.1" min="100" max="250" required placeholder="เช่น 170">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>อายุ (ปี)</label>
                            <input type="number" id="bmiAge" min="1" max="150" placeholder="ไม่บังคับ">
                        </div>
                        <div class="form-group">
                            <label>เพศ</label>
                            <select id="bmiGender">
                                <option value="">ไม่ระบุ</option>
                                <option value="male">ชาย</option>
                                <option value="female">หญิง</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="bmi-submit-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="18" rx="2"/>
                        </svg>
                        คำนวณ BMI
                    </button>
                </form>

                <div class="bmi-result hidden" id="bmiResult">
                    <div class="bmi-gauge-container">
                        <div class="bmi-gauge">
                            <svg class="bmi-gauge-svg" viewBox="0 0 200 120">
                                <path d="M20,100 A80,80 0 0,1 180,100" fill="none" stroke="#ef4444" stroke-width="12" stroke-linecap="round" opacity="0.3"/>
                                <path d="M20,100 A80,80 0 0,1 60,32" fill="none" stroke="#3b82f6" stroke-width="12" stroke-linecap="round"/>
                                <path d="M60,32 A80,80 0 0,1 100,20" fill="none" stroke="#10b981" stroke-width="12" stroke-linecap="round"/>
                                <path d="M100,20 A80,80 0 0,1 140,32" fill="none" stroke="#f59e0b" stroke-width="12" stroke-linecap="round"/>
                                <path d="M140,32 A80,80 0 0,1 180,100" fill="none" stroke="#ef4444" stroke-width="12" stroke-linecap="round"/>
                                <line id="bmiNeedle" x1="100" y1="100" x2="100" y2="30" stroke="white" stroke-width="3" stroke-linecap="round" transform="rotate(0, 100, 100)"/>
                                <circle cx="100" cy="100" r="6" fill="white"/>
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
                        <div class="bmi-detail-card" id="bmrCard" style="display:none;">
                            <div class="bmi-detail-label">BMR (แคล/วัน)</div>
                            <div class="bmi-detail-value" id="bmiBmr">-</div>
                        </div>
                    </div>

                    <div class="bmi-advice" id="bmiAdvice"></div>

                    <button class="bmi-chat-btn" id="bmiChatBtn">
                        💬 ส่งผลให้หมอเมย์วิเคราะห์เพิ่มเติม
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Emergency Modal -->
    <div class="modal-overlay" id="emergencyModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title emergency-title">🚨 เบอร์โทรฉุกเฉิน</div>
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
                        <div><div class="emergency-name">สถาบันการแพทย์ฉุกเฉิน</div><div class="emergency-number">1669</div></div>
                    </a>
                    <a href="tel:1323" class="emergency-item">
                        <div class="emergency-icon">🏥</div>
                        <div><div class="emergency-name">สายด่วนสุขภาพจิต</div><div class="emergency-number">1323</div></div>
                    </a>
                    <a href="tel:1422" class="emergency-item">
                        <div class="emergency-icon">💊</div>
                        <div><div class="emergency-name">สายด่วนกรมควบคุมโรค</div><div class="emergency-number">1422</div></div>
                    </a>
                    <a href="tel:1554" class="emergency-item">
                        <div class="emergency-icon">📞</div>
                        <div><div class="emergency-name">สายด่วน อย.</div><div class="emergency-number">1554</div></div>
                    </a>
                    <a href="tel:191" class="emergency-item">
                        <div class="emergency-icon">🚔</div>
                        <div><div class="emergency-name">ตำรวจ/เหตุฉุกเฉิน</div><div class="emergency-number">191</div></div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script src="js/app.js"></script>
</body>
</html>
