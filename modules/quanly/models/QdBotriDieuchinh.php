<?php

namespace app\modules\quanly\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Quyết định bố trí điều chỉnh (nhiều dòng cho mỗi Căn hộ hoặc Nền đất).
 *
 * @property int $id
 * @property string $object_type ('can_ho' | 'nen_dat')
 * @property int $object_id
 * @property string $so_qd
 * @property string|null $ngay_qd
 * @property string|null $noi_ban_hanh
 * @property string|null $ghi_chu
 * @property int $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property int|null $updated_by
 * @property string|null $updated_at
 */
class QdBotriDieuchinh extends ActiveRecord
{
    const TYPE_CAN_HO = 'can_ho';
    const TYPE_NEN_DAT = 'nen_dat';

    public static function tableName()
    {
        return 'qd_botri_dieuchinh';
    }

    public function rules()
    {
        return [
            [['object_type', 'object_id', 'so_qd'], 'required'],
            [['object_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['status'], 'default', 'value' => 1],
            [['object_type'], 'string', 'max' => 20],
            [['so_qd', 'noi_ban_hanh'], 'string', 'max' => 255],
            [['ghi_chu'], 'string'],
            [['ngay_qd', 'created_at', 'updated_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'object_type' => 'Loại đối tượng',
            'object_id' => 'Mã đối tượng',
            'so_qd' => 'Số QĐ điều chỉnh',
            'ngay_qd' => 'Ngày ban hành',
            'noi_ban_hanh' => 'Nơi ban hành',
            'ghi_chu' => 'Ghi chú',
        ];
    }

    /**
     * Chuẩn hóa ngày từ dd/mm/yyyy hoặc yyyy-mm-dd sang yyyy-mm-dd để lưu DB.
     */
    public static function normalizeDate($val)
    {
        $val = trim((string) $val);
        if ($val === '') {
            return null;
        }
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $val, $m)) {
            if (checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
                return sprintf('%04d-%02d-%02d', (int) $m[3], (int) $m[2], (int) $m[1]);
            }
            return null;
        }
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $val, $m)) {
            if (checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
                return sprintf('%04d-%02d-%02d', (int) $m[1], (int) $m[2], (int) $m[3]);
            }
            return null;
        }
        return null;
    }

    /**
     * Định dạng ngày hiển thị dd/mm/yyyy.
     */
    public function formatDisplayDate()
    {
        if (empty($this->ngay_qd)) {
            return '';
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string) $this->ngay_qd, $m)) {
            return "{$m[3]}/{$m[2]}/{$m[1]}";
        }
        return (string) $this->ngay_qd;
    }

    /**
     * Lấy danh sách QĐ bố trí điều chỉnh còn hiệu lực (sắp xếp mới nhất trước).
     * @return static[]
     */
    public static function findForObject($objectType, $objectId)
    {
        if (!$objectId) {
            return [];
        }
        return static::find()
            ->where(['object_type' => $objectType, 'object_id' => (int) $objectId, 'status' => 1])
            ->orderBy(['ngay_qd' => SORT_DESC, 'id' => SORT_DESC])
            ->all();
    }

    /**
     * Lưu đồng bộ bảng QĐ bố trí điều chỉnh và đồng bộ dòng mới nhất về 3 cột cũ trên can_ho / nen_dat.
     */
    public static function saveForObject($objectType, $objectId, array $rows)
    {
        $objectId = (int) $objectId;
        if ($objectId <= 0 || !in_array($objectType, [self::TYPE_CAN_HO, self::TYPE_NEN_DAT], true)) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $userId = Yii::$app->has('user', true) && !Yii::$app->user->isGuest ? (int) Yii::$app->user->id : null;

        $existingModels = static::find()
            ->where(['object_type' => $objectType, 'object_id' => $objectId, 'status' => 1])
            ->indexBy('id')
            ->all();

        $keptIds = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $soQd = trim((string) ($row['so_qd'] ?? ''));
            if ($soQd === '') {
                continue;
            }
            $rowId = isset($row['id']) ? (int) $row['id'] : 0;
            if ($rowId > 0 && isset($existingModels[$rowId])) {
                $m = $existingModels[$rowId];
                $m->updated_by = $userId;
                $m->updated_at = $now;
                $keptIds[] = $rowId;
            } else {
                $m = new static();
                $m->object_type = $objectType;
                $m->object_id = $objectId;
                $m->status = 1;
                $m->created_by = $userId;
                $m->created_at = $now;
            }
            $m->so_qd = mb_substr($soQd, 0, 255);
            $m->ngay_qd = self::normalizeDate($row['ngay_qd'] ?? '');
            $noiBanHanh = trim((string) ($row['noi_ban_hanh'] ?? ''));
            $m->noi_ban_hanh = $noiBanHanh !== '' ? mb_substr($noiBanHanh, 0, 255) : null;
            $ghiChu = trim((string) ($row['ghi_chu'] ?? ''));
            $m->ghi_chu = $ghiChu !== '' ? $ghiChu : null;
            $m->save(false);
        }

        foreach ($existingModels as $eid => $em) {
            if (!in_array((int) $eid, $keptIds, true)) {
                $em->status = 0;
                $em->updated_by = $userId;
                $em->updated_at = $now;
                $em->save(false);
            }
        }

        // Đồng bộ bản ghi mới nhất về 3 cột tổng hợp để tương thích Export & Tìm kiếm
        $latest = static::find()
            ->where(['object_type' => $objectType, 'object_id' => $objectId, 'status' => 1])
            ->orderBy(['ngay_qd' => SORT_DESC, 'id' => SORT_DESC])
            ->one();

        $table = ($objectType === self::TYPE_CAN_HO) ? 'can_ho' : 'nen_dat';
        Yii::$app->db->createCommand()->update($table, [
            'soqd_botri_dieuchinh' => $latest ? $latest->so_qd : null,
            'ngayqd_botri_dieuchinh' => $latest ? $latest->ngay_qd : null,
            'noiqd_botri_dieuchinh' => $latest ? $latest->noi_ban_hanh : null,
        ], ['id' => $objectId])->execute();
    }
}
