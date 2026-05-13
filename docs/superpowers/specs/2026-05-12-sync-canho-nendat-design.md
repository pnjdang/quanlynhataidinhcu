# Tài liệu thiết kế: Lệnh đồng bộ dữ liệu Căn hộ và Nền đất từ Excel

Tài liệu này mô tả thiết kế cho một lệnh console mới trong hệ thống quản lý nhà tái định cư, cho phép nhập liệu và cập nhật thông tin căn hộ/nền đất từ file Excel.

## 1. Mục tiêu
- Cung cấp công cụ command-line để import dữ liệu từ file Excel vào 2 bảng: `can_ho` và `nen_dat`.
- Hỗ trợ cơ chế **Upsert**: Nếu bản ghi đã tồn tại thì cập nhật, nếu chưa thì thêm mới.

## 2. Kiến trúc
- **Controller**: `app\commands\SyncController`
- **Thư viện sử dụng**: `PhpOffice\PhpSpreadsheet` (đã có sẵn trong dự án).
- **Models**: `app\modules\quanly\models\CanHo`, `app\modules\quanly\models\NenDat`.

## 3. Đặc tả chi tiết logic

### 3.1. Nhận diện Sheet
Lệnh sẽ duyệt qua tất cả các sheet trong file Excel:
- Sheet có tên chứa `can_ho` (ví dụ: `can_ho`, `can_ho (2)`): Import vào bảng **Căn hộ**.
- Sheet có tên là `nen_dat`: Import vào bảng **Nền đất**.

### 3.2. Cấu trúc File Excel
- **Row 0**: Tiêu đề hiển thị (Tiếng Việt) - Sẽ bỏ qua.
- **Row 1**: Tên trường cơ sở dữ liệu (ví dụ: `sohieu_can`, `dientich`,...) - Dùng để map dữ liệu.
- **Row 2 trở đi**: Dữ liệu thực tế.

### 3.3. Cơ chế xác định bản ghi duy nhất (Unique Key)
Để thực hiện Update, hệ thống sẽ tìm kiếm bản ghi dựa trên:
- **Căn hộ**: `chungcu_id` AND `sohieu_can`.
- **Nền đất**: `khu_tdc_id` AND `sohieu_can`.

### 3.4. Quy trình xử lý dữ liệu
1. **Khởi tạo**: Đọc file, mở Transaction.
2. **Xử lý từng dòng**:
   - Map dữ liệu từ cột sang thuộc tính model dựa trên Row 1.
   - Kiểm tra tồn tại bằng khóa duy nhất.
   - Nếu tồn tại: Load model cũ. Nếu không: Khởi tạo model mới.
   - **Chuẩn hóa dữ liệu**:
     - Ngày tháng: Chuyển đổi định dạng Excel/String sang `YYYY-MM-DD`.
     - Số: Ép kiểu `float` hoặc `int` cho các trường tương ứng.
     - Boolean: Chuyển đổi các giá trị hợp lệ sang `true/false`.
   - Lưu model (sử dụng `save(false)` để bỏ qua validation nếu dữ liệu Excel đã được chuẩn hóa, hoặc `save()` nếu muốn kiểm tra nghiêm ngặt).
3. **Kết thúc**: Commit Transaction nếu không có lỗi, ngược lại Rollback.

## 4. Giao diện dòng lệnh
```bash
php yii sync/index <path_to_excel_file>
```

## 5. Xử lý lỗi và Logging
- Hiển thị tiến trình xử lý trên console (ví dụ: `Processing row 10...`).
- Thông báo lỗi chi tiết nếu một dòng không thể lưu được.
- Tổng kết số lượng bản ghi: Thêm mới bao nhiêu, Cập nhật bao nhiêu, Lỗi bao nhiêu.
