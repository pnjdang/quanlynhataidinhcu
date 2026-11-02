<?php

namespace app\modules\auth\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\Response;
use yii\helpers\Html;
use app\modules\services\AuthService;
use gitc\version\models\Version;
use app\modules\auth\models\VersionSearch;

/**
 * HistoryController implements comprehensive audit trail and history management for admins.
 */
class HistoryController extends Controller
{
    public $title = 'Lịch sử thay đổi dữ liệu';

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (Yii::$app->user->isGuest) {
            return $this->redirect(Yii::$app->user->loginUrl);
        }

        if (!AuthService::isAdmin()) {
            throw new ForbiddenHttpException('Chỉ có Quản trị viên (Admin) mới có quyền truy cập trang quản trị lịch sử hệ thống.');
        }

        return true;
    }

    /**
     * Entity types definition and configuration
     */
    public static function getEntityTypes(): array
    {
        return [
            'can_ho' => [
                'label' => 'Căn hộ',
                'modelClass' => \app\modules\quanly\models\CanHo::class,
                'icon' => 'fa fa-home',
                'color' => 'primary',
                'viewRoute' => '/quanly/can-ho/view',
                'identifier' => function ($m) {
                    return $m->ch_madinhdanh ?: ($m->sohieu_can ?: "Căn hộ #{$m->id}");
                },
                'extractSnapshot' => function (array $d) {
                    return $d['ch_madinhdanh'] ?? ($d['sohieu_can'] ?? null);
                },
            ],
            'nen_dat' => [
                'label' => 'Nền đất',
                'modelClass' => \app\modules\quanly\models\NenDat::class,
                'icon' => 'fa fa-square',
                'color' => 'success',
                'viewRoute' => '/quanly/nen-dat/view',
                'identifier' => function ($m) {
                    return $m->nd_madinhdanh ?: ($m->sohieu_can ?: "Nền đất #{$m->id}");
                },
                'extractSnapshot' => function (array $d) {
                    return $d['nd_madinhdanh'] ?? ($d['sohieu_can'] ?? null);
                },
            ],
            'chung_cu' => [
                'label' => 'Chung cư',
                'modelClass' => \app\modules\quanly\models\ChungCu::class,
                'icon' => 'fa fa-building',
                'color' => 'info',
                'viewRoute' => '/quanly/chung-cu/view',
                'identifier' => function ($m) {
                    return $m->ten_chungcu ?: "Chung cư #{$m->id}";
                },
                'extractSnapshot' => function (array $d) {
                    return $d['ten_chungcu'] ?? null;
                },
            ],
            'khu_tdc' => [
                'label' => 'Khu HTKT',
                'modelClass' => \app\modules\quanly\models\KhuTdc::class,
                'icon' => 'fa fa-map-marked-alt',
                'color' => 'warning',
                'viewRoute' => '/quanly/khu-tdc/view',
                'identifier' => function ($m) {
                    return $m->ten_khu ?: "Khu HTKT #{$m->id}";
                },
                'extractSnapshot' => function (array $d) {
                    return $d['ten_khu'] ?? null;
                },
            ],
            'du_an' => [
                'label' => 'Khu TĐC',
                'modelClass' => \app\modules\quanly\models\DuAn::class,
                'icon' => 'fa fa-city',
                'color' => 'danger',
                'viewRoute' => '/quanly/du-an/view',
                'identifier' => function ($m) {
                    return $m->ten ?: "Khu TĐC #{$m->id}";
                },
                'extractSnapshot' => function (array $d) {
                    return $d['ten'] ?? ($d['ma'] ?? null);
                },
            ],
            'duan_dtc' => [
                'label' => 'Dự án có nhu cầu TĐC',
                'modelClass' => \app\modules\quanly\models\DuanDtc::class,
                'icon' => 'fa fa-project-diagram',
                'color' => 'dark',
                'viewRoute' => '/quanly/duan-dtc/view',
                'identifier' => function ($m) {
                    return $m->ten ?: "Dự án ĐTC #{$m->id}";
                },
                'extractSnapshot' => function (array $d) {
                    return $d['ten'] ?? ($d['ma'] ?? null);
                },
            ],
            'ho_dan' => [
                'label' => 'Hộ dân',
                'modelClass' => \app\modules\quanly\models\HoDan::class,
                'icon' => 'fa fa-users',
                'color' => 'secondary',
                'viewRoute' => '/quanly/ho-dan/view',
                'identifier' => function ($m) {
                    return $m->ten ?: "Hộ dân #{$m->id}";
                },
                'extractSnapshot' => function (array $d) {
                    return $d['ten'] ?? ($d['cccd'] ?? null);
                },
            ],
            'dot_dangky' => [
                'label' => 'Đợt đăng ký',
                'modelClass' => \app\modules\quanly\models\DotDangky::class,
                'icon' => 'fa fa-calendar-check',
                'color' => 'primary',
                'viewRoute' => '/quanly/dot-dangky/view',
                'identifier' => function ($m) {
                    return $m->ten ?: "Đợt #{$m->id}";
                },
                'extractSnapshot' => function (array $d) {
                    return $d['ten'] ?? null;
                },
            ],
        ];
    }

    /**
     * Lists all history records.
     */
    public function actionIndex()
    {
        $searchModel = new VersionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $entityTypes = self::getEntityTypes();

        // Calculate statistics
        $stats = [
            'total' => Version::find()->count(),
            'creates' => Version::find()->where(['action' => Version::ACTION_CREATE])->count(),
            'updates' => Version::find()->where(['action' => Version::ACTION_UPDATE])->count(),
            'deletes' => Version::find()->where(['action' => Version::ACTION_DELETE])->count(),
            'byEntity' => [],
        ];

        $countsByEntity = Version::find()
            ->select(['object_type', 'COUNT(*) as count'])
            ->groupBy('object_type')
            ->asArray()
            ->all();

        foreach ($countsByEntity as $c) {
            $stats['byEntity'][$c['object_type']] = (int)$c['count'];
        }

        // Batch resolve target entities for current page to prevent N+1 queries
        $currentModels = $dataProvider->getModels();
        $targetMap = self::resolveTargets($currentModels);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'entityTypes' => $entityTypes,
            'stats' => $stats,
            'targetMap' => $targetMap,
            'activeType' => $searchModel->object_type ?: 'all',
        ]);
    }

    /**
     * Displays a single Version record details.
     */
    public function actionView($id)
    {
        $model = Version::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Bản ghi lịch sử không tồn tại.');
        }

        $entityTypes = self::getEntityTypes();
        $entityConfig = $entityTypes[$model->object_type] ?? null;

        // Check if object currently exists in DB
        $targetRecord = null;
        if ($entityConfig && class_exists($entityConfig['modelClass'])) {
            $modelClass = $entityConfig['modelClass'];
            $targetRecord = $modelClass::findOne($model->object_id);
        }

        $changes = $this->parseChanges($model);

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Chi tiết thao tác #{$model->id} - " . $model->getActionLabel(),
                'content' => $this->renderAjax('view', [
                    'model' => $model,
                    'entityConfig' => $entityConfig,
                    'targetRecord' => $targetRecord,
                    'changes' => $changes,
                ]),
                'footer' => Html::button('Đóng', ['class' => 'btn btn-secondary', 'data-bs-dismiss' => 'modal']) .
                    Html::a('<i class="fa fa-history me-1"></i> Xem toàn bộ lịch sử đối tượng', ['/version/index', 'table' => $model->object_type, 'id' => $model->object_id], [
                        'class' => 'btn btn-info text-white',
                        'target' => '_blank',
                    ])
            ];
        }

        return $this->render('view', [
            'model' => $model,
            'entityConfig' => $entityConfig,
            'targetRecord' => $targetRecord,
            'changes' => $changes,
        ]);
    }

    /**
     * Batch resolve targets to avoid N+1 queries
     */
    public static function resolveTargets(array $versions): array
    {
        $grouped = [];
        foreach ($versions as $v) {
            if ($v->object_type && $v->object_id) {
                $grouped[$v->object_type][$v->object_id] = true;
            }
        }

        $entityTypes = self::getEntityTypes();
        $resolved = [];

        foreach ($grouped as $table => $ids) {
            $idList = array_keys($ids);
            if (isset($entityTypes[$table])) {
                $modelClass = $entityTypes[$table]['modelClass'];
                if (class_exists($modelClass)) {
                    $records = $modelClass::find()->where(['id' => $idList])->all();
                    foreach ($records as $r) {
                        $resolved[$table][$r->id] = $r;
                    }
                }
            }
        }

        return $resolved;
    }

    /**
     * Parse changes into structured diff
     */
    private function parseChanges(Version $version): array
    {
        $data = $version->getDataArray();
        $changes = [];

        if ($version->action === Version::ACTION_UPDATE) {
            foreach ($data as $attr => $val) {
                if (is_array($val) && array_key_exists('old', $val) && array_key_exists('new', $val)) {
                    $changes[] = [
                        'attribute' => $attr,
                        'old' => $this->formatDiffValue($val['old']),
                        'new' => $this->formatDiffValue($val['new']),
                    ];
                }
            }
            return $changes;
        }

        foreach ($data as $attr => $val) {
            $changes[] = [
                'attribute' => $attr,
                'old' => $version->action === Version::ACTION_DELETE ? $this->formatDiffValue($val) : null,
                'new' => $version->action === Version::ACTION_DELETE ? null : $this->formatDiffValue($val),
            ];
        }

        return $changes;
    }

    private function formatDiffValue(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '<span class="text-muted fst-italic">(trống)</span>';
        }
        if (is_bool($value)) {
            return $value ? '<span class="badge bg-success">Có</span>' : '<span class="badge bg-secondary">Không</span>';
        }
        if (is_array($value) || is_object($value)) {
            return '<pre class="bg-body-light p-2 mb-0 fs-sm">' . Html::encode(json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) . '</pre>';
        }
        return Html::encode((string)$value);
    }
}
