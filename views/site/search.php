<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Kết quả tìm kiếm cho: "' . Html::encode($q) . '"';
$this->params['breadcrumbs'][] = ['label' => 'Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Tìm kiếm';
?>

<div class="block block-rounded mt-3">
    <div class="block-content block-content-full">
        <?= Html::beginForm(['site/search'], 'get', ['class' => 'mb-4']) ?>
        <div class="input-group input-group-lg">
            <?= Html::textInput('q', $q, [
                'class' => 'form-control',
                'placeholder' => 'Nhập từ khóa để tìm kiếm...'
            ]) ?>
            <?= Html::submitButton('<i class="fa fa-search"></i> Tìm kiếm', ['class' => 'btn btn-primary px-4']) ?>
        </div>
        <?= Html::endForm() ?>

        <?php if (empty($q)): ?>
            <div class="alert alert-info">Vui lòng nhập từ khóa để tra cứu dữ liệu.</div>
        <?php else: ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'summary' => '<div class="mb-3 text-muted">Đã tìm thấy <b>{totalCount}</b> kết quả phù hợp.</div>',
                'emptyText' => '<div class="alert alert-warning">Không tìm thấy kết quả nào phù hợp với từ khóa "<b>' . Html::encode($q) . '</b>".</div>',
                'tableOptions' => ['class' => 'table table-bordered table-striped table-vcenter table-hover cursor-pointer'],
                'rowOptions' => function ($model) {
                    return [
                        'data-url' => $model['url'] ?? '#',
                        'style' => 'cursor: pointer;'
                    ];
                },
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'type',
                        'label' => 'Phân loại',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $badgeClass = 'bg-secondary';
                            if (strpos($model['type'], 'Hộ dân') !== false) $badgeClass = 'bg-success';
                            elseif (strpos($model['type'], 'Căn hộ') !== false || strpos($model['type'], 'Nền đất') !== false) $badgeClass = 'bg-info text-white';
                            elseif (strpos($model['type'], 'Đợt đăng ký') !== false) $badgeClass = 'bg-warning text-dark';
                            elseif (strpos($model['type'], 'Dự án') !== false || strpos($model['type'], 'Chung cư') !== false || strpos($model['type'], 'Khu') !== false) $badgeClass = 'bg-primary';
                            return "<span class='badge {$badgeClass}'>" . Html::encode($model['type']) . "</span>";
                        },
                        'contentOptions' => ['style' => 'width: 15%; text-align: center;'],
                    ],
                    [
                        'attribute' => 'title',
                        'label' => 'Tên / Số hiệu',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return '<strong>' . Html::encode($model['title']) . '</strong>';
                        }
                    ],
                    [
                        'attribute' => 'description',
                        'label' => 'Thông tin chi tiết (Địa chỉ, Mã ĐD, CCCD...)',
                        'value' => 'description',
                    ],
                ],
            ]); ?>
        <?php endif; ?>
    </div>
</div>

<?php
// Script để toàn bộ hàng (row) đều có thể click được và dẫn tới chi tiết
$this->registerJs("
    $('.table-hover tbody tr').on('click', function(e) {
        // Điều hướng tới đường dẫn được ẩn ở data-key hoặc truyền qua controller
        var url = $(this).attr('data-url');
        if(url) { window.open(url, '_blank'); }
    });
");
?>
