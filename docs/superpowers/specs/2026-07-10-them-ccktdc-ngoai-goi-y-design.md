# Cho phép phường xã thêm chung cư/khu TĐC ngoài danh sách gợi ý (step3)

**Ngày:** 2026-07-10
**Trang:** `quanly/dot-dangky` → bước "Chọn căn hộ/nền đất" (action `select-ccktdc`, view `select_ccktdc.php`)

## 1. Bối cảnh & vấn đề

Ở bước chọn căn hộ/nền đất của một đợt đăng ký, hệ thống dựng sẵn một GridView gồm:

- Tất cả **Chung cư** còn căn hộ trống (`can_ho.tiendo_id = 1 AND status = 1 AND trangthai_dacbiet IS NOT TRUE`).
- Tất cả **Khu TĐC** còn nền đất trống (`nen_dat.tiendo_id = 1 AND status = 1`).

Truy vấn dựng grid (trong `actionSelectCcktdc`) **không** lọc theo vị trí — mọi chung cư/khu TĐC còn quỹ trống đều đã được nạp vào trang. Việc "gợi ý" chỉ diễn ra ở client: khi người dùng đặt marker trên bản đồ, `actionFilterAlgorithm` trả về danh sách id gần dự án, các dòng còn lại bị **ẩn bằng class `d-none`** (không xoá khỏi DOM).

Hệ quả: những chung cư/khu TĐC còn quỹ trống nhưng **ở ngoài phạm vi gợi ý** (bị bản đồ ẩn) thì phường xã **không thấy và không chọn được**, dù dữ liệu đã có sẵn trên trang.

**Mục tiêu:** cho phép phường xã tiếp cận và chọn các chung cư/khu TĐC còn quỹ trống nằm ngoài danh sách gợi ý của hệ thống.

## 2. Phạm vi

- Chỉ sửa **1 file**: `modules/quanly/views/dot-dangky/select_ccktdc.php` (phần HTML toolbar + phần JS inline `registerJs`).
- **Không** thay đổi controller, model, cơ sở dữ liệu, route.
- Chỉ áp dụng cho các chung cư/khu TĐC **còn quỹ trống** (`count_trong > 0`) — tức đúng tập dữ liệu grid đang nạp. Không xử lý nơi đã hết quỹ và không tạo mới bản ghi chung cư/khu TĐC.

## 3. Giải pháp (Approach A — thuần front-end)

### 3.1. Bổ sung điều khiển giao diện (toolbar phía trên grid)

- **Ô tìm kiếm**: placeholder "Tìm chung cư/khu TĐC theo tên hoặc địa chỉ…".
- **Toggle "Hiện tất cả"** (checkbox): khi bật sẽ bỏ bộ lọc vị trí của bản đồ, hiển thị toàn bộ danh mục còn quỹ trống.

### 3.2. Mô hình hiển thị hợp nhất `applyRowVisibility()`

Thay logic hiện tại ("gán `d-none` cho tất cả rồi bỏ ẩn các id được lọc") bằng **một hàm** `applyRowVisibility()` chạy dựa trên trạng thái toàn cục `{ searchTerm, showAll, filteredIds, mapFilterActive }`. Với mỗi dòng `.building-row`, thứ tự xét:

1. Dòng **đang được tick (checked)** → **luôn hiển thị** (không bao giờ bị bất kỳ bộ lọc nào ẩn — tránh việc phường xã mất lựa chọn đã thêm thủ công).
2. Ngược lại, nếu **`searchTerm` khác rỗng** → hiển thị nếu tên hoặc địa chỉ khớp `searchTerm` (tìm kiếm **bỏ qua** bộ lọc bản đồ — đây chính là đường "vươn ra ngoài gợi ý").
3. Ngược lại, nếu **`showAll`** bật → hiển thị.
4. Ngược lại, nếu **`mapFilterActive`** → hiển thị nếu id thuộc `filteredIds`.
5. Ngược lại → hiển thị.

So khớp tên/địa chỉ dùng dữ liệu sẵn có: mỗi `.building-row` bổ sung data-attribute (ví dụ `data-search`) chứa tên + địa chỉ đã chuẩn hoá (lowercase, bỏ dấu tuỳ chọn) để so khớp không phân biệt hoa thường.

### 3.3. Refactor các hàm bản đồ

- `filterData(lat, lng)`: giữ nguyên phần gọi AJAX và tô sáng marker; nhưng thay vì tự gán `d-none`, nó chỉ **cập nhật** `filteredIds`, đặt `mapFilterActive = true`, rồi gọi `applyRowVisibility()`.
- `resetFilter()`: đặt `mapFilterActive = false`, xoá `filteredIds`, khôi phục marker, gọi `applyRowVisibility()`.
- Tô sáng marker trên bản đồ vẫn chỉ gắn với bộ lọc bản đồ (không đổi hành vi marker).

### 3.4. Sửa lỗi đếm tổng (gộp trong thay đổi này)

`updateTotalTrong()` hiện đếm bằng selector `.building-row:not(.d-none) .kv-row-checkbox:checked` — bỏ sót các dòng đã tick nhưng đang bị ẩn. Đổi sang đếm **tất cả** dòng đã tick: `.building-row .kv-row-checkbox:checked`. Nhờ đó các chung cư/khu TĐC thêm ngoài gợi ý được tính đúng vào các ô đếm "Đã chọn / Căn hộ / Nền đất".

Trên mọi sự kiện `change` của checkbox: gọi `applyRowVisibility()` + `updateTotalTrong()`.

### 3.5. Chỉ dấu trực quan (nhẹ)

Dòng đang được tick nhưng **không** thuộc gợi ý bản đồ hiện tại (checked và không ∈ `filteredIds` khi `mapFilterActive`) được gắn một badge nhỏ `Ngoài gợi ý` (hoặc viền trái nổi bật) để phường xã nhận biết những mục đã thêm vượt ngoài danh sách tự động.

## 4. Vì sao không cần đổi backend

Đường lưu (`actionSaveSelectCcktdc`) đọc `selection[]` từ POST. `kartik\grid\CheckboxColumn` **submit mọi checkbox đã tick bất kể `d-none`**. Do đó một chung cư/khu TĐC bị ẩn nhưng được tick **đã lưu đúng** toàn bộ quỹ trống của nó vào `dot_canho` / `dot_nendat` như hôm nay. Khoảng trống duy nhất là phường xã **không nhìn thấy / không chạm tới** được dòng đó — mục 3.1–3.2 giải quyết đúng khoảng trống này.

## 5. Tương tác & trường hợp biên

- **Đang tick rồi bản đồ lọc lại (di chuyển marker):** dòng đã tick vẫn hiển thị (quy tắc 1) và vẫn được đếm, không bị rớt.
- **Gõ tìm kiếm rồi xoá:** khi `searchTerm` rỗng, trang quay lại chế độ theo gợi ý bản đồ (trừ khi "Hiện tất cả" đang bật).
- **Bật "Hiện tất cả":** thấy toàn bộ danh mục còn quỹ trống; tắt đi thì quay lại gợi ý bản đồ.
- **Checkbox "chọn tất cả" ở header:** giữ nguyên hành vi hiện tại (không thuộc phạm vi thay đổi).

## 6. Kiểm thử thủ công (nghiệm thu)

1. Mở đợt có dự án được auto-lọc theo tâm dự án: xác nhận grid chỉ hiện các gợi ý gần.
2. Gõ tên một chung cư còn quỹ trống nằm **xa** dự án (bị ẩn) → dòng hiện ra → tick được.
3. Xoá ô tìm kiếm → dòng đã tick **vẫn hiển thị** và có badge `Ngoài gợi ý`; các ô đếm "Đã chọn/Căn hộ/Nền đất" cộng đúng số quỹ của nó.
4. Bật "Hiện tất cả" → thấy toàn bộ danh mục; tắt → quay lại gợi ý (dòng đã tick vẫn hiển thị).
5. Bấm "Lưu và Tiếp tục" → kiểm tra `dot_canho`/`dot_nendat` đã chứa quỹ trống của cả chung cư/khu TĐC thêm ngoài gợi ý.
6. Di chuyển marker sang vị trí khác sau khi đã tick vài mục ngoài gợi ý → các mục đã tick không bị mất, số đếm không sai.
