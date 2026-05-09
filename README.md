# 🏥 MedChat AI - ผู้ช่วยแพทย์อัจฉริยะ

<p align="center">
  <strong>Medical AI Chatbot</strong> — ระบบแชทบอททางการแพทย์ที่ทำงานเหมือนหมอจริง<br>
  วินิจฉัยโรคเบื้องต้น • แนะนำอาหาร • คำนวณ BMI • ปฐมพยาบาล
</p>

---

## ✨ Features

| Feature | Description |
|---------|------------|
| 🩺 **วินิจฉัยโรคเบื้องต้น** | ซักประวัติอาการเหมือนหมอจริง แล้ววิเคราะห์โรคที่เป็นไปได้ |
| 🥗 **แนะนำอาหาร** | แนะนำอาหารที่เหมาะสมตามโรคประจำตัวและสุขภาพ |
| 📊 **คำนวณ BMI/BMR** | คำนวณดัชนีมวลกายพร้อมวิเคราะห์ความเสี่ยงและแนะนำ |
| 💊 **ข้อมูลยาและโรค** | ให้ข้อมูลยาสามัญ, อาการ, สาเหตุ, การป้องกัน |
| 🚨 **เบอร์ฉุกเฉิน** | แสดงเบอร์โทรฉุกเฉินของไทย (1669, 1323, ฯลฯ) |
| 💬 **Chat History** | บันทึกประวัติการสนทนาใน localStorage |

## 🛠 Tech Stack

- **Frontend:** HTML5, CSS3 (Dark Theme, Glassmorphism), Vanilla JavaScript
- **Backend:** PHP (cURL)
- **AI Model:** GPT-4o-mini via OpenAI-compatible API
- **Design:** Responsive, Mobile-first, Modern UI/UX

## 📸 Screenshots

> เปิดเว็บแล้วจะเห็น UI สวยๆ แบบ ChatGPT-style ในธีมสีเขียวเข้ม

## 🚀 Getting Started

### Prerequisites
- PHP 7.4+ with cURL extension
- API Key from [KNPLabs](https://api.knplabai.com) or any OpenAI-compatible provider

### Installation

```bash
# 1. Clone repository
git clone https://github.com/YOUR_USERNAME/medchat-ai.git
cd medchat-ai

# 2. Copy config file and add your API key
cp config.example.php config.php
# Edit config.php and replace YOUR_API_KEY_HERE with your actual API key

# 3. Start PHP development server
php -S localhost:8888

# 4. Open browser
# http://localhost:8888
```

## 📁 Project Structure

```
medchat-ai/
├── index.php              # Main page (UI)
├── config.php             # Configuration (API key, system prompt)
├── config.example.php     # Config template for new setup
├── api/
│   ├── chat.php           # Chat API endpoint (OpenAI-compatible)
│   └── bmi.php            # BMI/BMR calculator API
├── css/
│   └── style.css          # Dark theme styling
├── js/
│   └── app.js             # Frontend application logic
├── .gitignore
└── README.md
```

## 🔧 Configuration

Edit `config.php` to customize:

| Config | Description |
|--------|------------|
| `API_KEY` | Your API key |
| `API_ENDPOINT` | OpenAI-compatible endpoint URL |
| `API_MODEL` | Model name (e.g., `gpt-4o-mini`) |
| `MEDICAL_SYSTEM_PROMPT` | AI behavior & personality prompt |

## 🤝 Contributing

Pull requests are welcome! For major changes, please open an issue first.

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

<p align="center">
  Made with ❤️ for better healthcare accessibility
</p>
