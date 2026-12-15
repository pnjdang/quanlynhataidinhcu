<?php

namespace app\modules\quanly\models;

use Yii;

/**
 * This is the model class for table "dot_dangky".
 *
 * @property int $id
 * @property string|null $ten Tên đợt
 * @property string|null $thoihan Thời hạn người dân đăng ký
 * @property int|null $duan_id Dự án
 * @property string|null $ghichu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 *
 * @property DuanDtc $duanDtc
 * @property-read int $canho_phucvu Số căn hộ trong đợt (dot_canho) có tiendo_id = 1 trên can_ho
 * @property-read int $nendat_phucvu Số nền đất trong đợt (dot_nendat) có tiendo_id = 1 trên nen_dat
 */
class DotDangky extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */

    public $tai_lieu;

    public static function tableName()
    {
        return 'dot_dangky';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten', 'thoihan', 'duan_id', 'ghichu', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'filter_lat', 'filter_lng', 'filter_radius', 'nhucau_canho', 'nhucau_nendat'], 'default', 'value' => null],
            [['thoihan', 'created_at', 'updated_at', 'tai_lieu'], 'safe'],
            [['duan_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['duan_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['nhucau_canho', 'nhucau_nendat'], 'number'],
            [['ten', 'ghichu'], 'string', 'max' => 255],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['duan_id' => 'id']],
            [['ghichu'], 'string'],
            [['filter_lat', 'filter_lng', 'filter_radius'], 'number'],
            [['ten'], 'string', 'max' => 255],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['duan_id' => 'id']],
            [['duan_id'], 'validateDuanHopLe'],
        ];
    }

    public function validateDuanHopLe($attribute, $params)
    {
        if (!$this->hasErrors() && $this->isNewRecord) {
            $latestDot = self::find()
                ->where(['duan_id' => $this->$attribute, 'status' => 1])
                ->orderBy(['id' => SORT_DESC])
                ->one();
            
            if ($latestDot) {
                $totalCanHo = (new \yii\db\Query())
                    ->from('dot_canho')
                    ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
                    ->where(['dot_canho.dot_id' => $latestDot->id, 'dot_canho.status' => 1, 'can_ho.status' => 1])
                    ->count('DISTINCT can_ho.id');
                $totalNenDat = (new \yii\db\Query())
                    ->from('dot_nendat')
                    ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
                    ->where(['dot_nendat.dot_id' => $latestDot->id, 'dot_nendat.status' => 1, 'nen_dat.status' => 1])
                    ->count('DISTINCT nen_dat.id');

                if ($totalCanHo == 0 && $totalNenDat == 0) {
                    $this->addError($attribute, 'Không thể tạo đợt mới. Đợt trước chưa có căn hộ hoặc nền đất nào được chọn.');
                    return;
                }

                $countCanHoTrong = (new \yii\db\Query())
                    ->from('dot_canho')
                    ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
                    ->where([
                        'dot_canho.dot_id' => $latestDot->id,
                        'dot_canho.status' => 1,
                        'can_ho.tiendo_id' => 1,
                        'can_ho.status' => 1
                    ])
                    ->count('DISTINCT can_ho.id');

                $countNenDatTrong = (new \yii\db\Query())
                    ->from('dot_nendat')
                    ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
                    ->where([
                        'dot_nendat.dot_id' => $latestDot->id,
                        'dot_nendat.status' => 1,
                        'nen_dat.tiendo_id' => 1,
                        'nen_dat.status' => 1
                    ])
                    ->count('DISTINCT nen_dat.id');

                if ($countCanHoTrong > 0 || $countNenDatTrong > 0) {
                    $this->addError($attribute, 'Không thể tạo đợt mới. Đợt trước vẫn còn căn hộ hoặc nền đất trống chưa được bố trí.');
                }
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten' => 'Tên đợt',
            'thoihan' => 'Thời hạn người dân đăng ký',
            'duan_id' => 'Dự án',
            'tai_lieu' => 'Tài liệu đính kèm',
            'ghichu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'filter_lat' => 'Vĩ độ lọc',
            'filter_lng' => 'Kinh độ lọc',
            'filter_radius' => 'Bán kính lọc',
            'nhucau_canho' => 'Nhu cầu căn hộ dự kiến',
            'nhucau_nendat' => 'Nhu cầu nền đất dự kiến',
        ];
    }

    /**
     * Gets query for [[Duan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuanDtc()
    {
        return $this->hasOne(DuanDtc::class, ['id' => 'duan_id']);
    }

    /**
     * Đếm căn hộ phục vụ TĐC: các bản ghi dot_canho của đợt này mà căn hộ có tiendo_id = 1.
     */
    public function getCanho_phucvu()
    {
        return (int) (new \yii\db\Query())
            ->from('dot_canho')
            ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
            ->where([
                'dot_canho.dot_id' => $this->id,
                'dot_canho.status' => 1,
                'can_ho.tiendo_id' => 1,
                'can_ho.status' => 1,
            ])
            ->count('DISTINCT can_ho.id');
    }

    /**
     * Đếm nền đất phục vụ TĐC: các bản ghi dot_nendat của đợt này mà nền có tiendo_id = 1.
     */
    public function getNendat_phucvu()
    {
        return (int) (new \yii\db\Query())
            ->from('dot_nendat')
            ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
            ->where([
                'dot_nendat.dot_id' => $this->id,
                'dot_nendat.status' => 1,
                'nen_dat.tiendo_id' => 1,
                'nen_dat.status' => 1,
            ])
            ->count('DISTINCT nen_dat.id');
    }

    /**
     * Kiểm tra trong đợt đăng ký có căn hộ hoặc nền đất nào đã thực hiện bốc thăm
     * (hoặc đã ban hành QĐ bố trí / bàn giao ở Bước 3) hay chưa.
     *
     * @param int $dotId
     * @return array{
     *     canho_items: array<int, array<string, mixed>>,
     *     nendat_items: array<int, array<string, mixed>>,
     *     canho_count: int,
     *     nendat_count: int,
     *     total: int,
     *     has_boctham: bool
     * }
     */
    public static function getBocThamSummary($dotId)
    {
        $dotId = (int) $dotId;

        $canhoItems = (new \yii\db\Query())
            ->select(['ch.id', 'ch.sohieu_can', 'ch.trangthai_boctham', 'ch.tiendo_id'])
            ->distinct()
            ->from('dot_canho dc')
            ->innerJoin('can_ho ch', 'ch.id = dc.canho_id')
            ->where(['dc.dot_id' => $dotId, 'ch.status' => 1])
            ->andWhere(['or', ['dc.status' => 1], ['dc.status' => null]])
            ->andWhere([
                'or',
                new \yii\db\Expression('ch.trangthai_boctham IS TRUE'),
                ['ch.tiendo_id' => [2, 3]],
            ])
            ->orderBy(['ch.sohieu_can' => SORT_ASC, 'ch.id' => SORT_ASC])
            ->all();

        $nendatItems = (new \yii\db\Query())
            ->select(['nd.id', 'nd.sohieu_can', 'nd.trangthai_boctham', 'nd.tiendo_id'])
            ->distinct()
            ->from('dot_nendat dn')
            ->innerJoin('nen_dat nd', 'nd.id = dn.nendat_id')
            ->where(['dn.dot_id' => $dotId, 'nd.status' => 1])
            ->andWhere(['or', ['dn.status' => 1], ['dn.status' => null]])
            ->andWhere([
                'or',
                new \yii\db\Expression('nd.trangthai_boctham IS TRUE'),
                ['nd.tiendo_id' => [2, 3]],
            ])
            ->orderBy(['nd.sohieu_can' => SORT_ASC, 'nd.id' => SORT_ASC])
            ->all();

        $chCount = count($canhoItems);
        $ndCount = count($nendatItems);

        return [
            'canho_items' => $canhoItems,
            'nendat_items' => $nendatItems,
            'canho_count' => $chCount,
            'nendat_count' => $ndCount,
            'total' => $chCount + $ndCount,
            'has_boctham' => ($chCount + $ndCount) > 0,
        ];
    }

    /**
     * Gỡ toàn bộ dữ liệu Bước 1 & Bước 2 (căn hộ, nền đất, hộ dân, tài liệu đính kèm, thông báo)
     * ra khỏi Đợt đăng ký trước khi xóa mềm Đợt (status = 0).
     * Đảm bảo không làm ảnh hưởng thống kê và không xóa nhầm dữ liệu của các dự án/đợt khác.
     *
     * @param self $dot
     * @param int|null $userId
     * @return array{canho_detached:int, nendat_detached:int, files_deleted:int}
     */
    public static function softDeleteWithCascade(self $dot, $userId = null)
    {
        $db = Yii::$app->db;
        $ownsTx = ($db->getTransaction() === null);
        $tx = $ownsTx ? $db->beginTransaction() : null;

        try {
            $duan = $dot->duanDtc;
            $isDuanDacBiet = $duan && in_array($duan->truonghop_dacbiet, [true, 't', 1, '1'], true);

            $canhoIds = array_values(array_unique(array_map('intval', (new \yii\db\Query())
                ->select('canho_id')
                ->from('dot_canho')
                ->where(['dot_id' => $dot->id])
                ->column())));

            $nendatIds = array_values(array_unique(array_map('intval', (new \yii\db\Query())
                ->select('nendat_id')
                ->from('dot_nendat')
                ->where(['dot_id' => $dot->id])
                ->column())));

            // 1. Làm sạch dữ liệu Bước 2: gỡ căn hộ / nền đất (và dữ liệu hộ dân / tiến trình cũ nếu có) ra khỏi đợt
            $db->createCommand()->delete('dot_canho', ['dot_id' => $dot->id])->execute();
            $db->createCommand()->delete('dot_nendat', ['dot_id' => $dot->id])->execute();
            if ($db->getTableSchema('dot_hodan', true) !== null) {
                $db->createCommand()->delete('dot_hodan', ['dot_id' => $dot->id])->execute();
            }
            if ($db->getTableSchema('resettlement_process', true) !== null) {
                $db->createCommand()->delete('resettlement_process', ['dot_id' => $dot->id])->execute();
            }

            // 2. Làm sạch dữ liệu Bước 1: tài liệu đính kèm của đợt & thông báo gắn với đợt đã xóa
            $filesDeleted = 0;
            $attachedFiles = \app\modules\commons\models\SysFiles::find()
                ->where(['object_id' => $dot->id, 'object_type' => self::class])
                ->all();
            foreach ($attachedFiles as $file) {
                if (!empty($file->file_path)) {
                    $absPath = Yii::getAlias('@webroot') . '/' . ltrim($file->file_path, '/');
                    if (is_file($absPath)) {
                        @unlink($absPath);
                    }
                }
                if ($file->delete()) {
                    $filesDeleted++;
                }
            }
            if ($db->getTableSchema('sys_notifications', true) !== null) {
                $db->createCommand()->delete('sys_notifications', [
                    'ref_table' => 'dot_dangky',
                    'ref_id' => $dot->id,
                ])->execute();
            }

            // 3. Xóa mềm đợt đăng ký & làm sạch tọa độ lọc bản đồ của đợt
            $dot->status = 0;
            $dot->filter_lat = null;
            $dot->filter_lng = null;
            $dot->filter_radius = null;
            $dot->updated_at = date('Y-m-d H:i:s');
            if ($userId !== null) {
                $dot->updated_by = (int) $userId;
            }
            $dot->save(false);

            // 4. Reset cờ trên căn hộ/nền đất chưa có QĐ/bàn giao và không còn thuộc đợt hoạt động nào khác
            if (!empty($canhoIds)) {
                $stillActiveCh = array_map('intval', (new \yii\db\Query())
                    ->select('dc.canho_id')
                    ->from('dot_canho dc')
                    ->innerJoin('dot_dangky d', 'd.id = dc.dot_id AND d.status = 1')
                    ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
                    ->where(['dc.canho_id' => $canhoIds])
                    ->andWhere(['or', ['dc.status' => 1], ['dc.status' => null]])
                    ->column());
                $toResetCh = array_values(array_diff($canhoIds, $stillActiveCh));
                if (!empty($toResetCh)) {
                    $upd = ['trangthai_boctham' => false, 'ngay_boctham' => null];
                    if ($isDuanDacBiet) {
                        $upd['trangthai_dacbiet'] = false;
                    }
                    $db->createCommand()->update('can_ho', $upd, [
                        'and',
                        ['id' => $toResetCh],
                        ['or', ['tiendo_id' => null], ['tiendo_id' => 1]],
                    ])->execute();
                } elseif ($isDuanDacBiet) {
                    $stillSpecialCh = array_map('intval', (new \yii\db\Query())
                        ->select('dc.canho_id')
                        ->from('dot_canho dc')
                        ->innerJoin('dot_dangky d', 'd.id = dc.dot_id AND d.status = 1')
                        ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1 AND da.truonghop_dacbiet IS TRUE')
                        ->where(['dc.canho_id' => $canhoIds])
                        ->andWhere(['or', ['dc.status' => 1], ['dc.status' => null]])
                        ->column());
                    $resetSpecialCh = array_values(array_diff($canhoIds, $stillSpecialCh));
                    if (!empty($resetSpecialCh)) {
                        $db->createCommand()->update('can_ho', ['trangthai_dacbiet' => false], [
                            'and',
                            ['id' => $resetSpecialCh],
                            ['or', ['tiendo_id' => null], ['tiendo_id' => 1]],
                        ])->execute();
                    }
                }
            }

            if (!empty($nendatIds)) {
                $stillActiveNd = array_map('intval', (new \yii\db\Query())
                    ->select('dn.nendat_id')
                    ->from('dot_nendat dn')
                    ->innerJoin('dot_dangky d', 'd.id = dn.dot_id AND d.status = 1')
                    ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
                    ->where(['dn.nendat_id' => $nendatIds])
                    ->andWhere(['or', ['dn.status' => 1], ['dn.status' => null]])
                    ->column());
                $toResetNd = array_values(array_diff($nendatIds, $stillActiveNd));
                if (!empty($toResetNd)) {
                    $upd = ['trangthai_boctham' => false, 'ngay_boctham' => null];
                    if ($isDuanDacBiet) {
                        $upd['trangthai_dacbiet'] = false;
                    }
                    $db->createCommand()->update('nen_dat', $upd, [
                        'and',
                        ['id' => $toResetNd],
                        ['or', ['tiendo_id' => null], ['tiendo_id' => 1]],
                    ])->execute();
                } elseif ($isDuanDacBiet) {
                    $stillSpecialNd = array_map('intval', (new \yii\db\Query())
                        ->select('dn.nendat_id')
                        ->from('dot_nendat dn')
                        ->innerJoin('dot_dangky d', 'd.id = dn.dot_id AND d.status = 1')
                        ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1 AND da.truonghop_dacbiet IS TRUE')
                        ->where(['dn.nendat_id' => $nendatIds])
                        ->andWhere(['or', ['dn.status' => 1], ['dn.status' => null]])
                        ->column());
                    $resetSpecialNd = array_values(array_diff($nendatIds, $stillSpecialNd));
                    if (!empty($resetSpecialNd)) {
                        $db->createCommand()->update('nen_dat', ['trangthai_dacbiet' => false], [
                            'and',
                            ['id' => $resetSpecialNd],
                            ['or', ['tiendo_id' => null], ['tiendo_id' => 1]],
                        ])->execute();
                    }
                }
            }

            if ($ownsTx && $tx) {
                $tx->commit();
            }

            return [
                'canho_detached' => count($canhoIds),
                'nendat_detached' => count($nendatIds),
                'files_deleted' => $filesDeleted,
            ];
        } catch (\Throwable $e) {
            if ($ownsTx && $tx && $tx->getIsActive()) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

}
