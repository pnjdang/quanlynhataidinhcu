
<?php
use kartik\form\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\assets\LeafletAsset;

LeafletAsset::register($this);


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\ChungCu */
/* @var $form yii\widgets\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = 'Tạo đợt đăng ký TĐC';
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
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
            bottom: 100px;
            right: 50px;
            background: #333;
            color: #fff;
            padding: 15px 25px;
            border-radius: 5px;
            display: none;
            z-index: 1000;
        }
    </style>

<div class="row">
    <div class="col-lg-12">
    

        <div class="block block-themed">
            <div class="block-header">
                <h5 class="mb-0"><?= $this->title ?></h5>
            </div>
            <div class="block-content">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tên đợt</label>
                        <?= Html::textInput('ten_dot', 'Đợt 1 - Giải tỏa dự án Đường Vành Đai 3', ['class' => 'form-control']) ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Thời hạn người dân đăng ký</label>
                        <?= Html::input('date', 'han_dang_ky', '', ['class' => 'form-control']) ?>
                    </div>
                    <div class="col-md-12 mt-3">
                        <label class="form-label">Tài liệu đính kèm</label>
                        <?= Html::fileInput('tai_lieu[]', null, ['class' => 'form-control', 'multiple' => true]) ?>
                    </div>
                </div>

                <hr>

                <div class="block block-themed">
                    <div class="block-header">
                        <h6 class="mb-0">Danh sách Hộ dân</h6>
                        <div class="block-options">
                            <input type="file" id="file-excel" class="form-control form-control-sm d-inline-block" style="width: 250px;" accept=".xlsx, .xls">
                            <button type="button" id="btn-upload" class="btn btn-sm btn-success"><i class="fa fa-upload"></i> Tải lên</button>
                            <button type="button" class="btn btn-sm btn-warning"><i class="fa fa-file-excel"></i> File mẫu</button>
                        </div>
                    </div>
                    <div class="block-content p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-vcenter" style="font-size: 13px;">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center">MHS</th>
                                        <th rowspan="2" class="text-center">Họ và tên</th>
                                        <th rowspan="2" class="text-center">CCCD</th>
                                        <th rowspan="2" class="text-center">Địa chỉ thường trú</th>
                                        <th colspan="4" class="text-center">Hiện trạng giải tỏa</th>
                                        <th colspan="6" class="text-center">Về đất</th>
                                        <th colspan="4" class="text-center">Về xây dựng</th>
                                        <th rowspan="2" class="text-center">Tổng giá trị BT, HT</th>
                                        <th rowspan="2" class="text-center">Loại</th>
                                        <th colspan="1" class="text-center">TĐC</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Địa chỉ</th>
                                        <th class="text-center">Giải tỏa (TB1/MPKĐCPXD2)</th>
                                        <th class="text-center">Vị trí</th>
                                        <th class="text-center">V/A chu co gtri</th>
                                        <th class="text-center">Tổng DT thu hồi</th>
                                        <th class="text-center">DT đất ở</th>
                                        <th class="text-center">DT đất NN</th>
                                        <th class="text-center">DT đất khác</th>
                                        <th class="text-center">Giá trị BT, HT đất ở</th>
                                        <th class="text-center">Tổng giá trị BT, HT đất</th>
                                        <th class="text-center">Tổng DT xây dựng</th>
                                        <th class="text-center">DT nhà</th>
                                        <th class="text-center">DT CT khác</th>
                                        <th class="text-center">DT sân</th>
                                        <th class="text-center">Tiêu chuẩn TĐC (Được nhà nước)</th>
                                    </tr>
                                </thead>
                                <tbody id="table-body" style="display: none;">
                                    <tr>
                                        <td>3/CL</td>
                                        <td>Võ Thành Chung - Nguyễn Thị Lang</td>
                                        <td>079 067 037 839 - 079 170 029 419</td>
                                        <td>1001/2/1 Nguyễn Thị Định, khu phố 3, phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1001/2/2 Nguyễn Thị Định, Khu phố 3 (thuộc một phần thửa số 50, tờ bản đồ số 18 theo tài liệu Bản đồ địa chính năm 2002), phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1</td>
                                        <td>4</td>
                                        <td>VT4 NTĐ (từ cầu GOT1 - VCC)</td>
                                        <td>62.5</td>
                                        <td>62.5</td>
                                        <td>0</td>
                                        <td></td>
                                        <td>2650187500</td>
                                        <td>2650187500</td>
                                        <td></td>
                                        <td>46.199999999999996</td>
                                        <td></td>
                                        <td>16.3</td>
                                        <td>5279607236</td>
                                        <td>1</td>
                                        <td>ĐĐKTĐC or NT</td>
                                    </tr>
                                    <tr>
                                        <td>5/CL</td>
                                        <td>Nguyễn Thị Giàu</td>
                                        <td>079 163 026 171</td>
                                        <td>909 Nguyễn Thị Định, Khu phố 3, phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>909 (số cũ 69A) Nguyễn Thị Định, Khu phố 3 (thuộc một phần thửa số 41, tờ bản đồ số 18 theo tài liệu Bản đồ địa chính năm 2002), phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1</td>
                                        <td>1</td>
                                        <td>VT1 NTĐ (từ cầu GOT1 - VCC)</td>
                                        <td>214</td>
                                        <td>208.5</td>
                                        <td>5.5</td>
                                        <td>0</td>
                                        <td>17052381000</td>
                                        <td>17098845000</td>
                                        <td></td>
                                        <td>119.39999999999999</td>
                                        <td></td>
                                        <td>94.6</td>
                                        <td>17370383525</td>
                                        <td>1</td>
                                        <td>ĐĐKTĐC or NT</td>
                                    </tr>
                                    <tr>
                                        <td>7/CL</td>
                                        <td>Nguyễn Thị Tòng (Là chủ sử dụng, sở hữu và thừa kế của ông Nguyễn Văn Lớn đã chết). </td>
                                        <td>021 418 936-023103516</td>
                                        <td>1001 Nguyễn Thị Định, Khu phố 3, phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1001 Nguyễn Thị Định, Khu phố 3 (thuộc một phần thửa số 32, 41, tờ bản đồ số 18 theo tài liệu Bản đồ địa chính đo năm 2002), phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1</td>
                                        <td>1</td>
                                        <td>VT1 NTĐ (từ cầu GOT1 - VCC)</td>
                                        <td>412</td>
                                        <td>216.6</td>
                                        <td>195.4</td>
                                        <td></td>
                                        <td>17714847600</td>
                                        <td>19365586800</td>
                                        <td></td>
                                        <td>253.49999999999997</td>
                                        <td></td>
                                        <td>158.5</td>
                                        <td>19845985805</td>
                                        <td>1</td>
                                        <td>ĐĐKTĐC or NT </td>
                                    </tr>
                                    <tr>
                                        <td>12/CL</td>
                                        <td>Bùi Văn Xiềng - Nguyễn Thị Biết</td>
                                        <td>079 047 004 943 -079 149 010 534</td>
                                        <td>1001/2/3 Nguyễn Thị Định, khu phố 3, phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1001/2/3 Nguyễn Thị Định, Khu phố 3 (thuộc một phần thửa số 45, 49, tờ bản đồ số 19 (theo tài liệu Bản đồ địa chính đo năm 2002), phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1</td>
                                        <td>4</td>
                                        <td>VT4 NTĐ (từ cầu GOT1 - VCC)</td>
                                        <td>117.5</td>
                                        <td>117.5</td>
                                        <td>0</td>
                                        <td></td>
                                        <td>4982352500</td>
                                        <td>4982352500</td>
                                        <td></td>
                                        <td>567.5</td>
                                        <td></td>
                                        <td>55.5</td>
                                        <td>5279607236</td>
                                        <td>1</td>
                                        <td>ĐĐKTĐC or NT</td>
                                    </tr>
                                    <tr>
                                        <td>25/CL</td>
                                        <td>Lê Văn Bò - Nguyễn Thị Thơ</td>
                                        <td>079 058 025 323 (023584749) - 079 163 029 451 (021418234)</td>
                                        <td>1051 Nguyễn Thị Định, Khu phố 3, phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1051 Nguyễn Thị Định, Khu phố 3 (thuộc một phần thửa 34, 39, tờ bản đồ số 19 theo tài liệu Bản đồ địa chính đo năm 2003), phường Cát Lái, thành phố Thủ Đức</td>
                                        <td>1</td>
                                        <td>1</td>
                                        <td>VT1 NTĐ (từ VCC - phà CL)</td>
                                        <td>186.6</td>
                                        <td>164</td>
                                        <td>0</td>
                                        <td>22.6</td>
                                        <td>13412904000</td>
                                        <td>13412904000</td>
                                        <td></td>
                                        <td>153.29999999999998</td>
                                        <td></td>
                                        <td>33.300000000000004</td>
                                        <td>13630291906</td>
                                        <td>1</td>
                                        <td>ĐĐKTĐC or NT</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <button class="btn btn-success float-start" onclick="sendNotifications()">
                        <i class='fa fa-save'></i> Nhập danh sách người dân vào hệ thống
                    </button>
                        <?= Html::a(
                            "<i class='fa fa-angle-left'></i> Quay lại",
                            "javascript:window.history.back()",
                            ['class' => 'btn btn-outline-secondary float-end']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    
    </div>
</div>

<div id="notification">Thông báo hệ thống</div>

    <script>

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
                showToast("Lưu thành công! Đang chuyển hướng...", 'success');
                setTimeout(() => {
                    window.location.href = '<?= Url::to(['/phuongxa/duan']) ?>';
                }, 1000);
            }, 3000);
        }
    
    document.getElementById('btn-upload').addEventListener('click', function() {
        var fileInput = document.getElementById('file-excel');
        if (fileInput.files.length === 0) {
            alert('Vui lòng chọn file Excel để tải lên!');
            return;
        }
        
        // Giả lập loading
        var btn = this;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang xử lý...';
        setTimeout(function() {
            document.getElementById('table-body').style.display = 'table-row-group';
            btn.innerHTML = '<i class="fa fa-upload"></i> Tải lên';
        }, 1000);
    });
</script>
