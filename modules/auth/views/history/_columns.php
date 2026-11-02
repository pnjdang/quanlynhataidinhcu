<?php

use yii\helpers\Html;
use yii\helpers\Url;
use gitc\version\models\Version;

/* @var $entityTypes array */
/* @var $targetMap array */

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '40px',
        'header' => '#',
        'headerOptions' => ['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center text-muted'],
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'created_at',
        'header' => 'Thời gian',
        'width' => '170px',
        'format' => 'raw',
        'value' => function ($model) {
            $date = date('d/m/Y H:i:s', strtotime($model->created_at));
            return '<div class="fw-semibold text-dark"><i class="fa fa-clock text-muted me-1"></i>' . Html::encode($date) . '</div>';
        },
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'object_type',
        'header' => 'Phân hệ / Bảng',
        'width' => '160px',
        'format' => 'raw',
        'value' => function ($model) use ($entityTypes) {
            $conf = $entityTypes[$model->object_type] ?? null;
            if ($conf) {
                $icon = '<i class="' . Html::encode($conf['icon']) . ' me-1"></i>';
                return '<span class="badge bg-' . Html::encode($conf['color']) . ' text-white p-2 fs-xs">' . $icon . Html::encode($conf['label']) . '</span>';
            }
            return '<span class="badge bg-secondary p-2 fs-xs">' . Html::encode($model->object_type) . '</span>';
        },
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'header' => 'Đối tượng & Trạng thái',
        'format' => 'raw',
        'value' => function ($model) use ($entityTypes, $targetMap) {
            $conf = $entityTypes[$model->object_type] ?? null;
            $table = $model->object_type;
            $id = $model->object_id;
            $existing = $targetMap[$table][$id] ?? null;

            $output = '';

            $isSoftDeleted = false;
            if ($existing && $existing->hasAttribute('status') && ((int)$existing->status === 0 || $existing->status === '0')) {
                $isSoftDeleted = true;
            }

            if ($existing && !$isSoftDeleted) {
                // Record still active in DB
                $title = isset($conf['identifier']) ? $conf['identifier']($existing) : "ID: #{$id}";
                $viewUrl = isset($conf['viewRoute']) ? Url::to([$conf['viewRoute'], 'id' => $id]) : null;

                $output .= '<div class="d-flex align-items-center gap-2">';
                if ($viewUrl) {
                    $output .= Html::a(Html::encode($title), $viewUrl, [
                        'class' => 'fw-bold text-primary text-decoration-none',
                        'target' => '_blank',
                        'title' => 'Xem chi tiết đối tượng',
                    ]);
                } else {
                    $output .= '<span class="fw-bold text-dark">' . Html::encode($title) . '</span>';
                }
                $output .= '<span class="badge bg-success-light text-success"><i class="fa fa-check-circle me-1"></i>Đang tồn tại</span>';
                $output .= '</div>';
                $output .= '<div class="fs-xs text-muted">ID: #' . Html::encode($id) . '</div>';
            } else {
                // Record was deleted (soft-deleted with status=0 or hard-deleted)
                $title = "ID: #{$id}";
                if ($existing && isset($conf['identifier'])) {
                    $title = $conf['identifier']($existing) . " (ID: #{$id})";
                } else {
                    $data = $model->getDataArray();
                    if ($conf && isset($conf['extractSnapshot'])) {
                        $extracted = $conf['extractSnapshot']($data);
                        if ($extracted) {
                            $title = $extracted . " (ID: #{$id})";
                        }
                    }
                }

                $output .= '<div class="d-flex align-items-center gap-2">';
                $output .= '<span class="fw-bold text-danger"><i class="fa fa-times-circle me-1"></i>' . Html::encode($title) . '</span>';
                $output .= '<span class="badge bg-danger-light text-danger"><i class="fa fa-trash-alt me-1"></i>Đã xóa khỏi hệ thống</span>';
                $output .= '</div>';
                $output .= '<div class="fs-xs text-danger fst-italic">Bản ghi đã bị xóa (ngừng hoạt động) - đã lưu vết lịch sử</div>';
            }

            return $output;
        },
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'action',
        'header' => 'Thao tác',
        'width' => '130px',
        'format' => 'raw',
        'value' => function ($model) {
            $badge = $model->getActionBadgeClass();
            $icon = $model->getActionIcon();
            $label = $model->getActionLabel();
            return '<span class="badge ' . Html::encode($badge) . ' p-2"><i class="fa ' . Html::encode($icon) . ' me-1"></i>' . Html::encode($label) . '</span>';
        },
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'username',
        'header' => 'Người thực hiện',
        'width' => '150px',
        'format' => 'raw',
        'value' => function ($model) {
            $user = $model->username ?: 'Hệ thống';
            return '<div class="d-flex align-items-center"><i class="fa fa-user-circle text-muted me-2 fs-5"></i><span class="fw-semibold">' . Html::encode($user) . '</span></div>';
        },
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'header' => 'Tóm tắt thay đổi',
        'format' => 'raw',
        'value' => function ($model) {
            $data = $model->getDataArray();
            if (empty($data)) {
                if ($model->action === Version::ACTION_DELETE) {
                    return '<span class="text-danger fs-sm"><i class="fa fa-trash me-1"></i>Bản ghi đã bị xóa</span>';
                }
                return '<span class="text-muted fs-sm">Không có dữ liệu thay đổi</span>';
            }

            if ($model->action === Version::ACTION_UPDATE) {
                $changedKeys = array_keys($data);
                $count = count($changedKeys);
                $snippet = implode(', ', array_slice($changedKeys, 0, 3));
                if ($count > 3) {
                    $snippet .= '... (+' . ($count - 3) . ')';
                }
                return '<span class="badge bg-info-light text-info me-1">' . $count . ' trường</span> <code class="fs-xs">' . Html::encode($snippet) . '</code>';
            }

            if ($model->action === Version::ACTION_CREATE) {
                return '<span class="badge bg-success-light text-success"><i class="fa fa-plus me-1"></i>Khởi tạo dữ liệu (' . count($data) . ' thuộc tính)</span>';
            }

            if ($model->action === Version::ACTION_DELETE) {
                return '<span class="badge bg-danger-light text-danger"><i class="fa fa-archive me-1"></i>Đã lưu snapshot ' . count($data) . ' thuộc tính trước khi xóa</span>';
            }

            return '<span class="text-muted">' . count($data) . ' dữ liệu</span>';
        },
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => 'Hành động',
        'width' => '140px',
        'template' => '{view} {timeline}',
        'buttons' => [
            'view' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-eye"></i>', ['view', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-alt-info me-1',
                    'title' => 'Xem chi tiết thao tác này',
                    'role' => 'modal-remote',
                ]);
            },
            'timeline' => function ($url, $model, $key) {
                return Html::a('<i class="fa fa-history"></i>', ['/version/index', 'table' => $model->object_type, 'id' => $model->object_id], [
                    'class' => 'btn btn-sm btn-alt-primary',
                    'title' => 'Xem toàn bộ lịch sử của đối tượng này',
                    'target' => '_blank',
                    'data-pjax' => '0',
                ]);
            },
        ],
    ],
];
