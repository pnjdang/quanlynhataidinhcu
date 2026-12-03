# NHẬT KÝ NÂNG CẤP HỆ THỐNG — LẦN THỨ 12

- **Hệ thống:** Phần mềm Quản lý nhà ở, đất ở phục vụ tái định cư trên địa bàn TP.HCM
- **Ngày bắt đầu ghi nhận:** 03/12/2026
- **Mục tiêu:** Lưu lại đầy đủ các hạng mục sửa đổi, nâng cấp, sửa lỗi, phạm vi ảnh hưởng và ảnh minh họa của đợt nâng cấp lần 12 để tổng hợp xuất trực tiếp báo cáo `docs/BAO_CAO_NANG_CAP_HE_THONG_LAN_12.docx`.

---

## Danh sách các hạng mục thực hiện (từ 03/12/2026)

| STT | Ngày | Hạng mục / Tính năng | Mô tả nghiệp vụ & kết quả | File / Phân hệ liên quan | Ảnh minh họa dự kiến | Trạng thái |
|---|---|---|---|---|---|---|
| 1 | 03/12/2026 | Chuẩn hóa cụm Quyết định bố trí & Hợp đồng trên form Căn hộ và Nền đất | Chuyển 3 trường (Hình thức bố trí, Thời hạn sử dụng, Ngày hết hạn bố trí) sang cụm Hợp đồng & Bàn giao; gộp QĐ ban đầu vào bảng "Quyết định bố trí tái định cư (ban đầu và điều chỉnh/bổ sung)" (dòng 1 mặc định là Ban đầu), đổi cột "Số Quyết định", bổ sung cột "File đính kèm" (upload nhiều file/dòng); chuyển "Dự án bồi thường" ở Nền đất sang chọn AJAX giống Căn hộ; đồng bộ 1.244 QĐ ban đầu Căn hộ và 531 QĐ ban đầu Nền đất vào bảng mới. | `QdBotriDieuchinh.php`, `CanHo.php`, `NenDat.php`, `CanHoController.php`, `NenDatController.php`, `_qd_dieuchinh_table.php`, `can-ho/_form.php`, `can-ho/view.php`, `nen-dat/_form.php`, `nen-dat/view.php` | Form cập nhật Căn hộ & Nền đất (cụm QĐ bố trí mới có upload file + cụm Hợp đồng & Bàn giao) | Hoàn thành |
| 2 | 03/12/2026 | Nâng cấp đồng bộ quy trình xử lý hồ sơ khép kín 3 bước (Tự động hóa Tiến độ, Bốc thăm & Ban hành QĐ, Phân luồng Hợp đồng, Hoàn trả QĐ, Timeline & Thống nhất luồng Phường/Xã) | Ẩn `tiendo_id` trên form và chuyển trạng thái hoàn toàn tự động; thiết kế lại Bước 3 Đợt đăng ký với 2 modal riêng (**Bốc thăm** + **Ban hành QĐ** kèm *Lưu nháp* / *Lưu và chuyển HS*); tách quyền RBAC `hop_dong_canho` / `hop_dong_nendat` và xây mới trang Hợp đồng & Bàn giao (`quanlynha/hop-dong`) bỏ toàn bộ quy trình cũ; siết chặt quyền *Đánh dấu QĐ không sử dụng nữa* theo đúng `tiendo_id = 3` và Phường ban hành QĐ + gửi thông báo tới đơn vị vận hành; bổ sung giao diện **Lộ trình xử lý hồ sơ (5 chặng)** kèm file đính kèm theo từng chặng; thống nhất luồng `phuongxa/duan-dtc` <-> `quanly/dot-dangky` (`?from=phuongxa`), dọn nút hộ dân/phê duyệt và đổi tên menu thành *Căn hộ và nền đất liên quan*. | `PermissionCatalog.php`, `AuthService.php`, `NotificationService.php`, `CanHo/NenDat` Models & Controllers, `DotDangkyController.php`, `DuanDtcController.php`, `HopDongSearch.php`, `HopDongController.php`, `_ho_so_timeline.php`, `_modal_boctham.php`, `_modal_banhanh_qd.php`, `select_boctham.php`, `hop-dong/index.php`, `_modal_hopdong.php`, `quy-nha-dat/index.php`, `duan-dtc/_columns2.php`, `menulist.php` | Modal Bốc thăm & Ban hành QĐ ở Bước 3; Trang Hợp đồng & Bàn giao 2 tab mới; Lộ trình hồ sơ 5 chặng trên trang chi tiết & modal | Hoàn thành |
| 3 | 03/12/2026 | Lọc bỏ Dự án/Đợt đã xóa (`status = 0`) & Xóa dây chuyền an toàn Dự án → Đợt → Căn hộ/Nền đất | Bổ sung điều kiện `d.status = 1` & `da.status = 1` trên bảng *Thông tin dự án lựa chọn & bố trí tái định cư*, Timeline 5 chặng và bộ lọc tìm kiếm Căn hộ/Nền đất; triển khai `DotDangky::softDeleteWithCascade()` gỡ toàn bộ căn hộ/nền đất khỏi đợt trước khi xóa đợt và tự động xóa dây chuyền các đợt thuộc dự án khi xóa Dự án ĐTC; hiển thị cảnh báo số lượng đợt/căn/nền trên modal xác nhận xóa; dọn sạch 17 đợt mồ côi, 1.117 liên kết `dot_canho` và 174 liên kết `dot_nendat` tồn đọng. | `DotDangky.php`, `DotDangkyController.php`, `DuanDtcController.php`, `CanHoSearch.php`, `NenDatSearch.php`, `_duan_selection_table.php`, `_ho_so_timeline.php`, `dot-dangky/delete.php`, `duan-dtc/delete.php` | Bảng Thông tin dự án lựa chọn trên form Căn hộ + Modal cảnh báo xóa Dự án/Đợt | Hoàn thành |

---

## Chi tiết từng hạng mục

### Hạng mục 1 (03/12/2026): Chuẩn hóa cụm Quyết định bố trí, Hợp đồng & Bàn giao và Chọn Dự án bồi thường AJAX (Căn hộ & Nền đất)
- **Mục tiêu nghiệp vụ:** Tách bạch rõ thông tin thuộc trách nhiệm UBND Phường/Xã (Quyết định bố trí) với thông tin thuộc Đơn vị quản lý hợp đồng/bàn giao; gom toàn bộ Quyết định bố trí ban đầu và các Quyết định điều chỉnh/bổ sung vào một bảng duy nhất có đính kèm bản scan cho từng Quyết định; đồng nhất trải nghiệm chọn Dự án bồi thường tìm kiếm nhanh giữa Căn hộ và Nền đất.
- **Nội dung thay đổi:**
  1. Chuyển 3 trường **Hình thức bố trí**, **Thời hạn sử dụng/trả góp/tạm cư**, **Ngày hết hạn bố trí** từ cụm **Quyết định bố trí** sang cụm **Hợp đồng & Bàn giao** (đồng bộ cả form cập nhật, trang chi tiết và phân quyền lưu trên `CanHoController` / `NenDatController`).
  2. Bỏ khu vực nhập rời 3 ô *Quyết định bố trí ban đầu*, đưa vào chung bảng **Quyết định bố trí tái định cư (ban đầu và điều chỉnh/bổ sung)**: dòng đầu tiên mặc định gắn nhãn **Ban đầu**, các dòng tiếp theo gắn nhãn **Điều chỉnh / Bổ sung**; đổi tiêu đề cột thành **Số Quyết định**; bổ sung cột **File đính kèm** cho phép tải lên nhiều tệp cho từng dòng Quyết định và tải/gỡ tệp trực tiếp.
  3. Chuyển đổi dữ liệu tự động: đồng bộ **1.244** Quyết định ban đầu của Căn hộ và **531** Quyết định ban đầu của Nền đất vào bảng mới (đồng thời tự động đồng bộ ngược về các cột tổng hợp khi lưu để giữ nguyên tương thích tìm kiếm & xuất Excel).
  4. Bổ sung cột `da_boithuong_id` cho bảng `nen_dat` và chuyển trường **Dự án bồi thường** trên form Nền đất sang ô chọn tìm kiếm AJAX (`duan-dtc/list`) giống hệt form Căn hộ.

### Hạng mục 2 (03/12/2026): Nâng cấp đồng bộ quy trình xử lý hồ sơ khép kín (Tự động chuyển trạng thái, Bốc thăm/QĐ, Phân luồng Hợp đồng, Hoàn trả QĐ, Timeline & Thống nhất luồng Phường/Xã)
- **Mục tiêu nghiệp vụ:** Chuẩn hóa toàn bộ vòng đời hồ sơ tái định cư từ khâu Chủ đầu tư tạo dự án → UBND Phường/Xã lập Đợt đăng ký, bốc thăm & ban hành QĐ → Đơn vị quản lý vận hành (TT QLN&GĐXD cho Căn hộ; UBND Phường/Xã địa bàn cho Nền đất) phê duyệt Hợp đồng & Bàn giao; loại bỏ hoàn toàn các bước thủ công/quy trình cũ gây rối và giúp người dùng theo dõi trực quan lộ trình hồ sơ cùng đầy đủ tệp đính kèm.
- **Nội dung thay đổi:**
  1. **Tự động hóa Tiến độ bố trí (`tiendo_id`) & theo dõi vòng đời trên DB (`can_ho`, `nen_dat`):**
     - Bổ sung các cột `da_chuyen_hd`, `chuyen_hd_at`, `chuyen_hd_by`, `qd_banhanh_px_id`, `qd_banhanh_by`, `qd_banhanh_at`, `ban_giao_at`, `ban_giao_by` cho cả `can_ho` và `nen_dat` (và đồng bộ dữ liệu hiện có với `tiendo_id IN (2, 3)`).
     - Ẩn trường chọn `tiendo_id` trên form Căn hộ và Nền đất (thay bằng nhãn trạng thái chỉ đọc); mặc định `tiendo_id = 1` (*Chưa bố trí*) khi tạo mới.
     - Tự động đưa về `tiendo_id = 3` (*Đã có QĐ bố trí TĐC*) và gửi thông báo chuông tới đơn vị quản lý hợp đồng nếu Phường/Xã cập nhật bổ sung QĐ bố trí.
  2. **Thiết kế lại Bước 3 Đợt đăng ký — Bốc thăm & Ban hành QĐ (`quanly/dot-dangky/select-boctham`):**
     - Trên mỗi dòng Căn hộ / Nền đất bố trí 2 nút thao tác rõ ràng: **Bốc thăm** (mở modal cập nhật Trạng thái pháp lý, Tình trạng vật lý [với Căn hộ], cụm *Chủ hộ & Ủy quyền*, và tải lên nhiều tệp minh chứng bốc thăm → tự động đánh dấu đã bốc thăm) và **Ban hành QĐ** (mở modal cập nhật `ma_qd_botri`, `da_boithuong_id`, bảng QĐ bố trí cùng 2 nút **Lưu nháp** và **Lưu và chuyển HS**).
     - Khi bấm **Lưu và chuyển HS**, hệ thống tự chuyển tiến độ sang `3` (*Đã có QĐ bố trí TĐC*), lưu `da_chuyen_hd = true`, ghi nhận Phường ban hành QĐ (`qd_banhanh_px_id`), chuyển hồ sơ sang `quanlynha/hop-dong` và gửi thông báo tới TT QLN&GĐXD (Căn hộ) hoặc UBND Phường/Xã tọa lạc Nền đất.
  3. **Tách quyền RBAC & Xây dựng lại `quanlynha/hop-dong` (Phân luồng Hợp đồng & Bàn giao):**
     - Tách quyền trong `PermissionCatalog.php` thành `hop_dong_canho` và `hop_dong_nendat`, đồng bộ đầy đủ xuống 242 `auth_action` và các `auth_group` đang hoạt động (nhóm *Quản lý căn hộ* chỉ thấy/xử lý tab Căn hộ; nhóm *Phường, Xã* & *Quản lý nền đất* chỉ thấy/xử lý tab Nền đất; *Sở Xây dựng* & *Quản trị* thấy cả hai tab).
     - Loại bỏ toàn bộ truy vấn/bảng `ResettlementProcess` cũ trên `quanlynha/hop-dong`; mỗi dòng có nút thao tác mở modal hiển thị đầy đủ trường cụm **Hợp đồng & Bàn giao** + upload nhiều tệp hợp đồng (`HOP_DONG_FILE`) cùng 2 nút **Chưa bàn giao** (`tiendo_id = 3`) và **Bàn giao** (`tiendo_id = 2` — *Đã bàn giao cho người dân*), đồng thời gửi thông báo ngược về Phường/Xã ban hành QĐ.
  4. **Siết chặt chức năng "Đánh dấu QĐ bố trí không sử dụng nữa":**
     - Chỉ cho phép thao tác khi hồ sơ đang ở `tiendo_id = 3` và chỉ Phường/Xã đã ban hành QĐ đó (`qd_banhanh_px_id`, fallback phạm vi phường với dữ liệu cũ) hoặc Admin/Sở XD mới được phép bấm.
     - Tự động gửi thông báo tới TT QLN&GĐXD (Căn hộ) hoặc đúng Phường/Xã tọa lạc Nền đất (`NotificationService::notifyWardUsers()`).
  5. **Giao diện trực quan "Lộ trình xử lý hồ sơ" (5 chặng kèm tệp đính kèm):**
     - Tạo widget dùng chung `modules/quanly/views/common/_ho_so_timeline.php` trình bày 5 chặng tiến trình (*1. Khởi tạo quỹ → 2. Phân bổ Đợt ĐK → 3. Bốc thăm & Chủ hộ → 4. Ban hành QĐ bố trí → 5. Hợp đồng & Bàn giao*) với danh sách file đính kèm tải trực tiếp tại từng chặng.
     - Nhúng trực tiếp lên đầu trang chi tiết `can-ho/view`, `nen-dat/view` và gắn nút mở modal xem nhanh trên `select_boctham`, `quanlynha/hop-dong/index`, `phuongxa/quy-nha-dat/index`.
  6. **Thống nhất luồng `phuongxa/duan-dtc` ↔ `quanly/dot-dangky` & Đổi tên Menu:**
     - Chuyển hướng `phuongxa/duan-dtc/view` sang `/quanly/dot-dangky/view?from=phuongxa` và duy trì ngữ cảnh `from=phuongxa` qua mọi bước của Đợt đăng ký để nút *Quay lại* / Breadcrumb quay đúng về `/phuongxa/duan-dtc/index`.
     - Loại bỏ các nút nhập DS hộ dân, nút phê duyệt (`pheduyet`) trên `phuongxa/duan-dtc/_columns2.php` và bảng *Danh sách hồ sơ chờ phê duyệt* cũ trên `phuongxa/duan-dtc/index.php`; bổ sung nút shortcut *Bốc thăm & Ban hành QĐ*.
     - Đổi tên mục menu trong *Phường xã* từ **Quỹ Căn hộ & Nền đất quản lý** thành **Căn hộ và nền đất liên quan** (`views/layouts/topmenu/menulist.php` và `modules/phuongxa/views/quy-nha-dat/index.php`).

### Hạng mục 3 (03/12/2026): Đảm bảo toàn vẹn dữ liệu khi xóa Dự án ĐTC / Đợt đăng ký & Lọc bỏ dự án đã xóa (`status = 0`)
- **Mục tiêu nghiệp vụ:** Loại bỏ hoàn toàn tình trạng dự án/đợt đã xóa (`status = 0`) vẫn hiển thị trong bảng *Thông tin dự án lựa chọn & bố trí tái định cư* hoặc bộ lọc tìm kiếm; ngăn chặn phát sinh liên kết mồ côi giữa Dự án ĐTC → Đợt đăng ký → Căn hộ/Nền đất.
- **Nội dung thay đổi:**
  1. Bổ sung lọc `d.status = 1` và `da.status = 1` tại `_duan_selection_table.php` (cả `dot_canho`, `dot_nendat` và `resettlement_process`), `_ho_so_timeline.php`, `CanHoSearch.php` và `NenDatSearch.php`.
  2. Xây dựng hàm giao dịch `DotDangky::softDeleteWithCascade()`: trước khi xóa mềm đợt (`status = 0`), tự động gỡ toàn bộ bản ghi liên kết trong `dot_canho`, `dot_nendat`, `dot_hodan` và chỉ reset cờ bốc thăm cho các căn/nền chưa có QĐ/bàn giao (`tiendo_id = 1` hoặc rỗng) không còn thuộc đợt hoạt động nào khác.
  3. Cập nhật `DuanDtcController::actionDelete()` và `DotDangkyController::actionDelete()` sử dụng `softDeleteWithCascade()` trong transaction (xóa Dự án ĐTC sẽ lần lượt gỡ căn/nền khỏi từng đợt → xóa mềm các đợt liên quan → xóa mềm dự án) và hiển thị cảnh báo số lượng đợt/căn/nền ảnh hưởng trên modal xác nhận xóa (`duan-dtc/delete.php`, `dot-dangky/delete.php`).
  4. Chạy dọn dữ liệu mồ côi tồn đọng trong CSDL: xử lý **17** đợt đăng ký mồ côi, gỡ **1.117** liên kết `dot_canho` và **174** liên kết `dot_nendat` của các đợt/dự án đã xóa (đưa toàn bộ chỉ số mồ côi về `0`).

---

## Ghi chú (các chỉnh sửa nhỏ thực hiện ngày 01/12/2026 sau bản báo cáo Lần 11 — tùy chọn gộp vào Lần 12 nếu cần)
- Khóa hoàn toàn các nút gạt (`SwitchInput`) và widget nằm trong khu vực bị khóa (`fieldset[disabled]`) trên form cập nhật Căn hộ (`modules/quanly/views/can-ho/_form.php`) và Nền đất (`modules/quanly/views/nen-dat/_form.php`) khi đăng nhập tài khoản Phường/Xã.
- Nâng kích thước chữ/số hiển thị trên thiết bị di động cho 2 cụm KPI **Quản lý Chung cư / Căn hộ**, **Quản lý Khu TĐC / Nền đất** và thiết kế đồng nhất cụm **Nhu cầu Tái định cư** trên Dashboard (`views/site/index.php`).
