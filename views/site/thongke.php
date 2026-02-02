<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Quy Trình Tái Định Cư</title>
    <style>
        :root {
            --primary-color: #0056b3;
            --secondary-color: #f0f2f5;
            --text-color: #333;
            --border-color: #ddd;
            --success-color: #28a745;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--secondary-color);
            margin: 0;
            color: var(--text-color);
        }

        /* Header & Navigation */
        header {
            background-color: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h1 { margin: 0; font-size: 1.2rem; color: var(--primary-color); }

        .role-switcher {
            display: flex;
            gap: 10px;
        }

        .role-btn {
            padding: 8px 16px;
            border: 1px solid var(--primary-color);
            background: #fff;
            color: var(--primary-color);
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
            transition: all 0.3s;
        }

        .role-btn.active {
            background: var(--primary-color);
            color: #fff;
        }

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
</head>
<body>

    <header>
        <h1>Hệ Thống Quản Lý Tái Định Cư (Demo)</h1>
        <div class="role-switcher">
            <button class="role-btn active" onclick="switchRole('step1', this)">Bước 1: Chủ đầu tư</button>
            <button class="role-btn" onclick="switchRole('step2', this)">Bước 2: UBND Phường/Xã</button>
        </div>
    </header>

    <div class="container">

        <div id="step1" class="step-section active">
            <h2>Bước 1: Nhập thông tin Dự án Tái định cư</h2>
            <p style="color: #666; font-style: italic;">Hành động: Gửi thông tin dự án và quỹ nhà/đất xuống cho Phường/Xã.</p>
            
            <form id="investorForm" onsubmit="event.preventDefault(); submitInvestorData();">
                <div class="form-group">
                    <label>Tên Dự án Tái định cư:</label>
                    <input type="text" placeholder="Ví dụ: Khu Tái định cư Bình Khánh - Giai đoạn 2" required>
                </div>

                <div class="form-group">
                    <label>Địa điểm xây dựng:</label>
                    <input type="text" placeholder="Nhập địa chỉ hoặc tọa độ vị trí dự án" required>
                </div>

                <div class="form-group">
                    <label>Chủ trương đầu tư / Pháp lý:</label>
                    <textarea rows="3" placeholder="Mô tả tóm tắt quyết định chủ trương đầu tư..."></textarea>
                </div>

                <h3>Hồ sơ & Bản vẽ đính kèm</h3>
                <div class="file-upload-group">
                    <div class="form-group">
                        <label>1. Bản đồ quy hoạch / Bản vẽ ranh dự án (.pdf, .dwg)</label>
                        <input type="file">
                    </div>
                    <div class="form-group">
                        <label>2. Quyết định thu hồi/giao đất</label>
                        <input type="file">
                    </div>
                    <div class="form-group">
                        <label>3. Quyết định phê duyệt dự án</label>
                        <input type="file">
                    </div>
                    <div class="form-group">
                        <label>4. Danh sách Quỹ nhà/đất bàn giao (File Excel)</label>
                        <input type="file" accept=".xlsx, .xls">
                    </div>
                </div>
                <br>
                <button type="submit" class="btn btn-primary">Lưu và Chuyển xuống Phường/Xã</button>
            </form>
        </div>

        <div id="step2" class="step-section">
            <h2>Bước 2: Xử lý tại UBND Phường/Xã</h2>
            <p style="color: #666; font-style: italic;">Hành động: Tạo đợt, chốt danh sách hộ dân & Gửi mã định danh.</p>

            <div class="panel">
                <div class="panel-header">A. Cấu hình Đợt Tái định cư</div>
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
                        <span>B. Danh sách Hộ dân (Phương án BT, HT, TĐC)</span>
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
                </div>

                <div class="panel" style="flex: 1; min-width: 300px;">
                    <div class="panel-header">C. Phân bổ Quỹ nhà/đất cho đợt này</div>
                    <div class="form-group">
                        <label>Chọn từ dự án:</label>
                        <select>
                            <option>Khu Tái định cư Bình Khánh - GĐ 2</option>
                        </select>
                    </div>
                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #eee; padding: 5px;">
                        <div><input type="checkbox" checked> Lô A - Tầng 2 - Căn 201 (60m2)</div>
                        <div><input type="checkbox" checked> Lô A - Tầng 2 - Căn 202 (60m2)</div>
                        <div><input type="checkbox" checked> Lô A - Tầng 2 - Căn 203 (70m2)</div>
                        <div><input type="checkbox"> Lô A - Tầng 3 - Căn 301 (60m2)</div>
                        <div><input type="checkbox"> Lô B - Nền đất B12 (80m2)</div>
                    </div>
                </div>
            </div>

            <div class="panel" style="background-color: #e8f5e9; border-color: #c3e6cb;">
                <div class="panel-header" style="background-color: transparent;">D. Kích hoạt & Gửi thông báo</div>
                <p>Hệ thống đã tự động sinh mã định danh cho <strong>3</strong> hộ dân được chọn.</p>
                <button class="btn btn-success" onclick="sendNotifications()">
                    🚀 Phát hành Đợt & Gửi Mã định danh cho người dân
                </button>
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
                showToast("Dữ liệu dự án đã được chuyển xuống UBND Phường/Xã thành công!");
                btn.innerText = originalText;
                btn.disabled = false;
                
                // Optional: Auto switch to next step for demo flow
                // setTimeout(() => document.querySelectorAll('.role-btn')[1].click(), 1500);
            }, 1500);
        }

        function sendNotifications() {
            if(!confirm("Xác nhận phát hành đợt tái định cư và gửi SMS/Email mã định danh cho người dân?")) return;

            showToast("Đang xử lý gửi tin nhắn...");
            
            setTimeout(() => {
                showToast("Thành công! Đã gửi mã định danh cho 3 hộ dân.");
            }, 2000);
        }
    </script>
</body>
</html>