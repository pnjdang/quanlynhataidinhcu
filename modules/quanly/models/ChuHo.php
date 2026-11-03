<?php

namespace app\modules\quanly\models;

use Yii;
use app\modules\base\BaseModel;

/**
 * Model class cho bảng "chuho".
 *
 * @property int $id
 * @property int|null $canho_id Căn hộ
 * @property int|null $nendat_id Nền đất
 * @property string|null $hoten Họ tên
 * @property string|null $ngaysinh Ngày sinh
 * @property string|null $cccd Số CCCD
 * @property string|null $ngaycap Ngày cấp
 * @property string|null $noicap Nơi cấp
 * @property string|null $sdt Số điện thoại
 * @property string|null $ghichu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property int|null $updated_by
 * @property string|null $updated_at
 *
 * @property CanHo $canHo
 * @property NenDat $nenDat
 */
class ChuHo extends BaseModel
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'chuho';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['canho_id', 'nendat_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['canho_id', 'nendat_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['ngaysinh', 'ngaycap', 'created_at', 'updated_at'], 'safe'],
            [['ghichu'], 'string'],
            [['hoten', 'noicap'], 'string', 'max' => 500],
            [['cccd', 'sdt'], 'string', 'max' => 100],
            [['canho_id'], 'exist', 'skipOnError' => true, 'targetClass' => CanHo::class, 'targetAttribute' => ['canho_id' => 'id']],
            [['nendat_id'], 'exist', 'skipOnError' => true, 'targetClass' => NenDat::class, 'targetAttribute' => ['nendat_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'canho_id' => 'Căn hộ',
            'nendat_id' => 'Nền đất',
            'hoten' => 'Họ tên',
            'ngaysinh' => 'Ngày sinh',
            'cccd' => 'Số CCCD',
            'ngaycap' => 'Ngày cấp',
            'noicap' => 'Nơi cấp',
            'sdt' => 'Số điện thoại',
            'ghichu' => 'Ghi chú',
            'status' => 'Trạng thái',
            'created_by' => 'Người tạo',
            'created_at' => 'Thời gian tạo',
            'updated_by' => 'Người cập nhật',
            'updated_at' => 'Thời gian cập nhật',
        ];
    }

    public function getCanHo()
    {
        return $this->hasOne(CanHo::class, ['id' => 'canho_id']);
    }

    public function getNenDat()
    {
        return $this->hasOne(NenDat::class, ['id' => 'nendat_id']);
    }

    public static function toDbDate($dateStr)
    {
        if (empty($dateStr)) return null;
        $dateStr = trim($dateStr);
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dateStr, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }
        return $dateStr;
    }

    public static function toDisplayDate($dateStr)
    {
        if (empty($dateStr)) return '';
        $time = strtotime($dateStr);
        return $time ? date('d/m/Y', $time) : $dateStr;
    }

    /**
     * Lưu danh sách chủ hộ cho Căn hộ
     */
    public static function saveForCanHo($canhoId, $postRows)
    {
        if (empty($canhoId)) return;
        self::deleteAll(['canho_id' => $canhoId]);

        if (empty($postRows) || !is_array($postRows)) return;

        $userId = (Yii::$app->has('user') && !Yii::$app->user->isGuest) ? Yii::$app->user->id : null;
        $now = date('Y-m-d H:i:s');

        $firstRow = null;
        $secondRow = null;
        $i = 0;

        foreach ($postRows as $row) {
            $hoten = trim($row['hoten'] ?? '');
            $cccd = trim($row['cccd'] ?? '');
            $sdt = trim($row['sdt'] ?? '');
            if (empty($hoten) && empty($cccd) && empty($sdt)) {
                continue;
            }

            $model = new self();
            $model->canho_id = $canhoId;
            $model->hoten = $hoten;
            $model->ngaysinh = self::toDbDate($row['ngaysinh'] ?? null);
            $model->cccd = $cccd;
            $model->ngaycap = self::toDbDate($row['ngaycap'] ?? null);
            $model->noicap = trim($row['noicap'] ?? '');
            $model->sdt = $sdt;
            $model->ghichu = trim($row['ghichu'] ?? '');
            $model->status = 1;
            $model->created_by = $userId;
            $model->created_at = $now;
            $model->updated_by = $userId;
            $model->updated_at = $now;
            $model->save(false);

            if ($i === 0) $firstRow = $model;
            if ($i === 1) $secondRow = $model;
            $i++;
        }

        // Đồng bộ dữ liệu sang chuho_1, chuho_2 trên can_ho để bảo toàn tương thích ngược
        $canho = CanHo::findOne($canhoId);
        if ($canho) {
            if ($firstRow) {
                $canho->chuho_1 = $firstRow->hoten;
                $canho->ngaysinh_ch1 = $firstRow->ngaysinh;
                $canho->cccd_ch1 = $firstRow->cccd;
                $canho->cccd_ngaycap_ch1 = $firstRow->ngaycap;
                $canho->cccd_noicap_ch1 = $firstRow->noicap;
                $canho->sdt_ch1 = $firstRow->sdt;
            }
            if ($secondRow) {
                $canho->chuho_2 = $secondRow->hoten;
                $canho->ngaysinh_ch2 = $secondRow->ngaysinh;
                $canho->cccd_ch2 = $secondRow->cccd;
                $canho->cccd_ngaycap_ch2 = $secondRow->ngaycap;
                $canho->cccd_noicap_ch2 = $secondRow->noicap;
            }
            $canho->save(false);
        }
    }

    /**
     * Lưu danh sách chủ hộ cho Nền đất
     */
    public static function saveForNenDat($nendatId, $postRows)
    {
        if (empty($nendatId)) return;
        self::deleteAll(['nendat_id' => $nendatId]);

        if (empty($postRows) || !is_array($postRows)) return;

        $userId = (Yii::$app->has('user') && !Yii::$app->user->isGuest) ? Yii::$app->user->id : null;
        $now = date('Y-m-d H:i:s');

        $firstRow = null;
        $secondRow = null;
        $i = 0;

        foreach ($postRows as $row) {
            $hoten = trim($row['hoten'] ?? '');
            $cccd = trim($row['cccd'] ?? '');
            $sdt = trim($row['sdt'] ?? '');
            if (empty($hoten) && empty($cccd) && empty($sdt)) {
                continue;
            }

            $model = new self();
            $model->nendat_id = $nendatId;
            $model->hoten = $hoten;
            $model->ngaysinh = self::toDbDate($row['ngaysinh'] ?? null);
            $model->cccd = $cccd;
            $model->ngaycap = self::toDbDate($row['ngaycap'] ?? null);
            $model->noicap = trim($row['noicap'] ?? '');
            $model->sdt = $sdt;
            $model->ghichu = trim($row['ghichu'] ?? '');
            $model->status = 1;
            $model->created_by = $userId;
            $model->created_at = $now;
            $model->updated_by = $userId;
            $model->updated_at = $now;
            $model->save(false);

            if ($i === 0) $firstRow = $model;
            if ($i === 1) $secondRow = $model;
            $i++;
        }

        // Đồng bộ dữ liệu sang chuho_1, chuho_2 trên nen_dat để bảo toàn tương thích ngược
        $nendat = NenDat::findOne($nendatId);
        if ($nendat) {
            if ($firstRow) {
                $nendat->chuho_1 = $firstRow->hoten;
                $nendat->ngaysinh_ch1 = $firstRow->ngaysinh;
                $nendat->cccd_ch1 = $firstRow->cccd;
                $nendat->cccd_ngaycap_ch1 = $firstRow->ngaycap;
                $nendat->cccd_noicap_ch1 = $firstRow->noicap;
                $nendat->sdt_ch1 = $firstRow->sdt;
            }
            if ($secondRow) {
                $nendat->chuho_2 = $secondRow->hoten;
                $nendat->ngaysinh_ch2 = $secondRow->ngaysinh;
                $nendat->cccd_ch2 = $secondRow->cccd;
                $nendat->cccd_ngaycap_ch2 = $secondRow->ngaycap;
                $nendat->cccd_noicap_ch2 = $secondRow->noicap;
            }
            $nendat->save(false);
        }
    }
}

