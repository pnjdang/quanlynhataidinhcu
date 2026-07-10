# Thêm chung cư/khu TĐC ngoài gợi ý (step3) — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Cho phép phường xã tìm và chọn các chung cư/khu TĐC còn quỹ trống nằm ngoài danh sách gợi ý của bản đồ, ở bước "Chọn căn hộ/nền đất" của đợt đăng ký.

**Architecture:** Thuần front-end. Grid đã nạp sẵn TẤT CẢ chung cư/khu TĐC còn quỹ trống (truy vấn không lọc vị trí); "gợi ý" chỉ ẩn dòng bằng class `d-none` ở client. Ta thêm ô tìm kiếm + toggle "Hiện tất cả", gộp toàn bộ logic ẩn/hiện vào một hàm `applyRowVisibility()`, và sửa lỗi đếm tổng để tính cả dòng đã tick nhưng đang ẩn. Đường lưu (`save-select-ccktdc`) không đổi vì `CheckboxColumn` submit mọi checkbox đã tick bất kể `d-none`.

**Tech Stack:** Yii2, PHP, kartik GridView, jQuery, Leaflet (inline JS trong view).

## Global Constraints

- Chỉ sửa 1 file: `modules/quanly/views/dot-dangky/select_ccktdc.php`. Không đổi controller/model/DB/route.
- Chỉ áp dụng cho chung cư/khu TĐC còn quỹ trống (`count_trong > 0`) — đúng tập dữ liệu grid đang nạp.
- Không có JS test harness trong repo (không có `package.json`/jest; acceptance suite chưa cấu hình). Nghiệm thu bằng kiểm thử thủ công trên trình duyệt theo từng task.
- Giữ nguyên hành vi marker bản đồ, header "chọn tất cả", và nút Lưu.
- Text tiếng Việt giữ nguyên phong cách hiện có của file.

---

### Task 1: Thêm điều khiển giao diện (ô tìm kiếm + toggle) và dữ liệu hỗ trợ trên mỗi dòng

**Files:**
- Modify: `modules/quanly/views/dot-dangky/select_ccktdc.php`

**Interfaces:**
- Consumes: cấu trúc GridView hiện có (`rowOptions` đang set `data-id`, `data-count`, `data-type`; cột `ten`).
- Produces (các "mỏ neo" cho Task 2):
  - Input tìm kiếm: `#building-search`
  - Checkbox toggle: `#show-all-toggle`
  - Mỗi dòng `.building-row` có thêm attribute `data-search` = "tên + địa chỉ" (thô, JS sẽ chuẩn hoá khi so khớp).
  - Mỗi dòng có sẵn `<span class="badge ... badge-outside d-none">Ngoài gợi ý</span>` trong ô tên (ẩn mặc định).

- [ ] **Step 1: Thêm `data-search` vào `rowOptions`**

Trong `GridView::widget`, sửa `rowOptions` (hiện quanh dòng 76–83) thành:

```php
'rowOptions' => function($model) {
    return [
        'data-id' => $model['grid_id'],
        'data-count' => $model['count_trong'],
        'data-type' => $model['type'],
        'data-search' => trim(($model['ten'] ?? '') . ' ' . ($model['diachi'] ?? '')),
        'class' => 'building-row'
    ];
},
```

- [ ] **Step 2: Thêm badge "Ngoài gợi ý" (ẩn sẵn) vào cột tên**

Sửa `value` của cột `ten` (hiện quanh dòng 100–102) thành:

```php
'value' => function($model) {
    return "<strong>{$model['ten']}</strong> <span class='badge bg-secondary ms-1 badge-outside d-none'>Ngoài gợi ý</span><br><small class='text-muted'>{$model['diachi']}</small>";
}
```

- [ ] **Step 3: Thêm toolbar (ô tìm kiếm + toggle) ngay trên grid**

Chèn khối sau vào **ngay trước** `<div class="block-content p-0">` chứa GridView (tức sau 2 dòng `Html::hiddenInput(...)`, khoảng dòng 69):

```php
<div class="p-3 border-bottom bg-body-light d-flex flex-wrap align-items-center gap-3">
    <div class="input-group" style="max-width: 380px;">
        <span class="input-group-text"><i class="fa fa-search"></i></span>
        <input type="text" id="building-search" class="form-control" placeholder="Tìm chung cư/khu TĐC theo tên hoặc địa chỉ…" autocomplete="off">
    </div>
    <div class="form-check">
        <input type="checkbox" class="form-check-input" id="show-all-toggle">
        <label class="form-check-label" for="show-all-toggle">Hiện tất cả (bỏ lọc theo vị trí)</label>
    </div>
    <small class="text-muted ms-auto"><i class="fa fa-info-circle me-1"></i>Gõ tên để chọn chung cư/khu TĐC ngoài phạm vi gợi ý.</small>
</div>
```

- [ ] **Step 4: Thêm CSS cho dòng "ngoài gợi ý"**

Trong khối `<style>` cuối file (quanh dòng 342–346), thêm:

```css
.row-outside-suggest { box-shadow: inset 4px 0 0 #6c757d; }
```

- [ ] **Step 5: Kiểm thử thủ công**

Mở `quanly/dot-dangky` → chọn một đợt → vào bước "Chọn căn hộ/nền đất". Kiểm tra:
- Ô tìm kiếm và checkbox "Hiện tất cả" hiển thị phía trên grid.
- Badge "Ngoài gợi ý" CHƯA hiện ở bất kỳ dòng nào (đang `d-none`).
- Xem HTML (DevTools): mỗi `tr.building-row` có attribute `data-search` chứa tên + địa chỉ.
- Trang không lỗi JS ở console (hành vi lọc bản đồ hiện tại vẫn như cũ).

- [ ] **Step 6: Commit**

```bash
git add modules/quanly/views/dot-dangky/select_ccktdc.php
git commit -m "feat(dot-dangky): toolbar tìm kiếm + dữ liệu hỗ trợ chọn CCKTĐC ngoài gợi ý"
```

---

### Task 2: Gộp logic ẩn/hiện, nối tìm kiếm/toggle, và sửa đếm tổng

**Files:**
- Modify: `modules/quanly/views/dot-dangky/select_ccktdc.php` (khối JS trong `$js` `registerJs`)

**Interfaces:**
- Consumes (từ Task 1): `#building-search`, `#show-all-toggle`, `.building-row[data-search]`, `.badge-outside`, class `.row-outside-suggest`.
- Produces: hành vi hoàn chỉnh — tìm kiếm bỏ qua lọc bản đồ, "Hiện tất cả", dòng đã tick luôn hiển thị + gắn badge khi ngoài gợi ý, ô đếm tính đúng mọi dòng đã tick.

- [ ] **Step 1: Khai báo state + hàm chuẩn hoá + `applyRowVisibility()`**

Ngay sau dòng `var markers = [];` (đầu `$(document).ready`, quanh dòng 150), thêm:

> **Lưu ý (heredoc):** Khối JS nằm trong PHP heredoc `<<<JS ... JS;` nên PHP sẽ nội suy mọi token `$tên` hợp lệ. Tuyệt đối KHÔNG đặt biến JS dạng `$row` (sẽ bị PHP thay bằng rỗng, hỏng cả script). Dùng tên thường `row`. jQuery `$(...)` an toàn vì `$(` không phải biến PHP hợp lệ.

```javascript
    var searchTerm = '';
    var showAll = false;
    var mapFilterActive = false;
    var filteredIds = [];

    function normalize(s) {
        return (s || '').toString().toLowerCase()
            .normalize('NFD').replace(/[̀-ͯ]/g, '')
            .replace(/đ/g, 'd');
    }

    function applyRowVisibility() {
        var q = normalize(searchTerm);
        $('.building-row').each(function() {
            var row = $(this);
            var id = row.attr('data-id');
            var isChecked = row.find('.kv-row-checkbox').is(':checked');
            var visible;
            if (isChecked) {
                visible = true;
            } else if (q !== '') {
                visible = normalize(row.attr('data-search')).indexOf(q) !== -1;
            } else if (showAll) {
                visible = true;
            } else if (mapFilterActive) {
                visible = filteredIds.indexOf(id) !== -1;
            } else {
                visible = true;
            }
            row.toggleClass('d-none', !visible);

            var outside = isChecked && mapFilterActive && filteredIds.indexOf(id) === -1;
            row.toggleClass('row-outside-suggest', outside);
            row.find('.badge-outside').toggleClass('d-none', !outside);
        });
    }
```

- [ ] **Step 2: Rewire `filterData()` để dùng state + `applyRowVisibility()`**

Trong `filterData`, thay đoạn `success:` — cụ thể thay 4 dòng đầu trong nhánh `if (response.success)` (hiện quanh dòng 242–247):

```javascript
                    var ids = response.ids;
                    $('.building-row').addClass('d-none');
                    ids.forEach(function(id) {
                        $('.building-row[data-id="' + id + '"]').removeClass('d-none');
                    });
```

bằng:

```javascript
                    var ids = response.ids;
                    filteredIds = ids;
                    mapFilterActive = true;
                    applyRowVisibility();
```

(Giữ nguyên phần tô sáng marker, `#filter-status`, `#filtered-count`, `updateTotalTrong()` ngay sau đó.)

- [ ] **Step 3: Rewire `resetFilter()`**

Thay thân hàm `resetFilter` (quanh dòng 279–293) bằng:

```javascript
    function resetFilter() {
        drawnItems.clearLayers();
        currentMarker = null;
        mapFilterActive = false;
        filteredIds = [];
        applyRowVisibility();
        $('#filter-status').addClass('d-none');
        $('#save-lat, #save-lng').val('');

        // Khôi phục marker trên bản đồ
        markers.forEach(function(m) {
            m.marker.setStyle({opacity: 1, fillOpacity: 0.8, weight: 2, color: '#fff', fillColor: m.originalColor});
            m.marker.setRadius(8);
        });

        updateTotalTrong();
    }
```

- [ ] **Step 4: Sửa `updateTotalTrong()` để đếm mọi dòng đã tick**

Thay selector đầu hàm (dòng 299):

```javascript
        $('.building-row:not(.d-none) .kv-row-checkbox:checked').each(function() {
```

bằng:

```javascript
        $('.building-row .kv-row-checkbox:checked').each(function() {
```

- [ ] **Step 5: Cập nhật handler `change` để chạy lại visibility**

Thay handler `change` (quanh dòng 316–318):

```javascript
    $(document).on('change', '.kv-row-checkbox, .select-on-check-all', function() {
        updateTotalTrong();
    });
```

bằng:

```javascript
    $(document).on('change', '.kv-row-checkbox, .select-on-check-all', function() {
        applyRowVisibility();
        updateTotalTrong();
    });
```

- [ ] **Step 6: Nối handler cho ô tìm kiếm + toggle "Hiện tất cả"**

Ngay trước dòng comment `// Khôi phục marker nếu đã lưu` (quanh dòng 320), thêm:

```javascript
    $('#building-search').on('input', function() {
        searchTerm = $(this).val();
        applyRowVisibility();
    });

    $('#show-all-toggle').on('change', function() {
        showAll = $(this).is(':checked');
        applyRowVisibility();
    });
```

- [ ] **Step 7: Đảm bảo áp visibility lần đầu**

Ở khối khởi tạo cuối (`// Khởi tạo ban đầu`, quanh dòng 335), thêm `applyRowVisibility();` ngay trước `updateTotalTrong();`:

```javascript
    // Khởi tạo ban đầu
    applyRowVisibility();
    updateTotalTrong();
    setTimeout(function(){ map.invalidateSize(); }, 300);
```

- [ ] **Step 8: Kiểm thử thủ công (nghiệm thu theo spec §6)**

1. Mở đợt có dự án tự lọc theo tâm dự án → grid chỉ hiện gợi ý gần.
2. Gõ tên một chung cư còn quỹ trống nằm XA dự án (đang bị ẩn) → dòng hiện ra → tick được.
3. Xoá ô tìm kiếm → dòng đã tick VẪN hiển thị, có badge "Ngoài gợi ý" và viền trái; ô đếm "Đã chọn/Căn hộ/Nền đất" cộng đúng số quỹ của nó.
4. Bật "Hiện tất cả" → thấy toàn bộ danh mục; tắt → quay lại gợi ý (dòng đã tick vẫn hiển thị).
5. Bấm "Lưu và Tiếp tục", rồi quay lại bước này → chung cư/khu TĐC thêm ngoài gợi ý vẫn được tick (đã lưu vào `dot_canho`/`dot_nendat`).
6. Di chuyển marker sang vị trí khác sau khi đã tick vài mục ngoài gợi ý → các mục đã tick không mất, số đếm không sai.
7. Console không có lỗi JS.

- [ ] **Step 9: Commit**

```bash
git add modules/quanly/views/dot-dangky/select_ccktdc.php
git commit -m "feat(dot-dangky): chọn CCKTĐC ngoài gợi ý + sửa đếm tổng dòng đã tick"
```

---

## Self-Review

**Spec coverage:**
- §3.1 ô tìm kiếm + toggle "Hiện tất cả" → Task 1 Step 3.
- §3.2 `applyRowVisibility()` với 5 quy tắc + `data-search` → Task 1 Step 1, Task 2 Step 1.
- §3.3 refactor `filterData`/`resetFilter` → Task 2 Steps 2–3.
- §3.4 sửa `updateTotalTrong` + rerun trên `change` → Task 2 Steps 4–5.
- §3.5 badge "Ngoài gợi ý" + viền → Task 1 Steps 2,4; Task 2 Step 1.
- §5 trường hợp biên → Task 2 Step 8 (kiểm thử 3,4,6).
- §6 nghiệm thu → Task 2 Step 8.

**Placeholder scan:** Không có TBD/TODO; mọi step có mã cụ thể.

**Type/tên nhất quán:** `searchTerm`, `showAll`, `mapFilterActive`, `filteredIds`, `applyRowVisibility()`, `normalize()`, `#building-search`, `#show-all-toggle`, `data-search`, `.badge-outside`, `.row-outside-suggest` — dùng thống nhất giữa Task 1 và Task 2.
