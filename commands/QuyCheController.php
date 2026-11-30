<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use app\modules\quanly\services\SysConfigService;
use app\modules\quanly\services\NotificationService;
use app\modules\services\AuthService;

/**
 * Xử lý tự động theo Quy chế vận hành quỹ nhà/đất tái định cư.
 * Chạy kiểm tra: php yii quy-che/kiem-tra [dryRun=0|1]
 */
class QuyCheController extends Controller
{
    /**
     * Kiểm tra và xử lý các trường hợp quá hạn theo Quy chế 1 & Quy chế 2.
     * @param int $dryRun 1 = chỉ thống kê không ghi DB; 0 = thực hiện cập nhật + gửi thông báo
     * @return int
     */
    public function actionKiemTra($dryRun = 0)
    {
        $dryRun = (int) $dryRun === 1;
        $db = Yii::$app->db;

        $monthsHold = max(1, SysConfigService::getInt('quyche.thoihan_giucho_thang', 6));
        $autoRevertBoctham = SysConfigService::getBool('quyche.auto_hoantac_boctham', true);
        $daysPickup = SysConfigService::getInt('quyche.thoihan_nhannha_ngay', 0);
        $autoThuHoiQd = SysConfigService::getBool('quyche.auto_thuhoi_quahan_nhannha', false);

        echo "=== KIEM TRA QUY CHE VAN HANH (dryRun=" . ($dryRun ? '1' : '0') . ") ===\n";
        echo "Quy che 1 (giu cho sau boc tham): {$monthsHold} thang | autoRevert=" . ($autoRevertBoctham ? 'ON' : 'OFF') . "\n";
        echo "Quy che 2 (nhan nha/nen sau QD): {$daysPickup} ngay | autoThuHoi=" . ($autoThuHoiQd ? 'ON' : 'OFF') . "\n\n";

        // -----------------------------------------------------------------
        // QUY CHE 1: Qua N thang sau boc tham ma chua co QD bo tri (tiendo_id = 1)
        // -----------------------------------------------------------------
        $expiredCanHo1 = $db->createCommand("
            SELECT id, COALESCE(ch_madinhdanh, sohieu_can, '#' || id::text) AS ma_ten, ngay_boctham
            FROM can_ho
            WHERE status = 1
              AND tiendo_id = 1
              AND trangthai_boctham IS TRUE
              AND ngay_boctham IS NOT NULL
              AND ngay_boctham <= NOW() - (:months || ' months')::interval
        ", [':months' => $monthsHold])->queryAll();

        $expiredNenDat1 = $db->createCommand("
            SELECT id, COALESCE(nd_madinhdanh, sohieu_can, '#' || id::text) AS ma_ten, ngay_boctham
            FROM nen_dat
            WHERE status = 1
              AND tiendo_id = 1
              AND trangthai_boctham IS TRUE
              AND ngay_boctham IS NOT NULL
              AND ngay_boctham <= NOW() - (:months || ' months')::interval
        ", [':months' => $monthsHold])->queryAll();

        echo "[QC1] Qua han giu cho > {$monthsHold} thang: Can ho = " . count($expiredCanHo1) . ", Nen dat = " . count($expiredNenDat1) . "\n";

        if (!$dryRun && $autoRevertBoctham) {
            if (!empty($expiredCanHo1)) {
                $ids = array_column($expiredCanHo1, 'id');
                $db->createCommand()->update('can_ho', ['trangthai_boctham' => false, 'ngay_boctham' => null], ['id' => $ids])->execute();
                NotificationService::notifyRoleCodes(
                    [AuthService::ROLE_SOXAYDUNG, AuthService::ROLE_PHUONGXA, AuthService::ROLE_DONVIQUANLY],
                    'quyche_quahan',
                    "Quy chế {$monthsHold} tháng: Hoàn tác " . count($ids) . " căn hộ quá hạn bốc thăm",
                    "Có " . count($ids) . " căn hộ đã quá {$monthsHold} tháng kể từ ngày bốc thăm nhưng chưa có QĐ bố trí TĐC, hệ thống đã tự động chuyển về Chưa bốc thăm.",
                    '/quanly/can-ho/index',
                    ['module' => 'can_ho', 'dedupe_key' => 'qc1_canho_' . date('Y-m-d')]
                );
            }
            if (!empty($expiredNenDat1)) {
                $ids = array_column($expiredNenDat1, 'id');
                $db->createCommand()->update('nen_dat', ['trangthai_boctham' => false, 'ngay_boctham' => null], ['id' => $ids])->execute();
                NotificationService::notifyRoleCodes(
                    [AuthService::ROLE_SOXAYDUNG, AuthService::ROLE_PHUONGXA, AuthService::ROLE_QUANLY_NENDAT],
                    'quyche_quahan',
                    "Quy chế {$monthsHold} tháng: Hoàn tác " . count($ids) . " nền đất quá hạn bốc thăm",
                    "Có " . count($ids) . " nền đất đã quá {$monthsHold} tháng kể từ ngày bốc thăm nhưng chưa có QĐ bố trí TĐC, hệ thống đã tự động chuyển về Chưa bốc thăm.",
                    '/quanly/nen-dat/index',
                    ['module' => 'nen_dat', 'dedupe_key' => 'qc1_nendat_' . date('Y-m-d')]
                );
            }
        }

        // -----------------------------------------------------------------
        // QUY CHE 2: Qua N ngay sau khi ban hanh QD (tiendo_id = 3) chua ban giao
        // Chi thuc thi khi cau hinh bat va days > 0
        // -----------------------------------------------------------------
        if ($autoThuHoiQd && $daysPickup > 0) {
            $expiredCanHo2 = $db->createCommand("
                SELECT id FROM can_ho
                WHERE status = 1
                  AND tiendo_id = 3
                  AND ngayqd_botri_bandau IS NOT NULL
                  AND ngayqd_botri_bandau <= CURRENT_DATE - (:days || ' days')::interval
            ", [':days' => $daysPickup])->queryColumn();

            $expiredNenDat2 = $db->createCommand("
                SELECT id FROM nen_dat
                WHERE status = 1
                  AND tiendo_id = 3
                  AND ngayqd_botri_bandau IS NOT NULL
                  AND ngayqd_botri_bandau <= CURRENT_DATE - (:days || ' days')::interval
            ", [':days' => $daysPickup])->queryColumn();

            echo "[QC2] Qua han nhan ban giao > {$daysPickup} ngay: Can ho = " . count($expiredCanHo2) . ", Nen dat = " . count($expiredNenDat2) . "\n";

            if (!$dryRun) {
                if (!empty($expiredCanHo2)) {
                    $db->createCommand()->update('can_ho', [
                        'tiendo_id' => 1,
                        'trangthai_boctham' => false,
                        'ngay_boctham' => null,
                    ], ['id' => $expiredCanHo2])->execute();
                    $db->createCommand()->delete('dot_canho', ['canho_id' => $expiredCanHo2])->execute();
                }
                if (!empty($expiredNenDat2)) {
                    $db->createCommand()->update('nen_dat', [
                        'tiendo_id' => 1,
                        'trangthai_boctham' => false,
                        'ngay_boctham' => null,
                    ], ['id' => $expiredNenDat2])->execute();
                    $db->createCommand()->delete('dot_nendat', ['nendat_id' => $expiredNenDat2])->execute();
                }
            }
        } else {
            echo "[QC2] Chua kich hoat (thoihan_nhannha_ngay={$daysPickup}, autoThuHoi=" . ($autoThuHoiQd ? '1' : '0') . ").\n";
        }

        echo "=== HOAN TAT ===\n";
        return ExitCode::OK;
    }
}
