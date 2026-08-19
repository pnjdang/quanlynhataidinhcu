<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bs-primary-custom: #005ea8;
            --bs-secondary-custom: #f47a20;
            --bs-ai-purple: #8b5cf6;
        }

        /* Tiện ích màu sắc tùy chỉnh */
        .text-primary-custom { color: var(--bs-primary-custom) !important; }
        .text-secondary-custom { color: var(--bs-secondary-custom) !important; }
        .text-ai { color: var(--bs-ai-purple) !important; }
        
        .bg-primary-custom { background-color: var(--bs-primary-custom) !important; }
        .bg-secondary-custom { background-color: var(--bs-secondary-custom) !important; }
        .bg-ai-light { background-color: #f3e8ff !important; }
        
        .border-primary-custom { border-color: var(--bs-primary-custom) !important; }
        .border-secondary-custom { border-color: var(--bs-secondary-custom) !important; }
        .border-ai { border-color: #d8b4fe !important; }

        /* Gradients */
        .gradient-bg {
            background: linear-gradient(135deg, #005ea8 0%, #00a4e4 100%);
        }
        .ai-gradient-bg {
            background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%);
        }


        /* Hiệu ứng gõ chữ AI */
        .typing-indicator span {
            display: inline-block;
            width: 6px;
            height: 6px;
            background-color: var(--bs-ai-purple);
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out both;
            margin: 0 2px;
        }
        .typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
        .typing-indicator span:nth-child(2) { animation-delay: -0.16s; }
        @keyframes typing {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }
        
        /* Bubble chat bo góc */
        .bubble-user { border-radius: 1rem; border-top-right-radius: 0; background-color: var(--bs-ai-purple); color: white;}
        .bubble-ai { border-radius: 1rem; border-top-left-radius: 0; background-color: white; border: 1px solid #dee2e6;}

        /* CSS Chế độ Phóng to Chatbot (Height max, width mặc định 25vw, cho phép kéo giãn chiều rộng) */
        #ai-chat-box.chat-expanded {
            min-width: 320px !important;
            max-width: 85vw !important;
            height: calc(100vh - 100px) !important;
            overflow: hidden !important;
        }
        #ai-chat-box.chat-expanded #chat-messages {
            height: 100% !important;
            max-height: none !important;
            flex: 1 1 auto !important;
        }

        /* Cạnh kéo giãn chiều rộng bên trái */
        .chat-resize-handle-left {
            position: absolute;
            top: 0;
            left: -4px;
            width: 8px;
            height: 100%;
            cursor: ew-resize;
            z-index: 1060;
            user-select: none;
            transition: background-color 0.2s;
        }
        .chat-resize-handle-left:hover,
        .chat-resize-handle-left.active {
            background: rgba(139, 92, 246, 0.4);
            border-radius: 4px;
        }
    </style>


<!-- FLOATING AI CHAT WIDGET FOR CITIZENS -->
    <div class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: flex; flex-direction: column; align-items: flex-end;">
        
        <div id="ai-chat-box" class="d-none bg-white rounded-4 shadow-lg border mb-3 d-flex flex-column position-relative" style="width: 400px; max-width: 90vw; transition: width 0.1s ease-out;">
            
            <!-- Thanh kéo giãn độ rộng bên trái -->
            <div id="chat-resize-handle-left" class="chat-resize-handle-left" title="Rê chuột & kéo sang trái/phải để đổi độ rộng"></div>

            <div class="ai-gradient-bg p-3 text-white d-flex justify-content-between align-items-center" style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2);">
                        <i class="fas fa-robot fs-5"></i>
                    </div>
                    <div class="lh-sm">
                        <h6 class="mb-0 fw-bold">Trợ Lý Tái Định Cư AI</h6>
                        <small class="text-white-50" style="font-size: 0.75rem;">Sẵn sàng giải đáp 24/7</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <button onclick="toggleExpandChat()" class="btn btn-sm text-white-50 border-0 shadow-none me-1" title="Phóng to / Thu nhỏ">
                        <i id="chat-expand-icon" class="fas fa-expand-alt text-white fs-6"></i>
                    </button>
                    <button onclick="clearChatHistory()" class="btn btn-sm text-white-50 border-0 shadow-none me-1" title="Làm mới cuộc trò chuyện">
                        <i class="fas fa-rotate-right fs-6 text-white"></i>
                    </button>
                    <button onclick="toggleChat()" class="btn btn-sm text-white border-0 shadow-none" title="Đóng">
                        <i class="fas fa-times fs-5"></i>
                    </button>
                </div>
            </div>
            
            <div id="chat-messages" class="p-3 bg-light overflow-y-auto d-flex flex-column gap-3" style="height: 300px;">
                <div class="d-flex align-items-start">
                    <div class="rounded-circle bg-ai-light text-ai d-flex align-items-center justify-content-center flex-shrink-0 me-2" style="width: 32px; height: 32px;">
                        <i class="fas fa-robot small"></i>
                    </div>
                    <div class="bubble-ai p-3 shadow-sm small">
                        Chào bạn! Tôi là Trợ lý AI của Hệ thống Tái định cư. Bạn cần hỗ trợ tra cứu hồ sơ, tìm hiểu thủ tục pháp lý hay chính sách phân bổ căn hộ?
                    </div>
                </div>
            </div>

            <div class="p-2 bg-white border-top" style="border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem;">
                <form id="chat-form" onsubmit="handleChatSubmit(event)" class="position-relative">
                    <input type="text" id="chat-input" placeholder="Nhập câu hỏi của bạn..." class="form-control rounded-pill bg-light border-0 ps-3 pe-5 py-2 small shadow-none" autocomplete="off" required>
                    <button type="submit" id="chat-submit-btn" class="btn btn-primary rounded-circle position-absolute bg-ai border-0 d-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px; top: 4px; right: 4px;">
                        <i class="fas fa-paper-plane small"></i>
                    </button>
                </form>
            </div>
        </div>

        <button onclick="toggleChat()" class="btn rounded-circle shadow-lg d-flex align-items-center justify-content-center ai-gradient-bg border-0 text-white fs-4" style="width: 60px; height: 60px; transition: transform 0.3s;">
            <i class="fas fa-sparkles"></i>✨
        </button>
    </div>

    <!-- Bootstrap JS Bundle (optional if you need dropdowns/modals later) -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

    <script>
        // --- LƯU TRỮ LỊCH SỬ CHAT TRÊN BROWSER ---
        const CHAT_STORAGE_KEY = 'gemini_chat_history_v1';

        function getSavedHistory() {
            try {
                return JSON.parse(localStorage.getItem(CHAT_STORAGE_KEY)) || [];
            } catch (e) {
                return [];
            }
        }

        function saveMessageToStorage(sender, text) {
            const history = getSavedHistory();
            history.push({ sender, text });
            if (history.length > 50) history.shift(); // Lưu tối đa 50 tin gần nhất
            localStorage.setItem(CHAT_STORAGE_KEY, JSON.stringify(history));
        }

        function loadChatHistory() {
            const history = getSavedHistory();
            if (history && history.length > 0) {
                const chatMessages = document.getElementById('chat-messages');
                chatMessages.innerHTML = '';
                history.forEach(item => {
                    appendMessage(item.sender, item.text, false);
                });
            }
            scrollToBottom();
        }

        function scrollToBottom() {
            const chatMessages = document.getElementById('chat-messages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
                setTimeout(() => {
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }, 100);
            }
        }

        function restoreChatState() {
            const isOpen = localStorage.getItem('gemini_chat_is_open') === 'true';
            const isExpanded = localStorage.getItem('gemini_chat_is_expanded') === 'true';
            const savedWidth = localStorage.getItem('gemini_chat_box_width');
            
            const chatBox = document.getElementById('ai-chat-box');
            const expandIcon = document.getElementById('chat-expand-icon');

            if (chatBox) {
                if (isOpen) {
                    chatBox.classList.remove('d-none');
                } else {
                    chatBox.classList.add('d-none');
                }

                if (isExpanded) {
                    chatBox.classList.add('chat-expanded');
                    if (expandIcon) expandIcon.className = 'fas fa-compress-alt text-white fs-6';
                } else {
                    chatBox.classList.remove('chat-expanded');
                    if (expandIcon) expandIcon.className = 'fas fa-expand-alt text-white fs-6';
                }

                if (savedWidth) {
                    chatBox.style.width = savedWidth;
                } else if (isExpanded) {
                    chatBox.style.width = '25vw';
                } else {
                    chatBox.style.width = '400px';
                }
            }

            scrollToBottom();
        }

        function clearChatHistory() {
            if (confirm("Bạn có chắc muốn xóa lịch sử trò chuyện và bắt đầu cuộc thoại mới?")) {
                localStorage.removeItem(CHAT_STORAGE_KEY);
                const chatMessages = document.getElementById('chat-messages');
                chatMessages.innerHTML = `
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle bg-ai-light text-ai d-flex align-items-center justify-content-center flex-shrink-0 me-2" style="width: 32px; height: 32px;">
                            <i class="fas fa-robot small"></i>
                        </div>
                        <div class="bubble-ai p-3 shadow-sm small">
                            Chào bạn! Tôi là Trợ lý AI của Hệ thống Tái định cư. Bạn cần hỗ trợ tra cứu hồ sơ, tìm hiểu thủ tục pháp lý hay chính sách phân bổ căn hộ?
                        </div>
                    </div>
                `;
                scrollToBottom();
            }
        }

        function initLeftResize() {
            const chatBox = document.getElementById('ai-chat-box');
            const handle = document.getElementById('chat-resize-handle-left');
            if (!chatBox || !handle) return;

            let isResizing = false;
            let startX = 0;
            let startWidth = 0;

            handle.addEventListener('mousedown', function (e) {
                isResizing = true;
                startX = e.clientX;
                startWidth = chatBox.offsetWidth;
                handle.classList.add('active');
                document.body.style.cursor = 'ew-resize';
                document.body.style.userSelect = 'none';
                e.preventDefault();
            });

            document.addEventListener('mousemove', function (e) {
                if (!isResizing) return;
                
                // Rê chuột sang trái (e.clientX nhỏ hơn startX) -> TĂNG độ rộng cửa sổ
                const deltaX = startX - e.clientX;
                const newWidth = Math.max(320, Math.min(window.innerWidth * 0.85, startWidth + deltaX));
                
                chatBox.style.width = newWidth + 'px';
                scrollToBottom();
            });

            document.addEventListener('mouseup', function () {
                if (isResizing) {
                    isResizing = false;
                    handle.classList.remove('active');
                    document.body.style.cursor = '';
                    document.body.style.userSelect = '';
                    
                    if (chatBox.style.width) {
                        localStorage.setItem('gemini_chat_box_width', chatBox.style.width);
                    }
                }
            });
        }

        // Tự động load lịch sử trò chuyện và khôi phục trạng thái cửa sổ khi mở trang
        function initChatWidget() {
            loadChatHistory();
            restoreChatState();
            initLeftResize();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initChatWidget);
        } else {
            initChatWidget();
        }

        // --- CẤU HÌNH GEMINI API ---
        const apiKey = ""; // API Key được cung cấp bởi môi trường runtime

        // Hàm gọi API có Exponential Backoff
        async function fetchWithRetry(url, options, retries = 5) {
            const delays = [1000, 2000, 4000, 8000, 16000];
            for (let i = 0; i < retries; i++) {
                try {
                    const response = await fetch(url, options);
                    if (!response.ok) throw new Error(`Lỗi HTTP: ${response.status}`);
                    return await response.json();
                } catch (error) {
                    if (i === retries - 1) throw error;
                    await new Promise(res => setTimeout(res, delays[i]));
                }
            }
        }

       // Hàm tương tác với Gemini thông qua Backend Proxy của bạn
        async function callGemini(prompt, systemInstruction = "") {
            const proxyUrl = '<?= Yii::$app->urlManager->createUrl(['gemini/proxy']) ?>';
            
            const payload = {
                prompt: prompt,
                systemInstruction: systemInstruction
            };

            try {
                const result = await fetchWithRetry(proxyUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                
                if (result.error) {
                    console.error("Gemini API Error:", result);
                    return "⚠️ Lỗi hệ thống: " + (result.message || "Không xác định");
                }

                let text = result.candidates?.[0]?.content?.parts?.[0]?.text || "Không thể lấy dữ liệu từ AI lúc này.";
                text = text.replace(/\*\*(.*?)\*\*/g, '<strong class="text-ai">$1</strong>');
                text = text.replace(/\n/g, '<br>');
                return text;
            } catch (error) {
                console.error("Lỗi khi gọi Proxy:", error);
                return "Hệ thống đang bận hoặc có lỗi kết nối đến máy chủ AI. Vui lòng thử lại sau vài giây.";
            }
        }

        // --- TÍNH NĂNG 1: TẠO BÁO CÁO DASHBOARD BẰNG AI ---
        async function generateAISummary() {
            const btn = document.getElementById('btn-generate-ai');
            const loading = document.getElementById('ai-loading');
            const resultDiv = document.getElementById('ai-result');
            const placeholder = document.getElementById('ai-placeholder');

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Đang xử lý...';
            placeholder.classList.add('d-none');
            resultDiv.classList.add('d-none');
            loading.classList.remove('d-none');

            const stats = document.querySelectorAll('#dashboard-stats .fw-bold.text-dark');
            const data = {
                tongDuAn: stats[0].getAttribute('data-value'),
                tongQuyNha: stats[1].getAttribute('data-value'),
                daPhanBo: stats[2].getAttribute('data-value'),
                dangXuLy: stats[3].getAttribute('data-value')
            };
            
            const tyLePhanBo = Math.round((parseInt(data.daPhanBo) / parseInt(data.tongQuyNha)) * 100);

            const prompt = `Bạn là Trưởng phòng quản lý dữ liệu tái định cư. Dựa vào các số liệu thống kê hiện tại: 
            - Tổng số dự án: ${data.tongDuAn}
            - Tổng quỹ nhà/nền: ${data.tongQuyNha}
            - Đã phân bổ: ${data.daPhanBo} (Đạt ${tyLePhanBo}%)
            - Đang xử lý hồ sơ chờ: ${data.dangXuLy}
            
            Hãy viết một đoạn báo cáo tóm tắt ngắn gọn (khoảng 3-4 câu) bằng tiếng Việt dành cho Ban Lãnh đạo. 
            Đánh giá tình hình phân bổ (tốt/chậm), đề xuất hướng xử lý cho số hồ sơ đang chờ và quỹ nhà còn lại. Giọng văn chuyên nghiệp, súc tích.`;

            const aiResponse = await callGemini(prompt);

            loading.classList.add('d-none');
            resultDiv.innerHTML = aiResponse;
            resultDiv.classList.remove('d-none');
            
            btn.innerHTML = '✨ Cập nhật báo cáo';
            btn.disabled = false;
        }

        // --- TÍNH NĂNG 2: TRỢ LÝ AI CHO NGƯỜI DÂN (CHATBOT) ---
        function toggleChat() {
            const chatBox = document.getElementById('ai-chat-box');
            chatBox.classList.toggle('d-none');
            const isOpen = !chatBox.classList.contains('d-none');
            localStorage.setItem('gemini_chat_is_open', isOpen);
            if (isOpen) {
                scrollToBottom();
            }
        }

        function toggleExpandChat() {
            const chatBox = document.getElementById('ai-chat-box');
            const expandIcon = document.getElementById('chat-expand-icon');
            
            // Mở chat box nếu đang đóng
            if (chatBox.classList.contains('d-none')) {
                chatBox.classList.remove('d-none');
                localStorage.setItem('gemini_chat_is_open', true);
            }

            chatBox.classList.toggle('chat-expanded');
            const isExpanded = chatBox.classList.contains('chat-expanded');
            localStorage.setItem('gemini_chat_is_expanded', isExpanded);
            
            if (isExpanded) {
                expandIcon.className = 'fas fa-compress-alt text-white fs-6';
                const savedWidth = localStorage.getItem('gemini_chat_box_width');
                if (savedWidth) {
                    chatBox.style.width = savedWidth;
                } else {
                    chatBox.style.width = '25vw';
                }
            } else {
                expandIcon.className = 'fas fa-expand-alt text-white fs-6';
                const savedWidth = localStorage.getItem('gemini_chat_box_width');
                if (savedWidth) {
                    chatBox.style.width = savedWidth;
                } else {
                    chatBox.style.width = '400px';
                }
            }

            scrollToBottom();
        }

        function appendMessage(sender, text, shouldSave = true) {
            const chatMessages = document.getElementById('chat-messages');
            const msgDiv = document.createElement('div');
            
            if (sender === 'user') {
                msgDiv.className = "d-flex align-items-start justify-content-end ms-5";
                msgDiv.innerHTML = `
                    <div class="bubble-user p-3 shadow-sm small">
                        ${text}
                    </div>
                `;
            } else {
                msgDiv.className = "d-flex align-items-start me-5";
                msgDiv.innerHTML = `
                    <div class="rounded-circle bg-ai-light text-ai d-flex align-items-center justify-content-center flex-shrink-0 me-2" style="width: 32px; height: 32px;">
                        <i class="fas fa-robot small"></i>
                    </div>
                    <div class="bubble-ai p-3 shadow-sm small">
                        ${text}
                    </div>
                `;
            }
            chatMessages.appendChild(msgDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            if (shouldSave) {
                saveMessageToStorage(sender, text);
            }
        }

        async function handleChatSubmit(event) {
            event.preventDefault();
            const inputField = document.getElementById('chat-input');
            const submitBtn = document.getElementById('chat-submit-btn');
            const userText = inputField.value.trim();
            
            if (!userText) return;

            // 1. Hiện tin nhắn user và lưu trữ
            appendMessage('user', userText, true);
            inputField.value = '';
            
            // 2. Hiện loading indicator của AI
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin small"></i>';
            
            const chatMessages = document.getElementById('chat-messages');
            const loadingDiv = document.createElement('div');
            loadingDiv.className = "d-flex align-items-start me-5";
            loadingDiv.id = "temp-typing";
            loadingDiv.innerHTML = `
                <div class="rounded-circle bg-ai-light text-ai d-flex align-items-center justify-content-center flex-shrink-0 me-2" style="width: 32px; height: 32px;">
                    <i class="fas fa-robot small"></i>
                </div>
                <div class="bubble-ai px-3 py-2 shadow-sm d-flex align-items-center" style="height: 40px;">
                    <div class="typing-indicator"><span></span><span></span><span></span></div>
                </div>
            `;
            chatMessages.appendChild(loadingDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // 3. Gọi Gemini API với câu hỏi của người dùng
            const aiResponse = await callGemini(userText);

            // 4. Xóa loading và hiện kết quả, đồng thời lưu lịch sử
            document.getElementById('temp-typing').remove();
            appendMessage('ai', aiResponse, true);
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane small"></i>';
        }
    </script>