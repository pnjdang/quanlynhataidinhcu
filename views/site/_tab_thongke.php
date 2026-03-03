<div  id="thongke-data" class="sub-tab-content block block-rounded">
    <div class="block-content tab-content pb-3">
        <h4>📊 Báo cáo & Thống kê</h4>

        <div class="row py-3">
            <div class="col-xl-9 col-md-9 col-sm-12 d-flex align-items-center">
                <select class="form-select me-2" style="width: auto;">
                    <option value="2025">Năm 2025</option>
                    <option value="2024">Năm 2024</option>
                    <option value="2023">Năm 2023</option>
                </select>
                <button class="btn-action m-0"><i class="fa fa-search"></i> Tìm</button>
            </div>

            <div class="col-xl-3 col-md-3 col-sm-12 text-right">
                <button class="btn-action"><i class="fa fa-download"></i> Export Excel</button>
                <button class="btn-action"><i class="fa fa-envelope"></i> Gửi Email</button>
            </div>
        </div>
        <div class="mb-4">
            <h5 class="mb-3">📑 Các báo cáo bắt buộc</h5>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px;">
                <!-- Report 1 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-tasks"></i></div>
                    <div class="report-title">Báo cáo tiến độ TĐC theo dự án / phường</div>
                </a>
                <!-- Report 2 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-home"></i></div>
                    <div class="report-title">Báo cáo tình hình sử dụng quỹ nhà đất công</div>
                </a>
                <!-- Report 3 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-comments"></i></div>
                    <div class="report-title">Báo cáo tình hình khiếu nại, kiến nghị của dân</div>
                </a>
                <!-- Report 4 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-check-circle"></i></div>
                    <div class="report-title">Báo cáo tỷ lệ hoàn thành bồi thường – TĐC – bàn giao đất</div>
                </a>
                <!-- Report 5 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-dollar-sign"></i></div>
                    <div class="report-title">Báo cáo thống kê tài chính (bồi thường – thu chi – giá trị tài sản)</div>
                </a>
            </div>
        </div>

        <hr>

        <h5 class="mb-3 mt-4">Biểu đồ trực quan</h5>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
            <!-- Chart 1 -->
            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h5 style="margin: 0 0 15px 0;">Căn hộ còn trống theo tháng (2025)</h5>
                <div id="thongke-chart-1" class="chart-container"></div>
            </div>

            <!-- Chart 2 -->
            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h5 style="margin: 0 0 15px 0;">Tỷ lệ bố trí qua các năm</h5>
                <div id="thongke-chart-2" class="chart-container"></div>
            </div>

            <!-- Chart 3 -->
            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h5 style="margin: 0 0 15px 0;">Căn hộ TĐC theo địa bàn</h5>
                <div id="thongke-chart-3" class="chart-container"></div>
            </div>

            <!-- Chart 4 -->
            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h5 style="margin: 0 0 15px 0;">Tiến độ xử lý hồ sơ</h5>
                <div id="thongke-chart-4" class="chart-container"></div>
            </div>
        </div>
    </div>
</div>
