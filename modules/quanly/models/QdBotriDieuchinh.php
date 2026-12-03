<?php

namespace app\modules\quanly\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use app\modules\commons\models\SysFiles;

/**
 * Quyết định bố trí tái định cư (ban đầu và điều chỉnh/bổ sung) cho mỗi Căn hộ hoặc Nền đất.
 *
 * @property int $id
 * @property string $object_type ('can_ho' | 'nen_dat')
 * @property int $object_id
 * @property string $so_qd
 * @property string|null $ngay_qd
 * @property string|null $noi_ban_hanh
 * @property string|null $ghi_chu
 * @property bool $is_bandau
 * @property int $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property int|null $updated_by
 * @property string|null $updated_at
 * @property SysFiles[] $files
 */
class QdBotriDieuchinh extends ActiveRecord
{
    const TYPE_CAN_HO = 'can_ho';
    const TYPE_NEN_DAT = 'nen_dat';
    const FILE_GROUP_CODE = 'QD_BOTRI_FILE';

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
            [['is_bandau'], 'boolean'],
            [['is_bandau'], 'default', 'value' => false],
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
            'so_qd' => 'Số Quyết định',
            'ngay_qd' => 'Ngày ban hành',
            'noi_ban_hanh' => 'Nơi ban hành',
            'ghi_chu' => 'Ghi chú',
            'is_bandau' => 'Quyết định ban đầu',
        ];
    }

    /**
     * Danh sách file đính kèm của từng Quyết định bố trí.
     */
    public function getFiles()
    {
        return $this->hasMany(SysFiles::class, ['object_id' => 'id'])
            ->andOnCondition([
                'object_type' => [static::class, 'app\modules\quanly\models\QdBotriDieuchinh', 'QdBotriDieuchinh'],
                'group_code' => self::FILE_GROUP_CODE,
            ])
            ->orderBy(['id' => SORT_ASC]);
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
     * Lấy danh sách QĐ bố trí còn hiệu lực (dòng đầu là QĐ ban đầu, các dòng sau theo thứ tự tạo).
     * @return static[]
     */
    public static function findForObject($objectType, $objectId)
    {
        if (!$objectId) {
            return [];
        }
        return static::find()
            ->where(['object_type' => $objectType, 'object_id' => (int) $objectId, 'status' => 1])
            ->with(['files'])
            ->orderBy(['is_bandau' => SORT_DESC, 'id' => SORT_ASC])
            ->all();
    }

    /**
     * Lưu đồng bộ bảng QĐ bố trí (ban đầu và điều chỉnh/bổ sung), xử lý nhiều file đính kèm theo từng dòng,
     * và đồng bộ lại về các cột tổng hợp trên can_ho / nen_dat để tương thích Tìm kiếm & Export.
     */
    public static function saveForObject($objectType, $objectId, array $rows, $fileInputName = 'QdDieuChinhFiles')
    {
        $objectId = (int) $objectId;
        if ($objectId <= 0 || !in_array($objectType, [self::TYPE_CAN_HO, self::TYPE_NEN_DAT], true)) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $userId = Yii::$app->has('user', true) && !Yii::$app->user->isGuest ? (int) Yii::$app->user->id : null;
        $allowedExt = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar', '7z', 'png', 'jpg', 'jpeg', 'webp'];

        $existingModels = static::find()
            ->where(['object_type' => $objectType, 'object_id' => $objectId, 'status' => 1])
            ->indexBy('id')
            ->all();

        $keptIds = [];
        $validIdx = 0;
        foreach ($rows as $rowKey => $row) {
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
            // Dòng đầu tiên luôn là Quyết định bố trí ban đầu
            $m->is_bandau = ($validIdx === 0);
            $m->save(false);
            $validIdx++;

            // Xóa các file người dùng đánh dấu gỡ bỏ trên dòng này
            if (!empty($row['delete_file_ids']) && is_array($row['delete_file_ids'])) {
                foreach ($row['delete_file_ids'] as $delFileId) {
                    $f = SysFiles::findOne([
                        'id' => (int) $delFileId,
                        'object_id' => $m->id,
                        'group_code' => self::FILE_GROUP_CODE,
                    ]);
                    if ($f) {
                        $absPath = Yii::getAlias('@webroot') . '/' . $f->file_path;
                        if (is_file($absPath)) {
                            @unlink($absPath);
                        } elseif (is_file($f->file_path)) {
                            @unlink($f->file_path);
                        }
                        $f->delete();
                    }
                }
            }

            // Upload nhiều file đính kèm cho dòng Quyết định này
            $uploadedFiles = UploadedFile::getInstancesByName($fileInputName . '[' . $rowKey . ']');
            if (!empty($uploadedFiles)) {
                $relDir = 'uploads/qd_botri/' . $objectType . '_' . $objectId . '/' . $m->id . '/';
                $absDir = Yii::getAlias('@webroot') . '/' . $relDir;
                if (!is_dir($absDir)) {
                    @mkdir($absDir, 0777, true);
                }
                foreach ($uploadedFiles as $file) {
                    $ext = strtolower((string) $file->extension);
                    if (!in_array($ext, $allowedExt, true)) {
                        continue;
                    }
                    $safeBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', (string) $file->baseName);
                    $fileName = time() . '_' . rand(100, 999) . '_' . mb_substr($safeBase, 0, 80) . '.' . $ext;
                    if ($file->saveAs($absDir . $fileName)) {
                        $sysFile = new SysFiles();
                        $sysFile->object_id = $m->id;
                        $sysFile->object_type = static::class;
                        $sysFile->group_code = self::FILE_GROUP_CODE;
                        $sysFile->file_name = $file->name;
                        $sysFile->file_path = $relDir . $fileName;
                        $sysFile->file_ext = $ext;
                        $sysFile->file_mime = $file->type;
                        $sysFile->file_size = $file->size;
                        $sysFile->created_at = $now;
                        $sysFile->created_by = $userId;
                        $sysFile->save(false);
                    }
                }
            }
        }

        foreach ($existingModels as $eid => $em) {
            if (!in_array((int) $eid, $keptIds, true)) {
                $em->status = 0;
                $em->updated_by = $userId;
                $em->updated_at = $now;
                $em->save(false);
            }
        }

        // Đồng bộ dòng QĐ ban đầu & dòng QĐ điều chỉnh mới nhất về bảng chính để tương thích Tìm kiếm & Export
        $banDau = static::find()
            ->where(['object_type' => $objectType, 'object_id' => $objectId, 'status' => 1, 'is_bandau' => true])
            ->orderBy(['id' => SORT_ASC])
            ->one();

        $latestAdj = static::find()
            ->where(['object_type' => $objectType, 'object_id' => $objectId, 'status' => 1, 'is_bandau' => false])
            ->orderBy(['ngay_qd' => SORT_DESC, 'id' => SORT_DESC])
            ->one();

        $table = ($objectType === self::TYPE_CAN_HO) ? 'can_ho' : 'nen_dat';
        $syncCols = [
            'soqd_botri_bandau' => $banDau ? $banDau->so_qd : null,
            'ngayqd_botri_bandau' => $banDau ? $banDau->ngay_qd : null,
            'noiqd_botri_bandau' => $banDau ? $banDau->noi_ban_hanh : null,
            'soqd_botri_dieuchinh' => $latestAdj ? $latestAdj->so_qd : null,
            'ngayqd_botri_dieuchinh' => $latestAdj ? $latestAdj->ngay_qd : null,
            'noiqd_botri_dieuchinh' => $latestAdj ? $latestAdj->noi_ban_hanh : null,
        ];
        if ($objectType === self::TYPE_CAN_HO) {
            $syncCols['quyetdinh'] = $banDau ? $banDau->so_qd : null;
        }
        Yii::$app->db->createCommand()->update($table, $syncCols, ['id' => $objectId])->execute();

        return static::hasActiveForObject($objectType, $objectId);
    }

    /**
     * Kiểm tra đối tượng hiện có ít nhất 1 Quyết định bố trí hiệu lực hay không.
     */
    public static function hasActiveForObject($objectType, $objectId)
    {
        return static::find()
            ->where(['object_type' => $objectType, 'object_id' => (int) $objectId, 'status' => 1])
            ->exists();
    }
}
