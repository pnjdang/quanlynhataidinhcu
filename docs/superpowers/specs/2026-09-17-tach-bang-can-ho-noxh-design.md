# Tài liệu thiết kế: Tách 953 căn hộ NOXH Vĩnh Lộc B sang bảng `can_ho_noxh`

Tài liệu mô tả thiết kế cho việc tạo bảng `can_ho_noxh` và di chuyển 953 căn hộ nhà ở xã hội
Vĩnh Lộc B từ bảng `can_ho` sang, phục vụ bàn giao quỹ nhà này cho đơn vị khác quản lý.

## 1. Mục tiêu và bối cảnh

953 căn hộ thuộc "Nhà ở xã hội Vĩnh Lộc B, xã Tân Vĩnh Lộc" được bàn giao cho một đơn vị khác
quản lý. Cần tách dữ liệu và (ở bước sau) tách phân quyền khỏi luồng quản lý nhà tái định cư.

Nguồn xác định tập 953 căn: `rawdata/DANH SÁCH 953 CĂN HỘ XÃ HỘI VĨNH LỘC B.xlsx`.
Đã đối chiếu và xác nhận **953/953 căn khớp** với `can_ho` theo cặp `khoi` + `sohieu_can`,
trong chung cư `id = 85` ("Khu DC Vĩnh Lộc B (30ha)"), 0 lệch diện tích, 0 căn đã gán người dân.

### Phạm vi
**Chỉ tầng CSDL.** Không tạo/sửa model, controller, view, menu hay phân quyền.

Hệ quả có chủ ý: sau khi chạy, 953 căn **không còn hiển thị trên bất kỳ màn hình nào** của hệ
thống hiện tại (toàn bộ `CanHo`, `CanHoSearch`, `CanHoController` và các view đều gắn cứng vào
bảng `can_ho`). Việc dựng màn hình quản lý cho đơn vị mới là một spec riêng, nên làm ngay sau.

## 2. Hiện trạng đã khảo sát

| Hạng mục | Số liệu |
|---|---|
| Tổng bản ghi `can_ho` | 7.337 |
| Bản ghi thuộc chung cư 85 | 1.939 (953 căn NOXH + 986 căn khác) |
| Số cột bảng `can_ho` | 87 |
| Cột có dữ liệu ở 953 căn | 23 — 64 cột còn lại rỗng hoàn toàn |
| ID của 953 căn | 4453 – 5931 |
| Giá trị hiện tại `can_ho_id_seq` | 8787 |
| Khoá ngoại đi ra từ `can_ho` | 8 |
| Trigger / check constraint | 0 |
| Index trên `can_ho` | chỉ có PK |

### 2.1. Ràng buộc chặn việc xoá
953 căn đang được tham chiếu bởi **3.812 dòng `dot_canho`**, trải trên 4 đợt đăng ký
(999121, 999125, 999164, 999177 — mỗi đợt chứa đủ cả 953 căn). Khoá ngoại
`dot_canho_canho_id_fkey` đặt `ON DELETE NO ACTION`, nên `DELETE` khỏi `can_ho` sẽ thất bại
cho tới khi xử lý xong các dòng này.

Đã xác minh 4 đợt này **chưa có dữ liệu nghiệp vụ thật**: `dot_hodan` = 0 dòng,
`resettlement_process` = 0 dòng. 3.812 dòng `dot_canho` chỉ là danh sách căn hộ đưa vào đợt
để chọn, chưa ai chọn căn nào. → **Quyết định: xoá hết 3.812 dòng.** 4 đợt vẫn tồn tại, chỉ
bớt 953 căn khỏi rổ.

### 2.2. Không tồn tại quy tắc lọc
Không có điều kiện SQL nào tách sạch được 953 căn khỏi 986 căn còn lại của chung cư 85.
Điều kiện gần nhất (`chungcu_id=85 AND ngay_tiepnhan='2023-04-21' AND tiendo_id=1`) quét
trúng 1.419 căn — dư 466.

→ **Migration phải nhúng danh sách 953 ID tường minh**, kèm chốt chặn kiểm tra trước khi ghi.

## 3. Thiết kế bảng `can_ho_noxh`

Bản sao cấu trúc 1:1 của `can_ho` (87 cột, cùng kiểu, cùng NOT NULL, cùng comment cột), tạo
bằng `CREATE TABLE can_ho_noxh (LIKE can_ho INCLUDING ALL)`.

Ba khác biệt có chủ ý so với bản sao thuần:

| Hạng mục | Quyết định | Lý do |
|---|---|---|
| Sequence | Tách riêng `can_ho_noxh_id_seq`, khởi đầu **8788** | `LIKE ... INCLUDING ALL` sao chép nguyên default `nextval('can_ho_id_seq')`, khiến hai bảng dùng chung sequence. Khởi đầu trên mốc hiện tại (8787) để ID không bao giờ đụng nhau giữa hai bảng. |
| Khoá ngoại | Dựng lại đủ **8 FK** | `LIKE` **không** sao chép khoá ngoại. Bỏ qua là mất toàn bộ ràng buộc tham chiếu. |
| Index | Thêm `UNIQUE (chungcu_id, khoi, sohieu_can)` | Chặn lớp lỗi trùng căn đã thực sự xảy ra trên `can_ho` (bản ghi `3.10` bị trùng ở khối A1-6 trong khi A1-4 thiếu). Đã xác nhận 953 căn không trùng nên index tạo được ngay. |

8 khoá ngoại cần dựng lại: `chungcu_id`→`chung_cu`, `nguoidan_id`→`ho_dan`,
`tinhtrangvatly_id`→`dm_tinhtrang_vatly`, `trangthaiphaply_id`→`dm_phaply`,
`trangthaisudung_id`→`dm_trangthaisudung`, `tiendo_id`→`dm_tiendobotri`,
`hinhthucbotri_id`→`dm_hinhthucbotri`, `dacbiet_id`→`dm_duan_dacbiet`.

**ID gốc được giữ nguyên** (4453–5931) để truy vết ngược về lịch sử `can_ho` và về file Excel.

## 4. Trình tự thực thi

Toàn bộ trong một transaction duy nhất (Yii tự bọc `safeUp()`).

1. **Chốt chặn** — 953 ID phải tồn tại đủ, đều thuộc `chungcu_id = 85`, và không căn nào có
   `nguoidan_id`. Sai lệch bất kỳ → ném exception, transaction tự rollback, không ghi gì.
2. `CREATE TABLE can_ho_noxh (LIKE can_ho INCLUDING ALL)`
3. Tách sequence riêng, đặt về 8788
4. Dựng lại 8 khoá ngoại
5. Thêm unique index `(chungcu_id, khoi, sohieu_can)`
6. `INSERT INTO can_ho_noxh SELECT * FROM can_ho WHERE id IN (...)` → kỳ vọng 953 dòng
7. `UPDATE can_ho_noxh SET trangthai_loai = 2` → 953 dòng
8. `DELETE FROM dot_canho WHERE canho_id IN (...)` → kỳ vọng 3.812 dòng
9. `DELETE FROM can_ho WHERE id IN (...)` → kỳ vọng 953 dòng
10. **Kiểm chứng trong cùng transaction** — `can_ho_noxh` = 953; `can_ho` giảm đúng 953;
    `dot_canho` giảm đúng 3.812; không còn dòng `dot_canho`/`resettlement_process` mồ côi.
    Lệch bất kỳ → ném exception để rollback.

Bước 7 đặt `trangthai_loai = 2` ("Nhà ở xã hội") vì cả 953 căn đang bị gắn sai là `0`
("Tái định cư") — sửa luôn nhân dịp này.

## 5. An toàn và đường lùi

- **Sao lưu trước khi chạy**: kết xuất 953 dòng `can_ho` và 3.812 dòng `dot_canho` ra file
  `.sql` (INSERT tường minh, giữ nguyên ID), đặt **ngoài repo**. Đây là lưới an toàn thay cho
  bảng backup, không làm bẩn schema.
- **`safeDown()`**: nạp ngược 953 dòng về `can_ho`, tái tạo 3.812 dòng `dot_canho`, rồi
  `DROP TABLE can_ho_noxh`.
- **Kiểm chứng độc lập sau khi chạy**: script đối chiếu `can_ho_noxh` với chính file Excel,
  kỳ vọng 953/953 khớp theo `khoi` + `sohieu_can` và 0 lệch diện tích.

## 6. Ngoài phạm vi

- Không đụng tới 986 căn còn lại của chung cư 85.
- Không sửa 4 đợt đăng ký (vẫn tồn tại, chỉ bớt 953 căn khỏi rổ).
- Không tạo model `CanHoNoxh`, controller, view, menu hay phân quyền — spec riêng.
- Không xoá 64 cột rỗng khỏi bảng mới — giữ để model kế thừa được và cắt sau khi đã rõ
  nghiệp vụ NOXH của đơn vị mới.
