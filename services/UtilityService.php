<?php


namespace app\services;

use app\modules\base\Constant;
use app\modules\danhmuc\models\ChatluongVesinh;
use app\modules\danhmuc\models\DmNguonphatsinh;
use app\modules\danhmuc\models\DmPhuongxa;
use app\modules\danhmuc\models\DonviQuanly;
use app\modules\danhmuc\models\HistoryLog;
use app\modules\danhmuc\models\LoaihinhCapphep;
use app\modules\danhmuc\models\Loaitailieu;
use app\modules\danhmuc\models\Phongban;
use app\modules\danhmuc\models\TinhtrangThugom;
use app\modules\history\models\VersionData;
use app\modules\lopdulieu\models\Lopdulieu;
use app\modules\tainguyenmoitruong\moitruong\models\CanhanhokddoanhnghiepCapphep;
use app\modules\tainguyenmoitruong\moitruong\models\DmDoituongChunguonthai;
use app\modules\tainguyenmoitruong\moitruong\models\DonViThuGom;
use app\modules\tainguyenmoitruong\moitruong\models\PhuongTienThuGom;
use app\modules\tainguyenmoitruong\moitruong\models\TramtrungchuyenRac;
use Yii;
use yii\helpers\StringHelper;
use yii\web\NotFoundHttpException;

use function PHPUnit\Framework\returnSelf;

class UtilityService
{
    public static function convertDate($date)
    {
        if ($date != null) {
            return date('d/m/Y', strtotime($date));
        } else {
            return '';
        }
    }

    public static function getRelatedInfo($model = null)
    {
        if ($model != null) {
            return $model->ten;
        } else {
            return '';
        }
    }

    public static function alert($content)
    {
        \Yii::$app->session->addFlash($content, true);
        return true;
    }

    public static  function paramValidate($id)
    {
        if (!isset($id) || $id == null || is_numeric($id) == false) {
            return false;
        } else {
            return true;
        }
    }

    public static function utf8convert($str)
    {

        if (!$str) return false;
        $utf8 = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ|a',
            'A' => 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ|A',
            'd' => 'đ|d',
            'D' => 'Đ|Đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ|e',
            'E' => 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ|E',
            'i' => 'í|ì|ỉ|ĩ|ị|i',
            'I' => 'Í|Ì|Ỉ|Ĩ|Ị|I',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ|o',
            'O' => 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ|O',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự|u',
            'U' => 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự|U',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ|y',
            'Y' => 'Ý|Ỳ|Ỷ|Ỹ|Ỵ|Y',
        );
        foreach ($utf8 as $ascii => $uni) $str = preg_replace("/($uni)/i", $ascii, $str);
        return $str;
    }

    public static function getCategories()
    {
        $categories = [];
        $categories['lopdulieu'] = Lopdulieu::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('ten')->all();
        return $categories;
    }

    public static function checkMobileAccess()
    {
        $ua = $_SERVER['HTTP_USER_AGENT'];
        $is_mobile = (

            (strpos($ua, 'iPhone') !== false) // iPhone

            || ((strpos($ua, 'Android') !== false) && (strpos($ua, 'Mobile') !== false)) // Android Mobile

            || (strpos($ua, 'Windows Phone') !== false) // Windows Phone

            || (strpos($ua, 'BlackBerry') !== false) // BlackBerry

        );

        return $is_mobile;
    }

    public static function logActionPropertyChange($action, $propertyName, $oldValue, $newValue)
    {
        $logMessage = "Action '{$action}' property '{$propertyName}' changed from '{$oldValue}' to '{$newValue}'";
        Yii::info($logMessage, 'property_changes');
    }

    public static function convertFormat($field, $formatTo, $formatEnd)
    {
        if ($field) {
            $date = \DateTime::createFromFormat($formatTo, $field);
            return $date->format($formatEnd);
        }
        return null;
    }

    public static function validateTable($table)
    {
        $parts = explode('_', $table, 2);
        $username = $parts[0];

        if (Yii::$app->user->identity->username !== $username) {
            throw new NotFoundHttpException('Bảng dữ liệu không cho phép người dùng đăng nhập hiện tại truy cập.');
        }

        $schema = Yii::$app->db->schema->getTableSchema($table);
        if (!$schema) {
            throw new NotFoundHttpException('Bảng dữ liệu không tồn tại trong cơ sở dữ liệu.');
        }

        return $schema;
    }

    public static function logVersionData($action, $table, $id, $data)
    {
        $v = new VersionData();
        $v->object_type = $table;
        $v->object_id = $id;
        $v->action = $action;
        $v->username = Yii::$app->user->identity->username;
        $v->created_at = date('Y-m-d H:i:s');
        $v->data = $data;
        if (!$v->save()) {
            echo '<pre>';
            print_r($v->getErrors());
            echo '<pre>';
            die;
            throw new NotFoundHttpException($v->getErrors());
        }
    }
}
