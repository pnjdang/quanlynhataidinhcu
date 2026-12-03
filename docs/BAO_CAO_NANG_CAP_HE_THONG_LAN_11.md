# BÁO CÁO KẾT QUẢ NÂNG CẤP, HOÀN THIỆN HỆ THỐNG QUẢN LÝ NHÀ VÀ ĐẤT TÁI ĐỊNH CƯ

---

## MỤC 1: CHUẨN HÓA PHÂN QUYỀN NHẬP LIỆU VÀ MỞ RỘNG PHẠM VI TRA CỨU

Hệ thống đã rà soát và chuẩn hóa lại toàn bộ phạm vi xem, thêm mới và cập nhật thông tin cho từng nhóm đơn vị tham gia công tác quản lý và bố trí tái định cư, đảm bảo mỗi đơn vị chỉ cập nhật đúng phần nghiệp vụ được phân công nhưng vẫn thuận tiện tra cứu thông tin phục vụ công tác bố trí:

| Vai trò / Đơn vị | Phạm vi tra cứu & sử dụng | Phạm vi được phép nhập liệu / cập nhật |
|---|---|---|
| **Chủ đầu tư** | Tra cứu thông tin quỹ nhà, nền đất phục vụ theo dõi nhu cầu dự án. | Nhập mới và cập nhật thông tin **Dự án có nhu cầu tái định cư** do đơn vị làm chủ đầu tư. |
| **UBND Phường/Xã quản lý địa bàn có dự án TĐC** | Được **xem danh sách và chi tiết Chung cư, Căn hộ, Khu TĐC và Nền đất trên toàn Thành phố** (không bị giới hạn trong phạm vi một phường/xã) để chủ động tìm kiếm, lựa chọn quỹ nhà/đất phù hợp cho dự án của địa phương. | Thực hiện trọn vẹn quy trình bố trí tái định cư (lập Đợt đăng ký, chọn hộ dân, chọn quỹ nhà/đất, bốc thăm, phê duyệt quy trình) và trực tiếp cập nhật mục **Quyết định bố trí** (bao gồm Quyết định bố trí ban đầu và Quyết định bố trí điều chỉnh) cho Căn hộ/Nền đất đã bố trí. |
| **Trung tâm Quản lý nhà và Giám định xây dựng (TT QLN&GĐXD)** | Tra cứu toàn diện thông tin quỹ nhà, chung cư, nền đất và các đợt bố trí. | Chỉ quản lý và cập nhật **thông tin Chung cư và Căn hộ** (thông tin cơ bản, tình trạng kỹ thuật, pháp lý, hiện trạng tiếp nhận, tiến độ bố trí, hợp đồng, bàn giao và chủ hộ). Hệ thống **khóa không cho chỉnh sửa** phần Quyết định bố trí (do UBND Phường/Xã nhập) và không cho chỉnh sửa thông tin Nền đất. |
| **UBND Phường/Xã quản lý quỹ nền đất** | Xem quỹ nền đất và căn hộ toàn Thành phố phục vụ đối chiếu. | Chỉ được thêm mới, chỉnh sửa thông tin cơ bản, hiện trạng tiếp nhận, tiến độ bố trí và hợp đồng đối với **các Nền đất thuộc địa bàn Phường/Xã của mình**. Với Nền đất thuộc địa bàn Phường/Xã khác, chỉ được phép cập nhật mục **Quyết định bố trí** khi địa phương mình sử dụng nền đất đó để bố trí cho hộ dân của dự án. |

**Cơ chế bảo vệ dữ liệu đồng bộ:**
Trên màn hình cập nhật Căn hộ và Nền đất, các nhóm thông tin không thuộc thẩm quyền của tài khoản đang đăng nhập sẽ được khóa lại để tránh nhập nhầm lẫn; đồng thời hệ thống hiển thị ghi chú hướng dẫn rõ phần nội dung nào đơn vị đang được phép cập nhật.

---

## MỤC 2: NÂNG CẤP GIAO DIỆN TỔNG QUAN (DASHBOARD)

### 1. Sắp xếp lại bảng số liệu tổng quan theo mô hình 2 hàng – 4 ô đối chiếu
Đối với cả hai khối **Quản lý Chung cư / Căn hộ** và **Quản lý Khu TĐC / Nền đất**, giao diện trang chủ được tổ chức lại gọn gàng, trực quan gồm **2 hàng x 4 ô** (bỏ ô *"Đang tiếp nhận"* cũ):

- **Hàng 1 (tông màu vàng ấm — Phản ánh tổng quan toàn quỹ):**
  1. **Tổng số Chung cư / Khu TĐC**
  2. **Tổng số Căn hộ / Nền đất** (kèm chỉ số phụ *Đã đưa vào phương án bồi thường*, tạm thời là `0`)
  3. **TT QLN&GĐXD đã nhận / chưa nhận** (với Căn hộ) và **UBND P-X đã nhận / chưa nhận** (với Nền đất)
  4. **Đã bàn giao cho người dân** (với Căn hộ kèm chỉ số phụ số căn *Tạm cư*)

- **Hàng 2 (tông màu xanh dương — Tính thống nhất trên tập Tổng Căn hộ/Nền đất trống):**
  1. **Tổng số Căn hộ trống / Nền đất trống** (bao gồm quỹ Chưa bố trí và Đã có Quyết định bố trí nhưng chưa bàn giao)
  2. **UBND P-X đã chọn / chưa chọn** (tính trên tập Căn hộ/Nền đất trống)
  3. **Đã bốc thăm / Chưa bốc thăm** (tính trên tập Căn hộ/Nền đất trống)
  4. **Đã ban hành QĐ bố trí / Chưa ban hành QĐ bố trí** (tính trên tập Căn hộ/Nền đất trống)

Tất cả các ô số liệu trên đều hỗ trợ bấm trực tiếp để mở danh sách chi tiết tương ứng phục vụ tra cứu và xuất báo cáo.

### 2. Giải pháp quản lý chỉ tiêu "Đã nhận / Chưa nhận"
Hệ thống áp dụng phương án **kết hợp giữa Trạng thái tiếp nhận và Ngày tiếp nhận**:
- Khi đơn vị quản lý nhập **Ngày tiếp nhận**, hệ thống **tự động bật trạng thái Đã nhận**.
- Trường hợp đơn vị đã tiếp nhận thực tế nhưng chưa cập nhật kịp ngày tháng chính xác trên văn bản, cán bộ vẫn có thể bật trực tiếp trạng thái **"Đã nhận"** mà không bị vướng bắt buộc nhập ngày.
- Đối với dữ liệu hiện hữu, các căn hộ/nền đất đã có ngày tiếp nhận hoặc đã bàn giao cho người dân đều đã được hệ thống tự động ghi nhận sang nhóm **Đã nhận** để đảm bảo số liệu thống kê chính xác ngay lập tức.

### 3. Nguyên tắc xử lý các nền đất chưa phân loại tiến độ
Hệ thống tiếp tục **loại trừ các nền đất chưa được cập nhật Tiến độ bố trí** khỏi tổng số liệu thống kê trên trang chủ, danh sách mặc định và danh sách lọc chọn trong Đợt đăng ký. Đồng thời, trên trang danh sách Nền đất có cảnh báo và nút lọc nhanh để UBND Phường/Xã rà soát, tự cập nhật lại tiến độ cho các nền đất này trước khi đưa vào sử dụng và tính toán chính thức.

---

## MỤC 3: CHỨC NĂNG ĐÁNH DẤU "ĐÃ CÓ QUYẾT ĐỊNH BỐ TRÍ TĐC NHƯNG KHÔNG SỬ DỤNG NỮA"

Nhằm xử lý các trường hợp căn hộ hoặc nền đất đã ban hành Quyết định bố trí tái định cư cho dự án nhưng hộ dân/dự án không sử dụng nữa và cần hoàn trả lại quỹ trống để dự án khác lựa chọn, hệ thống bổ sung quy trình phối hợp 4 bước như sau:

1. **Bước 1 — UBND Phường/Xã đánh dấu và đính kèm văn bản:**
   Tại màn hình chi tiết Căn hộ hoặc Nền đất đang ở trạng thái *"Đã có quyết định bố trí tái định cư"*, UBND Phường/Xã bấm nút **"Đánh dấu QĐ bố trí không sử dụng nữa"**, nhập Số Quyết định/Văn bản hủy bố trí, ngày ban hành, lý do và **bắt buộc đính kèm tệp văn bản/Quyết định** làm cơ sở pháp lý. (Trong lúc chờ xác nhận hoàn trả, tiến độ gốc trên các báo cáo thống kê hiện hành vẫn được giữ nguyên để không làm sai lệch số liệu.)
2. **Bước 2 — Hệ thống tự động gửi thông báo:**
   Ngay sau khi UBND Phường/Xã xác nhận, chuông thông báo trên thanh tiêu đề của hệ thống sẽ tự động gửi thông báo trực tiếp đến **TT QLN&GĐXD** (đối với Căn hộ) hoặc **UBND Phường/Xã quản lý địa bàn nền đất** (đối với Nền đất) kèm đường dẫn mở thẳng đến hồ sơ cần xử lý.
3. **Bước 3 — Đơn vị quản lý xác nhận chuyển về "Chưa bố trí":**
   TT QLN&GĐXD (hoặc UBND P-X địa bàn đối với nền đất) kiểm tra văn bản đính kèm trên hồ sơ và bấm nút **"Xác nhận chuyển về Chưa bố trí"**.
4. **Bước 4 — Hệ thống tự động giải phóng quỹ cho Đợt đăng ký mới:**
   Khi được xác nhận hoàn trả, hệ thống đồng thời thực hiện 3 việc: chuyển tiến độ về **"Chưa bố trí"**, đặt lại tình trạng bốc thăm về **"Chưa bốc thăm"**, và **tự động gỡ liên kết khỏi Đợt đăng ký & danh sách bốc thăm cũ**. Nhờ đó, căn hộ/nền đất sẵn sàng xuất hiện trở lại ngay lập tức để các đợt đăng ký khác tìm kiếm và lựa chọn. Thông tin và tệp văn bản hủy trước đây vẫn được lưu vết tại hồ sơ để tiện đối chiếu về sau.

---

## MỤC 4: BIỂU ĐỒ NHIỆT (HEATMAP) NHU CẦU TÁI ĐỊNH CƯ THEO 168 PHƯỜNG/XÃ

Ngay trên màn hình Tổng quan (Dashboard), hệ thống bổ sung **Bản đồ nhiệt phân bố nhu cầu tái định cư trên địa bàn 168 Phường/Xã của TP.HCM** với các tính năng:

- **Bộ lọc chuyển đổi linh hoạt giữa 3 chỉ tiêu:**
  1. **Nhu cầu TĐC từ Đợt đăng ký:** Tổng hợp số lượng nhu cầu căn hộ và nền đất từ các Đợt đăng ký tái định cư trên từng Phường/Xã.
  2. **Số hộ ảnh hưởng (Dự án đầu tư công):** Tổng số hộ dân bị ảnh hưởng từ các Dự án có nhu cầu tái định cư phân bố theo địa bàn Phường/Xã.
  3. **Số dự án có nhu cầu TĐC:** Số lượng dự án đầu tư công phát sinh nhu cầu tái định cư tại mỗi Phường/Xã.
- **Trực quan hóa theo thang màu cường độ:** Các Phường/Xã có nhu cầu càng cao sẽ hiển thị dải màu càng đậm (từ xám nhạt → vàng → cam → đỏ đậm), cho phép phóng to/thu nhỏ, di chuyển bản đồ và di chuột để xem chi tiết số lượng căn hộ, nền đất, số đợt hoặc số dự án của từng địa bàn.
- **Bảng xếp hạng Top 10 Cao nhất / Thấp nhất:** Hiển thị tổng hợp nhanh toàn Thành phố, số Phường/Xã đã phát sinh nhu cầu và cho phép bấm trực tiếp vào tên Phường/Xã trên bảng xếp hạng để định vị ngay trên bản đồ.

---

## MỤC 5: NÂNG CẤP MỤC QUYẾT ĐỊNH BỐ TRÍ ĐIỀU CHỈNH DẠNG BẢNG

Tại mục **Quyết định bố trí** trên màn hình cập nhật và xem chi tiết Căn hộ/Nền đất:
- Cụm thông tin **Quyết định bố trí ban đầu** (Số Quyết định, Ngày ban hành, Ủy ban/Nơi ban hành) vẫn được giữ nguyên bố cục hiện tại để người dùng dễ đối chiếu hồ sơ gốc.
- Phần **Quyết định bố trí điều chỉnh** được nâng cấp từ dạng ô nhập đơn thành **Bảng theo dõi nhiều dòng** (tương tự bảng theo dõi diễn biến), cho phép một căn hộ hoặc nền đất lưu trữ đầy đủ lịch sử qua nhiều lần điều chỉnh Quyết định.
- Mỗi dòng gồm: **STT, Số QĐ điều chỉnh, Ngày ban hành, Nơi ban hành, Ghi chú** cùng các nút thao tác trực quan **Chỉnh sửa**, **Xóa** trên từng dòng và nút **"+ Thêm một dòng"** ở cuối bảng.
- Toàn bộ dữ liệu Quyết định điều chỉnh đã nhập trước đây của các Căn hộ và Nền đất đều đã được chuyển đổi đầy đủ vào bảng mới để tiếp tục sử dụng liên tục, không bị thất thoát.

---

## PHẦN QUY CHẾ: THEO DÕI VÀ CẢNH BÁO TỰ ĐỘNG THEO THỜI HẠN

Hệ thống đã tích hợp cơ chế cấu hình tham số động và công cụ kiểm tra định kỳ hằng ngày phục vụ triển khai 3 nội dung Quy chế vận hành quỹ nhà/đất tái định cư:

1. **Quy chế 1 — Thời hạn giữ chỗ sau khi bốc thăm (mặc định 6 tháng):**
   Hệ thống tự động ghi nhận thời điểm Căn hộ/Nền đất chuyển sang trạng thái *"Đã bốc thăm"*. Định kỳ kiểm tra các trường hợp đã quá 6 tháng kể từ ngày bốc thăm mà chưa ban hành Quyết định bố trí tái định cư để tự động hoàn tác về *"Chưa bốc thăm"* và gửi thông báo trên chuông nhắc việc cho Sở Xây dựng, UBND Phường/Xã và đơn vị quản lý. (Số tháng có thể điều chỉnh linh hoạt trong màn hình Cấu hình hệ thống.)
2. **Quy chế 2 — Thời hạn tiếp nhận nhà/nền sau khi có Quyết định bố trí:**
   Hệ thống đã thiết kế sẵn tham số cấu hình số ngày giới hạn kể từ ngày ban hành Quyết định bố trí đến khi bàn giao cho người dân (hiện đang để ở trạng thái **chờ/tắt** để khi Sở Nông nghiệp & Môi trường chốt thời hạn chính thức thì Quản trị viên chỉ cần nhập số ngày và bật kích hoạt là hệ thống tự động vận hành mà không cần chỉnh sửa phần mềm).
3. **Quy chế 3 — Cơ chế hoàn trả khi đã có Quyết định bố trí nhưng không sử dụng nữa:**
   Được liên thông trực tiếp với quy trình tại **Mục 3** của báo cáo này, đảm bảo có văn bản đính kèm, thông báo hai chiều và tự động giải phóng quỹ nhà/đất về trạng thái *"Chưa bố trí"* ngay sau khi được đơn vị quản lý xác nhận.

---

## MỤC 6: CHỨC NĂNG QUẢN LÝ RIÊNG QUỸ CĂN HỘ VÀ NỀN ĐẤT THUỘC PHẠM VI PHƯỜNG/XÃ (TRONG VÀ NGOÀI ĐỊA BÀN)

### 6.1. Mục tiêu và phạm vi quản lý
Trên thực tế vận hành, mỗi UBND Phường/Xã không chỉ theo dõi quỹ căn hộ, nền đất tái định cư tọa lạc ngay trên địa bàn mình mà còn được Sở Xây dựng phân bổ thêm các căn hộ, nền đất nằm ở **ngoài địa bàn** thông qua các Đợt đăng ký tái định cư của dự án. Để cán bộ Phường/Xã không phải tìm kiếm rải rác trên danh sách chung toàn Thành phố, hệ thống đã bổ sung màn hình quản lý tập trung **Quỹ Căn hộ & Nền đất quản lý** ngay dưới nhóm menu **Phường xã**:

- **Gộp 2 tab trực quan trên cùng một màn hình:** Tab **Căn hộ** và tab **Nền đất** hiển thị kèm tổng số lượng căn/nền thuộc phạm vi quản lý của Phường/Xã.
- **Tự động tổng hợp đầy đủ 2 nguồn quỹ:** Bao gồm quỹ căn hộ/nền đất **trên địa bàn Phường/Xã** và quỹ căn hộ/nền đất **ngoài địa bàn** được phân công trong các Đợt đăng ký tái định cư đang hoạt động của Phường/Xã đó.
- **Hiển thị trực quan nguồn gốc & tiến độ:** Mỗi dòng dữ liệu gắn nhãn màu nổi bật (*Trên địa bàn*, *Trong Đợt ĐK*, *Đợt ĐK ngoài địa bàn*) kèm tên dự án/đợt đăng ký liên quan, trạng thái bố trí và thông tin Quyết định bố trí tái định cư.

### 6.2. Phân quyền thao tác theo từng nhóm quỹ
Hệ thống kiểm soát chặt chẽ quyền cập nhật và xóa dữ liệu của tài khoản Phường/Xã theo đúng phạm vi quản lý:

| Nhóm quỹ nhà/đất | Quỹ Căn hộ | Quỹ Nền đất |
|---|---|---|
| **Trên địa bàn Phường/Xã** | Xem chi tiết; cập nhật **Mục 3 (Quyết định bố trí & Quyết định điều chỉnh)** và đánh dấu *Quyết định không sử dụng nữa*. | Xem chi tiết; **thêm mới Nền đất** (tự động giới hạn các Khu hạ tầng kỹ thuật thuộc địa bàn phường); cập nhật đầy đủ thông tin, xác nhận hoàn trả; xóa (nếu được Quản trị viên cấp quyền xóa). |
| **Ngoài địa bàn (thuộc Đợt đăng ký của Phường/Xã)** | Xem chi tiết; cập nhật **Mục 3 (Quyết định bố trí & Quyết định điều chỉnh)** và đánh dấu *Quyết định không sử dụng nữa*. | Xem chi tiết; chỉ cập nhật **Quyết định bố trí** và đánh dấu *Quyết định không sử dụng nữa*. **Không được** sửa thông tin hạ tầng gốc và **không được xóa** nền đất thuộc địa bàn phường khác. |
| **Ngoài địa bàn (không thuộc Đợt đăng ký)** | Chỉ tra cứu qua danh sách toàn Thành phố (không chỉnh sửa). | Chỉ tra cứu qua danh sách toàn Thành phố (không chỉnh sửa). |

### 6.3. Hướng dẫn sử dụng nhanh (5 bước)
1. **Bước 1 — Mở màn hình quản lý:** Trên thanh menu chính, chọn mục **Phường xã** -> **Quỹ Căn hộ & Nền đất quản lý**. Tài khoản Phường/Xã sẽ tự động hiển thị đúng dữ liệu thuộc phạm vi địa bàn của mình; tài khoản Sở Xây dựng / Quản trị viên có thể chọn nhanh đơn vị cần xem tại ô **Xem theo P/X** ở góc trên bên phải (hỗ trợ gõ chữ để tìm nhanh tên Phường/Xã).
2. **Bước 2 — Chuyển đổi giữa Căn hộ và Nền đất:** Nhấn chọn tab **Căn hộ** hoặc tab **Nền đất** ở phía trên để theo dõi từng loại quỹ. Nút **Dự án & Đợt ĐK TĐC** và **Tra cứu quỹ căn hộ/nền đất toàn TP** được bố trí sẵn bên phải để chuyển nhanh khi cần đối chiếu.
3. **Bước 3 — Lọc nhanh bằng 4 thẻ thống kê tổng quan:** Nhấn trực tiếp vào một trong 4 thẻ thống kê (**Tổng trong phạm vi**, **Trên địa bàn Phường/Xã**, **Ngoài địa bàn (theo Đợt ĐK)**, **Đã có QĐ bố trí**) để lọc ngay danh sách tương ứng mà không cần thao tác nhiều bước.
4. **Bước 4 — Tra cứu chi tiết và theo dõi tổng số liệu:** Sử dụng thanh bộ lọc gồm các ô chọn **Nguồn quản lý**, **Đợt đăng ký / Dự án**, **Chung cư** (hoặc **Khu hạ tầng kỹ thuật**), **Tiến độ bố trí** (đều hỗ trợ **gõ chữ lọc nhanh danh mục**) kết hợp ô **Tìm nhanh** theo mã định danh, số căn/nền, số Quyết định hoặc tên chủ hộ. Dòng **Tổng cộng** hiển thị đồng thời ở **cả đầu bảng và cuối bảng** giúp cán bộ dễ dàng quan sát số lượng kết quả ngay khi lọc.
5. **Bước 5 — Thực hiện thao tác nghiệp vụ:**
   - Nhấn biểu tượng **Xem** (hình con mắt) hoặc **Cập nhật** (hình cây bút) tại cột **Thao tác** để xem hồ sơ hoặc cập nhật thông tin Quyết định bố trí tái định cư.
   - Riêng tại tab **Nền đất**, cán bộ Phường/Xã có thể nhấn nút xanh **+ Thêm mới Nền đất** ở góc trên bên phải để khai báo nhanh nền đất mới; danh sách Khu hạ tầng kỹ thuật trong biểu mẫu sẽ tự động giới hạn trong phạm vi địa bàn Phường/Xã đó.

### 6.4. Hình ảnh minh họa giao diện thực tế

![Hình 7: Giao diện quản lý Quỹ Căn hộ thuộc phạm vi Phường/Xã (trong và ngoài địa bàn)](images/hinh7_quy_nha_dat_canho.jpg)
*Hình 7: Giao diện tab **Căn hộ** thuộc màn hình Quỹ Căn hộ & Nền đất quản lý — hiển thị tổng hợp căn hộ trên địa bàn và căn hộ ngoài địa bàn theo Đợt đăng ký (ví dụ tại Phường Bình Thạnh).*

![Hình 8: Giao diện quản lý Quỹ Nền đất thuộc phạm vi Phường/Xã và nút Thêm mới Nền đất](images/hinh8_quy_nha_dat_nendat.jpg)
*Hình 8: Giao diện tab **Nền đất** thuộc màn hình Quỹ Căn hộ & Nền đất quản lý — hiển thị nút **+ Thêm mới Nền đất**, 4 thẻ thống kê lọc nhanh, bộ lọc gõ tìm danh mục và dòng Tổng cộng trên đầu bảng (ví dụ tại Phường Bình Lợi Trung).*

