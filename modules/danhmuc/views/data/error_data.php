<?php

use yii\helpers\Html;

$requestedAction = Yii::$app->requestedAction;
$this->title = implode(' ', [$const['label'][$requestedAction->id]]);
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
    table {
        padding-top: 20px;
    }

    thead {
        background-color: #0665d0;
        color: white;
    }
</style>
<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title"><?= $this->title ?></h3>
    </div>
    <div class="block-content">
        <div class="row pb-3">
            <div class="col-lg-12">
                <table id="errorTable" class="table table-striped table-bordered">
                </table>
            </div>
        </div>
    </div>
    <div class="block-content">
        <div class="row pb-3">
            <div class="col-lg-12">
                <?= Html::a(
                    "<i class='fa fa-angle-left'></i> Quay lại",
                    "javascript:window.history.back()",
                    ['class' => 'btn btn-outline-secondary float-right']
                ) ?>
            </div>
        </div>
    </div>
</div>
<script type="module">
    $(document).ready(function() {
        const id = <?= $id ?>;
        var table = $('#errorTable').DataTable({
            data: <?= json_encode($model) ?>,
            dom: '<"top"fB>rt<"bottom"lip><"clear">',
            buttons: [{
                    extend: 'excelHtml5',
                    text: 'Xuất Excel',
                    className: 'btn btn-success',
                    title: 'Danh sách lỗi dữ liệu bị lỗi dữ liệu',
                    exportOptions: {
                        columns: [0, 1, 2]
                    }
                },
                {
                    text: '<i class="fa fa-trash"></i> Xóa tất cả',
                    className: 'btn btn-danger',
                    action: function(e, dt, node, config) {
                        if (confirm('Bạn có chắc chắn muốn xóa tất cả dữ liệu?')) {
                            $.ajax({
                                url: '<?= \yii\helpers\Url::to(['/danhmuc/data/delete-all']) ?>',
                                type: 'POST',
                                data: {
                                    id: id,
                                    _csrf: yii.getCsrfToken()
                                },
                                success: function(response) {
                                    if (response.success) {
                                        location.reload(); // no alert needed
                                    } else {
                                        alert('Xảy ra lỗi khi xóa dữ liệu.');
                                    }
                                },
                                error: function() {
                                    alert('Lỗi kết nối đến server.');
                                }
                            });
                        }
                    }
                },
                {
                    text: '<i class="fa fa-refresh"></i> Tải lại',
                    className: 'btn btn-primary',
                    action: function() {
                        location.reload();
                    }
                }
            ],
            pageLength: 20,
            lengthChange: false,
            pagingType: 'full_numbers',
            language: {
                paginate: {
                    first: 'Trang đầu',
                    last: 'Trang cuối',
                    previous: 'Trang trước',
                    next: 'Trang sau',
                },
                search: "Tìm kiếm",
                lengthMenu: "Hiển thị _MENU_ dòng mỗi trang",
                zeroRecords: "Các đối tượng bị lỗi dữ liệu đã bị xóa",
                info: "Hiển thị từ _START_ đến _END_ trong tổng số _TOTAL_ kết quả",
                infoEmpty: "Các đối tượng bị lỗi dữ liệu đã bị xóa",
                infoFiltered: "lọc từ _MAX_ phương tiện"
            },
            columns: [{
                    render: function(data, type, full, meta) {
                        return meta.row + 1;
                    },
                    title: 'STT'
                },
                {
                    data: 'data',
                    title: 'Dữ liệu'
                },
                {
                    data: 'error',
                    title: 'Lỗi'
                }
            ],
        });
    });
</script>