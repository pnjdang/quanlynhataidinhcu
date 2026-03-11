
    <style>
       
        /* Main Container */
        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .step-section {
            display: none; /* Hidden by default */
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            animation: fadeIn 0.5s;
        }

        .step-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 { border-bottom: 2px solid var(--secondary-color); padding-bottom: 10px; margin-top: 0;}

        /* Forms */
        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        input[type="text"], input[type="date"], select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            box-sizing: border-box;
        }

        .file-upload-group {
            border: 2px dashed var(--border-color);
            padding: 15px;
            background: #fafafa;
            border-radius: 4px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            color: #fff;
        }

        .btn-primary { background-color: var(--primary-color); }
        .btn-success { background-color: var(--success-color); }
        .btn:hover { opacity: 0.9; }

        /* Step 2 Specific Styles */
        .panel {
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .panel-header {
            font-weight: bold;
            background: #e9ecef;
            padding: 10px;
            margin: -15px -15px 15px -15px;
            border-radius: 4px 4px 0 0;
            display: flex;
            justify-content: space-between;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid var(--border-color);
            padding: 8px;
            text-align: left;
            font-size: 0.9rem;
        }

        th { background-color: #f8f9fa; }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            background: #ffeeba;
            color: #856404;
        }
        .status-badge.sent {
            background: #d4edda;
            color: #155724;
        }

        /* Notification Toast */
        #notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #333;
            color: #fff;
            padding: 15px 25px;
            border-radius: 5px;
            display: none;
            z-index: 1000;
        }
    </style>

    <div class="container">


        <div>
            <h2>UBND Phường/Xã</h2>

            <div class="panel">
                <div class="panel-header">Đăng ký đợt tái định cư</div>
                <div class="form-group" style="display: flex; gap: 15px;">
                    <div style="flex: 1;">
                        <label>Tên đợt:</label>
                        <input type="text" value="Đợt 1 - Giải tỏa dự án Đường Vành Đai 3" id="batchName">
                    </div>
                    <div style="flex: 1;">
                        <label>Thời hạn người dân đăng ký:</label>
                        <input type="date">
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                
                <div class="panel" style="flex: 1; min-width: 300px;">
                    <div class="panel-header">
                        <span>Danh sách Hộ dân</span>
                        <button class="btn btn-primary" style="font-size: 0.8rem; padding: 2px 8px;">+ Nhập Excel</button>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th><input type="checkbox" checked></th>
                                <th>Chủ hộ</th>
                                <th>Địa chỉ giải tỏa</th>
                                <th>Mã định danh (System)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="checkbox" checked></td>
                                <td>Nguyễn Văn A</td>
                                <td>123 Đường A, Tổ 1</td>
                                <td style="color: #0056b3; font-weight: bold;">TDC-00123</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" checked></td>
                                <td>Trần Thị B</td>
                                <td>125 Đường A, Tổ 1</td>
                                <td style="color: #0056b3; font-weight: bold;">TDC-00124</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" checked></td>
                                <td>Lê Văn C</td>
                                <td>127 Đường A, Tổ 1</td>
                                <td style="color: #0056b3; font-weight: bold;">TDC-00125</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="panel" style="background-color: #e8f5e9; border-color: #c3e6cb; text-align: center; margin-top: 15px;">
                        <button class="btn btn-success" onclick="sendNotifications()">
                        Nhập danh sách người dân vào hệ thống
                    </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div id="notification">Thông báo hệ thống</div>

    <script>
        function switchRole(stepId, btn) {
            // Hide all steps
            document.querySelectorAll('.step-section').forEach(el => el.classList.remove('active'));
            // Show selected step
            document.getElementById(stepId).classList.add('active');
            
            // Update buttons
            document.querySelectorAll('.role-btn').forEach(el => el.classList.remove('active'));
            btn.classList.add('active');
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('notification');
            toast.innerText = message;
            toast.style.display = 'block';
            toast.style.backgroundColor = type === 'success' ? '#28a745' : '#333';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        function submitInvestorData() {
            // Simulate API call
            const btn = document.querySelector('#investorForm button');
            const originalText = btn.innerText;
            btn.innerText = "Đang tải lên...";
            btn.disabled = true;

            setTimeout(() => {
                showToast("Dữ liệu người dân đã được lưu thành công!");
                btn.innerText = originalText;
                btn.disabled = false;
                
                // Optional: Auto switch to next step for demo flow
                // setTimeout(() => document.querySelectorAll('.role-btn')[1].click(), 1500);
            }, 1500);
        }

        function sendNotifications() {
            if(!confirm("Xác nhận danh sách người dân đã được nhập vào hệ thống?")) return;

            showToast("Đang xử lý...");
            
            setTimeout(() => {
                showToast("Thành công!");
            }, 2000);
        }
    </script>

    <?= $this->render('gemini_chatbot') ?>