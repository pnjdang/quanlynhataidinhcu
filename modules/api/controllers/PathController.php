<?php

namespace app\modules\api\controllers;

use app\modules\api\services\ApiService;
use app\modules\lopdulieu\models\Lopdulieu;
use app\modules\lopdulieu\services\CaythumucService;
use Yii;
use yii\rest\Controller;
use yii\web\Response;

class PathController extends Controller
{
    public function behaviors()
{
    $behaviors = parent::behaviors();
    $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
    $behaviors['verbs'] = [
        'class' => \yii\filters\VerbFilter::class,
        'actions' => [
            'index'      => ['GET'],
            'folder'     => ['GET'],
            'parent'     => ['GET'],
            'permission' => ['GET']
        ],
    ];

    return $behaviors;
}


    /**
     * GET /path?id
     */
    public function actionIndex($id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $model = Lopdulieu::findOne(['id' => $id]);
        if (!$model) {
            Yii::$app->response->statusCode = 404;
            return [
                'success' => false,
                'error' => "Lớp dữ liệu không tồn tại."
            ];
        }

        $caythumuc = CaythumucService::getOrNewCaythumucOfCurrentUser();
        $tree = is_array($caythumuc->treejson)
            ? $caythumuc->treejson
            : json_decode($caythumuc->treejson, true);

        if (!$tree || empty($tree)) {
            return ApiService::checkNotFound('Không tìm được đường dẫn lớp dữ liệu');
        }

        $path = $this->findPath($tree, $model->ten_bang);
        if ($path) {
            return [
                'success' => true,
                'path' => implode('/', $path),
            ];
        }
        return ApiService::checkNotFound('Không tìm thấy lớp dữ liệu');
    }

    protected function findPath(array $nodes, $table, $currentPath = [])
    {
        foreach ($nodes as $node) {
            $newPath = array_merge($currentPath, [$node['title']]);

            if (isset($node['ten_bang']) && $node['ten_bang'] === $table) {
                return $newPath;
            }

            if (!empty($node['children'])) {
                $result = $this->findPath($node['children'], $table, $newPath);
                if ($result) {
                    return $result;
                }
            }
        }
        return null;
    }

    public function actionFolder($path)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $parts = array_values(array_filter(explode('/', $path)));
        $folder = $parts[count($parts) - 2];
        return [
            'success' => true,
            'folder' => $folder
        ];
    }

    public function actionParent($id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $model = Lopdulieu::findOne(['id' => $id]);
        if (!$model) {
            Yii::$app->response->statusCode = 404;
            return ApiService::checkNotFound('Lớp dữ liệu không tồn tại');
        }
        $caythumuc = CaythumucService::getOrNewCaythumucOfCurrentUser();
        $tree = is_array($caythumuc->treejson)
            ? $caythumuc->treejson
            : json_decode($caythumuc->treejson, true);

        if (!$tree || empty($tree)) {
            return ['success' => false, 'message' => 'Treejson rỗng hoặc lỗi'];
        }
        $parent = $this->findParent($tree, $model->ten);

        if ($parent) {
            return [
                'success' => true,
                'parent_folder' => $parent
            ];
        }
        return ApiService::checkNotFound('Không tìm thấy lớp dữ liệu');
    }

    protected function findParent(array $nodes, $searchTitle, $parentTitle = null)
    {
        foreach ($nodes as $node) {
            if (isset($node['title']) && $node['title'] === $searchTitle) {
                return $parentTitle;
            }

            if (!empty($node['children'])) {
                $result = $this->findParent($node['children'], $searchTitle, $node['title']);
                if ($result) {
                    return $result;
                }
            }
        }
        return null;
    }

    public function actionPermission($path)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return [
            'success' => true,
            'path' => $path,
            'permissions' => [
                'read' => true,
                'update' => false,
                'delete' => false
            ]
        ];
        return ApiService::checkNotFound('Không tìm thấy node theo path');
    }
}
