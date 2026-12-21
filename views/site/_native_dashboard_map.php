<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\LeafletAsset;

/* @var $this yii\web\View */
/* @var $mapId string */
/* @var $height string */
/* @var $showRanking bool */
/* @var $defaultMode string */

LeafletAsset::register($this);

$mapId = $mapId ?? 'native-dashboard-map';
$height = $height ?? '720px';
$showRanking = isset($showRanking) ? (bool) $showRanking : true;
$defaultMode = $defaultMode ?? 'combined'; // 'combined' | 'supply' | 'heatmap'
$dataUrl = Url::to(['/site/dashboard-map-data']);
$detailUrl = Url::to(['/site/dashboard-map-detail']);
$heatmapUrl = Url::to(['/site/heatmap-nhucau']);
$uid = preg_replace('/[^a-zA-Z0-9_-]/', '', $mapId);
?>

<div class="ndm-shell <?= $showRanking ? 'has-ranking' : '' ?>" id="<?= Html::encode($uid) ?>-shell">
    <!-- Top Unified Toolbar -->
    <div class="ndm-topbar">
        <div class="ndm-brand">
            <span class="ndm-brand-icon"><i class="fa fa-layer-group"></i></span>
            <span class="ndm-brand-title d-none d-xl-inline">BẢN ĐỒ TỔNG HỢP CUNG – CẦU TĐC &amp; NOXH TP.HCM</span>
        </div>

        <!-- 3-Mode Quick Switcher -->
        <div class="ndm-mode-group" role="group" aria-label="Chế độ xem bản đồ">
            <button type="button" class="ndm-mode-btn <?= $defaultMode === 'combined' ? 'active' : '' ?>" data-mode="combined" title="Hiển thị đồng thời Quỹ nhà đất (Cung) và Bản đồ nhiệt Nhu cầu (Cầu)">
                <i class="fa fa-layer-group me-1"></i><span>Tổng hợp</span>
            </button>
            <button type="button" class="ndm-mode-btn <?= $defaultMode === 'supply' ? 'active' : '' ?>" data-mode="supply" title="Chỉ hiển thị Quỹ Căn hộ trống, Nền đất trống và NOXH">
                <i class="fa fa-building me-1"></i><span>Quỹ nhà đất</span>
            </button>
            <button type="button" class="ndm-mode-btn <?= $defaultMode === 'heatmap' ? 'active' : '' ?>" data-mode="heatmap" title="Chỉ hiển thị Bản đồ nhiệt Nhu cầu 168 Phường/Xã">
                <i class="fa fa-fire me-1"></i><span>Heatmap Nhu cầu</span>
            </button>
        </div>

        <!-- Search Box (searches Chung cư, Khu HTKT, NOXH & Phường/Xã) -->
        <div class="ndm-search-wrap">
            <div class="ndm-search-box">
                <i class="fa fa-search ndm-search-icon"></i>
                <input type="text"
                       id="<?= Html::encode($uid) ?>-search"
                       class="ndm-search-input"
                       placeholder="Tìm chung cư, nền đất, NOXH, phường/xã..."
                       autocomplete="off">
                <button type="button" class="ndm-search-clear d-none" id="<?= Html::encode($uid) ?>-search-clear" title="Xóa tìm kiếm">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="ndm-search-results d-none" id="<?= Html::encode($uid) ?>-search-results"></div>
        </div>

        <!-- Utility Buttons -->
        <div class="ndm-actions">
            <?php if ($showRanking): ?>
                <button type="button" class="ndm-icon-btn active" id="<?= Html::encode($uid) ?>-btn-ranking" title="Ẩn / Hiện bảng xếp hạng Nhu cầu 168 Phường/Xã">
                    <i class="fa fa-list-ol"></i>
                </button>
            <?php endif; ?>
            <button type="button" class="ndm-icon-btn" id="<?= Html::encode($uid) ?>-btn-reset" title="Về góc nhìn toàn TP.HCM">
                <i class="fa fa-crosshairs"></i>
            </button>
            <button type="button" class="ndm-icon-btn" id="<?= Html::encode($uid) ?>-btn-fullscreen" title="Phóng to / Thu nhỏ bản đồ">
                <i class="fa fa-expand"></i>
            </button>
        </div>
    </div>

    <!-- Main Body: Map Canvas + Optional Right Ranking Panel -->
    <div class="ndm-body" style="height: <?= Html::encode($height) ?>;">
        <div class="ndm-map-stage" id="<?= Html::encode($uid) ?>-wrapper">
            <div id="<?= Html::encode($uid) ?>" class="ndm-map-canvas"></div>

            <!-- Loading Overlay -->
            <div class="ndm-loading" id="<?= Html::encode($uid) ?>-loading">
                <div class="ndm-loading-pill">
                    <span class="spinner-border spinner-border-sm text-primary me-2"></span>
                    Đang tải dữ liệu bản đồ Cung – Cầu...
                </div>
            </div>

            <!-- Left Sliding Detail Drawer -->
            <aside class="ndm-drawer" id="<?= Html::encode($uid) ?>-drawer" aria-hidden="true">
                <div class="ndm-drawer-inner" id="<?= Html::encode($uid) ?>-drawer-body"></div>
            </aside>

            <!-- Bottom-right Unified Floating Legend -->
            <div class="ndm-legend" id="<?= Html::encode($uid) ?>-legend">
                <div class="ndm-legend-title">Chú giải</div>
                <div class="ndm-legend-divider"></div>

                <label class="ndm-legend-row" data-layer="canho">
                    <input type="checkbox" class="ndm-layer-toggle" data-layer="canho" <?= $defaultMode !== 'heatmap' ? 'checked' : '' ?>>
                    <span class="ndm-dot ndm-dot-canho"></span>
                    <span class="ndm-legend-label">Căn hộ trống</span>
                    <span class="ndm-legend-count text-danger" id="<?= Html::encode($uid) ?>-cnt-canho">...</span>
                </label>

                <label class="ndm-legend-row" data-layer="nendat">
                    <input type="checkbox" class="ndm-layer-toggle" data-layer="nendat" <?= $defaultMode !== 'heatmap' ? 'checked' : '' ?>>
                    <span class="ndm-dot ndm-dot-nendat"></span>
                    <span class="ndm-legend-label">Nền đất trống</span>
                    <span class="ndm-legend-count text-success" id="<?= Html::encode($uid) ?>-cnt-nendat">...</span>
                </label>

                <label class="ndm-legend-row" data-layer="noxh">
                    <input type="checkbox" class="ndm-layer-toggle" data-layer="noxh" <?= $defaultMode !== 'heatmap' ? 'checked' : '' ?>>
                    <span class="ndm-dot ndm-dot-noxh"></span>
                    <span class="ndm-legend-label">Nhà ở xã hội</span>
                    <span class="ndm-legend-count text-warning-dark" id="<?= Html::encode($uid) ?>-cnt-noxh">...</span>
                </label>

                <div class="ndm-legend-note">Nửa trên = trống, nửa dưới = tổng (NOXH: tổng)</div>

                <div class="ndm-legend-divider" style="margin-top: 8px;"></div>

                <label class="ndm-legend-row" data-layer="heatmap">
                    <input type="checkbox" class="ndm-layer-toggle" data-layer="heatmap" <?= $defaultMode !== 'supply' ? 'checked' : '' ?>>
                    <span class="ndm-dot ndm-dot-heatmap"></span>
                    <span class="ndm-legend-label fw-semibold">Heatmap Nhu cầu (168 P/X)</span>
                </label>
                <div class="ndm-heat-scale" id="<?= Html::encode($uid) ?>-heat-scale">
                    <div class="ndm-heat-bar"></div>
                    <div class="ndm-heat-labels">
                        <span>Thấp (0)</span>
                        <span id="<?= Html::encode($uid) ?>-heat-max">Cao</span>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($showRanking): ?>
            <!-- Right Panel: Heatmap Metric Filter & Top 168 Wards Ranking -->
            <aside class="ndm-ranking-panel" id="<?= Html::encode($uid) ?>-ranking-panel">
                <div class="ndm-rank-header">
                    <div class="fw-bold text-dark" style="font-size: 13.5px;">
                        <i class="fa fa-fire text-indigo me-1"></i> Nhu cầu TĐC (168 Phường/Xã)
                    </div>
                    <div class="ndm-metric-pills mt-2" role="group">
                        <button type="button" class="ndm-metric-btn active" data-metric="dot_dangky" title="Nhu cầu từ Đợt đăng ký">Đợt ĐK</button>
                        <button type="button" class="ndm-metric-btn" data-metric="soho_anhhuong" title="Số hộ ảnh hưởng (Dự án ĐTC)">Hộ ảnh hưởng</button>
                        <button type="button" class="ndm-metric-btn" data-metric="so_duan" title="Số dự án có nhu cầu TĐC">Dự án ĐTC</button>
                    </div>
                </div>

                <div class="ndm-rank-summary">
                    <div class="ndm-rank-kpi">
                        <div class="ndm-rank-kpi-lbl">Tổng toàn TP</div>
                        <div class="ndm-rank-kpi-val text-indigo" id="<?= Html::encode($uid) ?>-hm-total">0</div>
                        <div class="ndm-rank-kpi-sub" id="<?= Html::encode($uid) ?>-hm-unit">-</div>
                    </div>
                    <div class="ndm-rank-kpi">
                        <div class="ndm-rank-kpi-lbl">P/X có nhu cầu</div>
                        <div class="ndm-rank-kpi-val text-primary" id="<?= Html::encode($uid) ?>-hm-active">0 / 168</div>
                        <div class="ndm-rank-kpi-sub">Chưa phát sinh: <span id="<?= Html::encode($uid) ?>-hm-zero">0</span></div>
                    </div>
                </div>

                <div class="ndm-rank-tabs">
                    <button type="button" class="ndm-rank-tab active" data-tab="top">
                        <i class="fa fa-arrow-up text-danger me-1"></i> Cao nhất (Top 10)
                    </button>
                    <button type="button" class="ndm-rank-tab" data-tab="bottom">
                        <i class="fa fa-arrow-down text-info me-1"></i> Thấp nhất (&gt;0)
                    </button>
                </div>

                <div class="ndm-rank-list" id="<?= Html::encode($uid) ?>-rank-list">
                    <div class="text-center text-muted py-4 small">Đang tổng hợp bảng xếp hạng...</div>
                </div>

                <div class="ndm-rank-footer">
                    <i class="fa fa-hand-pointer me-1"></i> Bấm vào Phường/Xã để phóng tới ranh giới &amp; đối chiếu quỹ trống.
                </div>
            </aside>
        <?php endif; ?>
    </div>
</div>

<?php
$this->registerCss(<<<CSS
.ndm-shell {
    position: relative;
    width: 100%;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #cbd5e1;
    box-shadow: 0 6px 22px rgba(15, 23, 42, 0.08);
    background: #fff;
    display: flex;
    flex-direction: column;
}
.ndm-shell.ndm-fullscreen {
    position: fixed !important;
    inset: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 2000 !important;
    border-radius: 0 !important;
}
.ndm-shell.ndm-fullscreen .ndm-body {
    height: calc(100vh - 56px) !important;
}
.ndm-topbar {
    min-height: 56px;
    padding: 8px 14px;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    z-index: 1005;
}
.ndm-brand {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}
.ndm-brand-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: linear-gradient(135deg, #4338ca, #0d6efd);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}
.ndm-brand-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #0f172a;
    white-space: nowrap;
}
.ndm-mode-group {
    display: inline-flex;
    background: #f1f5f9;
    padding: 3px;
    border-radius: 999px;
    border: 1px solid #e2e8f0;
    gap: 2px;
}
.ndm-mode-btn {
    border: 0;
    background: transparent;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 999px;
    cursor: pointer;
    transition: all .15s;
    white-space: nowrap;
}
.ndm-mode-btn:hover { color: #0f172a; }
.ndm-mode-btn.active {
    background: #0d6efd;
    color: #fff;
    box-shadow: 0 2px 6px rgba(13, 110, 253, 0.28);
}
.ndm-search-wrap {
    position: relative;
    flex: 1 1 240px;
    max-width: 340px;
}
.ndm-search-box {
    position: relative;
    display: flex;
    align-items: center;
}
.ndm-search-icon {
    position: absolute;
    left: 12px;
    color: #94a3b8;
    font-size: 12.5px;
    pointer-events: none;
}
.ndm-search-input {
    width: 100%;
    height: 34px;
    padding: 0 32px 0 34px;
    border-radius: 999px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    font-size: 12.5px;
    color: #1e293b;
    outline: none;
    transition: border-color .15s, background .15s, box-shadow .15s;
}
.ndm-search-input:focus {
    background: #fff;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.14);
}
.ndm-search-clear {
    position: absolute;
    right: 6px;
    border: 0;
    background: transparent;
    color: #94a3b8;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.ndm-search-clear:hover { color: #334155; background: #e2e8f0; }
.ndm-search-results {
    position: absolute;
    top: 40px;
    left: 0;
    right: 0;
    max-height: 320px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16);
    z-index: 1020;
}
.ndm-search-item {
    padding: 8px 12px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.ndm-search-item:last-child { border-bottom: 0; }
.ndm-search-item:hover { background: #f8fafc; }
.ndm-search-item-title { font-size: 12.5px; font-weight: 600; color: #0f172a; line-height: 1.3; }
.ndm-search-item-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
.ndm-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}
.ndm-icon-btn {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all .15s;
}
.ndm-icon-btn:hover { background: #f1f5f9; color: #0d6efd; border-color: #cbd5e1; }
.ndm-icon-btn.active { background: #eef2ff; color: #4338ca; border-color: #c7d2fe; }

.ndm-body {
    display: flex;
    position: relative;
    width: 100%;
    min-height: 500px;
}
.ndm-map-stage {
    position: relative;
    flex: 1 1 auto;
    height: 100%;
    min-width: 0;
    background: #eef2f6;
}
.ndm-map-canvas {
    width: 100%;
    height: 100%;
    z-index: 1;
}

/* Loading */
.ndm-loading {
    position: absolute;
    inset: 0;
    z-index: 1005;
    background: rgba(248, 250, 252, 0.65);
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}
.ndm-loading-pill {
    background: #fff;
    padding: 10px 18px;
    border-radius: 999px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}

/* Floating Legend Card (Bottom-Right) */
.ndm-legend {
    position: absolute;
    right: 12px;
    bottom: 26px;
    z-index: 1001;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(8px);
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.14);
    padding: 10px 14px;
    min-width: 248px;
    user-select: none;
}
.ndm-legend-title { font-size: 13px; font-weight: 700; color: #0f172a; }
.ndm-legend-divider { height: 1px; background: #e2e8f0; margin: 6px 0 8px; }
.ndm-legend-row {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 3.5px 0;
    cursor: pointer;
    font-size: 12.5px;
    margin: 0;
}
.ndm-legend-row input[type="checkbox"] {
    cursor: pointer;
    accent-color: #0d6efd;
    width: 14px;
    height: 14px;
    margin: 0;
}
.ndm-dot {
    width: 15px;
    height: 15px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.15);
    flex-shrink: 0;
}
.ndm-dot-canho { background: #d40924; }
.ndm-dot-nendat { background: #009966; }
.ndm-dot-noxh { background: #fe9a00; }
.ndm-dot-heatmap { background: linear-gradient(135deg, #93c5fd, #4338ca); border-radius: 4px; }
.ndm-legend-label { color: #334155; font-weight: 500; flex: 1; }
.ndm-legend-count { font-weight: 700; font-size: 12.5px; white-space: nowrap; }
.text-warning-dark { color: #d97706 !important; }
.text-indigo { color: #4338ca !important; }
.ndm-legend-note {
    margin-top: 5px;
    font-size: 11px;
    font-style: italic;
    color: #64748b;
}
.ndm-heat-scale { margin-top: 6px; }
.ndm-heat-bar {
    height: 8px;
    border-radius: 999px;
    background: linear-gradient(90deg, #e2e8f0 0%, #bfdbfe 25%, #60a5fa 50%, #6366f1 75%, #312e81 100%);
    border: 1px solid rgba(15, 23, 42, 0.08);
}
.ndm-heat-labels {
    display: flex;
    justify-content: space-between;
    font-size: 10.5px;
    color: #64748b;
    margin-top: 3px;
}

/* Custom Split-Circle & Solid-Circle Markers */
.ndm-marker-wrap {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ndm-marker-halo {
    position: absolute;
    inset: -5px;
    border-radius: 50%;
    opacity: 0.28;
    animation: ndmPulse 2.4s ease-in-out infinite;
    pointer-events: none;
}
.ndm-marker-wrap:hover .ndm-marker-halo,
.ndm-marker-wrap.is-selected .ndm-marker-halo {
    transform: scale(1.22);
    opacity: 0.45;
}
.ndm-marker-circle {
    position: relative;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.30);
    transition: transform .15s ease, box-shadow .15s ease;
    font-weight: 700;
    line-height: 1;
}
.ndm-marker-wrap:hover .ndm-marker-circle,
.ndm-marker-wrap.is-selected .ndm-marker-circle {
    transform: scale(1.12);
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.38);
}
.ndm-split-top,
.ndm-split-bot {
    flex: 1;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ndm-marker-canho { border: 2px solid #d40924; background: #fff; }
.ndm-marker-canho .ndm-split-top { background: #d40924; color: #fff; }
.ndm-marker-canho .ndm-split-bot { background: #fff; color: #d40924; }
.ndm-halo-canho { background: #d40924; }

.ndm-marker-nendat { border: 2px solid #009966; background: #fff; }
.ndm-marker-nendat .ndm-split-top { background: #009966; color: #fff; }
.ndm-marker-nendat .ndm-split-bot { background: #fff; color: #047857; }
.ndm-halo-nendat { background: #009966; }

.ndm-marker-noxh {
    border: 3px solid #fff;
    background: #fe9a00;
    color: #fff;
    align-items: center;
    justify-content: center;
}
.ndm-halo-noxh { background: #fe9a00; }

@keyframes ndmPulse {
    0%, 100% { transform: scale(1); opacity: 0.24; }
    50% { transform: scale(1.18); opacity: 0.40; }
}

/* Left Sliding Detail Drawer */
.ndm-drawer {
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    width: 420px;
    max-width: 92%;
    background: #fff;
    border-right: 1px solid #e2e8f0;
    box-shadow: 8px 0 28px rgba(15, 23, 42, 0.16);
    z-index: 1003;
    transform: translateX(-104%);
    transition: transform .24s cubic-bezier(.4, 0, .2, 1);
    display: flex;
    flex-direction: column;
}
.ndm-drawer.is-open { transform: translateX(0); }
.ndm-drawer-inner { flex: 1; overflow-y: auto; }
.ndm-drawer-hero {
    position: relative;
    height: 155px;
    background: linear-gradient(135deg, #1e3a8a, #0d6efd);
    color: #fff;
    overflow: hidden;
}
.ndm-drawer-hero.hero-canho { background: linear-gradient(135deg, #991b1b, #d40924); }
.ndm-drawer-hero.hero-nendat { background: linear-gradient(135deg, #065f46, #009966); }
.ndm-drawer-hero.hero-noxh { background: linear-gradient(135deg, #b45309, #fe9a00); }
.ndm-drawer-hero img { width: 100%; height: 100%; object-fit: cover; display: block; }
.ndm-drawer-hero-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 0.9;
}
.ndm-drawer-close {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 0;
    background: rgba(15, 23, 42, 0.55);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 2;
}
.ndm-drawer-close:hover { background: rgba(15, 23, 42, 0.8); }
.ndm-drawer-code {
    position: absolute;
    left: 12px;
    bottom: 10px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    background: rgba(15, 23, 42, 0.72);
    color: #fff;
}
.ndm-drawer-content { padding: 16px; }
.ndm-kpi-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin: 12px 0;
}
.ndm-kpi-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 12px;
}
.ndm-kpi-label { font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; }
.ndm-kpi-val { font-size: 18px; font-weight: 800; color: #0f172a; margin-top: 2px; }
.ndm-area-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ndm-status-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 6px 0;
    border-bottom: 1px dashed #e2e8f0;
    font-size: 12.5px;
}
.ndm-status-row:last-child { border-bottom: 0; }

/* Right Ranking Panel */
.ndm-ranking-panel {
    width: 315px;
    flex-shrink: 0;
    border-left: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.ndm-ranking-panel.is-hidden { display: none; }
.ndm-rank-header {
    padding: 12px;
    background: #fff;
    border-bottom: 1px solid #e2e8f0;
}
.ndm-metric-pills {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 4px;
}
.ndm-metric-btn {
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #475569;
    font-size: 11.5px;
    font-weight: 600;
    padding: 5px 4px;
    border-radius: 6px;
    cursor: pointer;
    transition: all .15s;
}
.ndm-metric-btn:hover { background: #f1f5f9; }
.ndm-metric-btn.active {
    background: #4338ca;
    border-color: #4338ca;
    color: #fff;
}
.ndm-rank-summary {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
    padding: 10px 12px;
    border-bottom: 1px solid #e2e8f0;
}
.ndm-rank-kpi {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px;
    text-align: center;
}
.ndm-rank-kpi-lbl { font-size: 11px; color: #64748b; font-weight: 600; }
.ndm-rank-kpi-val { font-size: 16px; font-weight: 800; line-height: 1.2; margin: 2px 0; }
.ndm-rank-kpi-sub { font-size: 11px; color: #64748b; }
.ndm-rank-tabs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 6px;
    padding: 8px 12px;
    background: #fff;
    border-bottom: 1px solid #e2e8f0;
}
.ndm-rank-tab {
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #475569;
    font-size: 11.5px;
    font-weight: 600;
    padding: 5px 6px;
    border-radius: 6px;
    cursor: pointer;
}
.ndm-rank-tab.active {
    background: #0d6efd;
    border-color: #0d6efd;
    color: #fff;
}
.ndm-rank-tab.active i { color: #fff !important; }
.ndm-rank-list {
    flex: 1;
    overflow-y: auto;
    background: #fff;
}
.ndm-rank-row {
    padding: 9px 12px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    transition: background .12s;
}
.ndm-rank-row:hover { background: #eef2ff; }
.ndm-rank-row.is-active { background: #e0e7ff; }
.ndm-rank-footer {
    padding: 8px 12px;
    font-size: 11px;
    color: #64748b;
    font-style: italic;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
}

@media (max-width: 991px) {
    .ndm-body { flex-direction: column; height: auto !important; }
    .ndm-map-stage { height: 540px; }
    .ndm-ranking-panel { width: 100%; height: 360px; border-left: 0; border-top: 1px solid #e2e8f0; }
}
@media (max-width: 576px) {
    .ndm-legend { right: 8px; bottom: 22px; min-width: 210px; padding: 8px 10px; }
    .ndm-drawer { width: 100%; max-width: 100%; }
}
CSS
);

$defaultModeJs = \yii\helpers\Json::encode($defaultMode);
$js = <<<JS
(function() {
    var uid = '$uid';
    var dataUrl = '$dataUrl';
    var detailUrl = '$detailUrl';
    var heatmapUrl = '$heatmapUrl';
    var defaultMode = $defaultModeJs;

    var shellEl = document.getElementById(uid + '-shell');
    var wrapperEl = document.getElementById(uid + '-wrapper');
    var mapEl = document.getElementById(uid);
    if (!mapEl || mapEl.dataset.ndmInitialized === '1') return;
    mapEl.dataset.ndmInitialized = '1';

    var defaultCenter = [10.7769, 106.7009];
    var defaultZoom = 11;

    var map = L.map(uid, {
        center: defaultCenter,
        zoom: defaultZoom,
        zoomControl: false,
        attributionControl: true
    });

    // Dedicated panes: dark outside mask (340) < Heatmap polygons (350) < Point markers (600)
    map.createPane('maskPane');
    map.getPane('maskPane').style.zIndex = 340;
    map.getPane('maskPane').style.pointerEvents = 'none';

    map.createPane('heatmapPane');
    map.getPane('heatmapPane').style.zIndex = 350;

    L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
        attribution: 'Bản đồ TP.HCM (GITC)',
        maxZoom: 20
    }).addTo(map);

    var layerGroups = {
        canho: L.layerGroup(),
        nendat: L.layerGroup(),
        noxh: L.layerGroup(),
        heatmap: L.layerGroup()
    };
    if (defaultMode !== 'heatmap') {
        layerGroups.canho.addTo(map);
        layerGroups.nendat.addTo(map);
        layerGroups.noxh.addTo(map);
    }
    if (defaultMode !== 'supply') {
        layerGroups.heatmap.addTo(map);
    }

    var allItems = [];
    var markerByKey = {};
    var selectedKey = null;
    var wardSupplyMap = {}; // normalized ward name => { canho_trong, nendat_trong, noxh_tong }

    // Heatmap state
    var hmState = {
        metric: 'dot_dangky',
        rankTab: 'top',
        geojson: null,
        lastRes: null,
        geoLayer: null,
        maskLayer: null,
        wardLayers: {}, // normalized ward name => L.Layer
        highlightedLayer: null
    };

    // Lớp phủ tối bán trong suốt ngoài ranh giới TP.HCM để nổi bật toàn bộ vùng TP.HCM
    function renderOutsideMask(geojson) {
        if (!geojson || !geojson.features || hmState.maskLayer) return;
        var rings = [
            [[-180, -85], [180, -85], [180, 85], [-180, 85], [-180, -85]]
        ];
        geojson.features.forEach(function(f) {
            var g = f && f.geometry;
            if (!g || !g.coordinates) return;
            if (g.type === 'Polygon' && g.coordinates.length > 0) {
                rings.push(g.coordinates[0]);
            } else if (g.type === 'MultiPolygon') {
                g.coordinates.forEach(function(poly) {
                    if (poly && poly.length > 0) rings.push(poly[0]);
                });
            }
        });
        var maskFeature = {
            type: 'Feature',
            properties: {},
            geometry: {
                type: 'Polygon',
                coordinates: rings
            }
        };
        hmState.maskLayer = L.geoJSON(maskFeature, {
            pane: 'maskPane',
            interactive: false,
            style: {
                fillColor: '#0f172a',
                fillOpacity: 0.45,
                fillRule: 'evenodd',
                stroke: false
            }
        }).addTo(map);
    }

    function fmtNum(n) {
        return new Intl.NumberFormat('vi-VN').format(Number(n) || 0);
    }

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function normalizeStr(s) {
        return String(s || '').toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .trim();
    }

    // Blue -> Indigo -> Deep Purple ramp (high contrast against Red / Green / Amber markers)
    function getHeatColor(val, maxVal) {
        if (!val || val <= 0) return '#f1f5f9';
        var ratio = Math.min(1, val / Math.max(1, maxVal));
        if (ratio >= 0.80) return '#312e81';
        if (ratio >= 0.55) return '#4338ca';
        if (ratio >= 0.35) return '#6366f1';
        if (ratio >= 0.15) return '#60a5fa';
        return '#bfdbfe';
    }

    function createSplitIcon(item) {
        var dia = Math.min(56, Math.max(34, 34 + (item.tong || 0) * 0.4));
        var fontSize = Math.max(10, Math.round((dia / 3.2) * 10) / 10);
        var cls = item.type === 'canho' ? 'ndm-marker-canho' : 'ndm-marker-nendat';
        var haloCls = item.type === 'canho' ? 'ndm-halo-canho' : 'ndm-halo-nendat';
        var html =
            '<div class="ndm-marker-wrap" data-key="' + item.type + '-' + item.id + '" style="width:' + dia + 'px;height:' + dia + 'px;">' +
                '<div class="ndm-marker-halo ' + haloCls + '"></div>' +
                '<div class="ndm-marker-circle ' + cls + '" style="width:' + dia + 'px;height:' + dia + 'px;font-size:' + fontSize + 'px;">' +
                    '<div class="ndm-split-top" title="Trống">' + item.trong + '</div>' +
                    '<div class="ndm-split-bot" title="Tổng">' + item.tong + '</div>' +
                '</div>' +
            '</div>';
        return L.divIcon({
            className: 'ndm-div-icon',
            html: html,
            iconSize: [dia, dia],
            iconAnchor: [dia / 2, dia / 2]
        });
    }

    function createNoxhIcon(item) {
        var dia = 45;
        var label = item.tong > 0 ? String(item.tong) : '—';
        var fontSize = label.length >= 4 ? 13 : 16;
        var html =
            '<div class="ndm-marker-wrap" data-key="noxh-' + item.id + '" style="width:' + dia + 'px;height:' + dia + 'px;">' +
                '<div class="ndm-marker-halo ndm-halo-noxh"></div>' +
                '<div class="ndm-marker-circle ndm-marker-noxh" style="width:' + dia + 'px;height:' + dia + 'px;font-size:' + fontSize + 'px;" title="Tổng căn NOXH">' +
                    label +
                '</div>' +
            '</div>';
        return L.divIcon({
            className: 'ndm-div-icon',
            html: html,
            iconSize: [dia, dia],
            iconAnchor: [dia / 2, dia / 2]
        });
    }

    function setSelectedMarker(key) {
        if (selectedKey) {
            var prev = wrapperEl.querySelector('.ndm-marker-wrap[data-key="' + selectedKey + '"]');
            if (prev) prev.classList.remove('is-selected');
        }
        selectedKey = key;
        if (key) {
            var cur = wrapperEl.querySelector('.ndm-marker-wrap[data-key="' + key + '"]');
            if (cur) cur.classList.add('is-selected');
        }
    }

    var drawerEl = document.getElementById(uid + '-drawer');
    var drawerBodyEl = document.getElementById(uid + '-drawer-body');

    function closeDrawer() {
        drawerEl.classList.remove('is-open');
        drawerEl.setAttribute('aria-hidden', 'true');
        setSelectedMarker(null);
    }

    function openDetail(item) {
        var key = item.type + '-' + item.id;
        setSelectedMarker(key);
        drawerEl.classList.add('is-open');
        drawerEl.setAttribute('aria-hidden', 'false');
        drawerBodyEl.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary"></div><div class="mt-2 small text-muted">Đang tải chi tiết...</div></div>';

        fetch(detailUrl + (detailUrl.indexOf('?') === -1 ? '?' : '&') + 'type=' + encodeURIComponent(item.type) + '&id=' + encodeURIComponent(item.id), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(res) { return res.json(); })
        .then(function(res) {
            if (!res.success || !res.data) {
                drawerBodyEl.innerHTML = '<div class="p-4 text-danger">' + esc(res.message || 'Không tải được chi tiết.') + '</div>';
                return;
            }
            renderDrawer(res.type, res.data);
        })
        .catch(function() {
            drawerBodyEl.innerHTML = '<div class="p-4 text-danger">Lỗi kết nối khi tải chi tiết.</div>';
        });
    }

    function renderDrawer(type, d) {
        var heroClass = type === 'canho' ? 'hero-canho' : (type === 'nendat' ? 'hero-nendat' : 'hero-noxh');
        var heroIcon = type === 'canho' ? 'fa-building' : (type === 'nendat' ? 'fa-map-marked-alt' : 'fa-city');
        var heroMedia = '';
        if (d.photos && d.photos.length > 0) {
            heroMedia = '<img src="' + esc(d.photos[0]) + '" alt="' + esc(d.name) + '">';
        } else {
            heroMedia = '<div class="ndm-drawer-hero-fallback"><i class="fa ' + heroIcon + ' fa-3x mb-2"></i><div class="small">' +
                (type === 'canho' ? 'Chung cư tái định cư' : (type === 'nendat' ? 'Khu hạ tầng kỹ thuật' : 'Dự án Nhà ở xã hội')) +
                '</div></div>';
        }
        var codeBadge = d.code ? '<span class="ndm-drawer-code">Mã: ' + esc(d.code) + '</span>' :
            (type === 'noxh' ? '<span class="ndm-drawer-code" style="background:#d97706;">Nhà ở xã hội</span>' : '');

        var html = '<div class="ndm-drawer-hero ' + heroClass + '">' +
            heroMedia +
            '<button type="button" class="ndm-drawer-close" title="Đóng chi tiết"><i class="fa fa-times"></i></button>' +
            codeBadge +
            '</div><div class="ndm-drawer-content">';

        html += '<h5 class="fw-bold text-dark mb-1" style="font-size:15.5px;">' + esc(d.name) + '</h5>';
        var locParts = [];
        if (d.diachi || d.dia_diem) locParts.push(d.diachi || d.dia_diem);
        if (d.phuongxa && (!locParts.length || locParts[0].indexOf(d.phuongxa) === -1)) locParts.push(d.phuongxa);
        if (locParts.length) {
            html += '<div class="small text-muted mb-2"><i class="fa fa-map-marker-alt text-danger me-1"></i>' + esc(locParts.join(' · ')) + '</div>';
        }

        if (type === 'canho') {
            var st = d.stats || {};
            html += '<div class="ndm-kpi-grid">' +
                '<div class="ndm-kpi-box"><div class="ndm-kpi-label">Căn còn trống</div><div class="ndm-kpi-val text-danger">' + fmtNum(st.trong) + ' <span class="fs-6 text-muted fw-normal">/ ' + fmtNum(st.tong) + '</span></div></div>' +
                '<div class="ndm-kpi-box"><div class="ndm-kpi-label">Chưa bố trí</div><div class="ndm-kpi-val text-warning-dark">' + fmtNum(st.chua_botri) + '</div></div>' +
                '</div>';

            html += '<div class="mb-3 p-2 bg-light rounded border small">' +
                '<div class="ndm-status-row"><span>Đã có QĐ bố trí (chờ bàn giao)</span><strong class="text-primary">' + fmtNum(st.da_co_qd) + ' căn</strong></div>' +
                '<div class="ndm-status-row"><span>Đã bàn giao cho người dân</span><strong class="text-success">' + fmtNum(st.da_bangiao) + ' căn</strong></div>' +
                (d.donvi_quanly ? '<div class="ndm-status-row"><span>Đơn vị quản lý</span><strong class="text-end">' + esc(d.donvi_quanly) + '</strong></div>' : '') +
                ((d.block || d.sotang) ? '<div class="ndm-status-row"><span>Quy mô</span><strong>' + esc([d.block ? 'Khối ' + d.block : '', d.sotang ? d.sotang + ' tầng' : ''].filter(Boolean).join(' · ')) + '</strong></div>' : '') +
                '</div>';

            if (d.by_area && d.by_area.length > 0) {
                html += '<div class="fw-bold small text-uppercase text-muted mb-2">Phân loại theo diện tích</div>';
                d.by_area.forEach(function(a) {
                    html += '<div class="ndm-area-card">' +
                        '<div><div class="fw-semibold text-dark" style="font-size:13px;">Căn hộ ' + (a.dientich > 0 ? a.dientich + ' m²' : '(chưa rõ DT)') + '</div>' +
                        '<div class="small text-muted">Tổng: ' + fmtNum(a.tong) + ' căn</div></div>' +
                        '<span class="badge ' + (a.trong > 0 ? 'bg-danger' : 'bg-secondary') + ' px-2 py-1">Trống: ' + fmtNum(a.trong) + '</span>' +
                        '</div>';
                });
            }

            if (d.tienich) {
                html += '<div class="mt-2 small text-muted"><strong>Tiện ích:</strong> ' + esc(d.tienich) + '</div>';
            }

            html += '<div class="d-flex gap-2 mt-3 pt-2 border-top">' +
                '<a href="' + esc(d.view_url) + '" target="_blank" class="btn btn-sm btn-primary flex-fill"><i class="fa fa-eye me-1"></i>Chi tiết chung cư</a>' +
                '<a href="' + esc(d.list_url) + '" target="_blank" class="btn btn-sm btn-outline-primary flex-fill"><i class="fa fa-door-open me-1"></i>DS Căn hộ</a>' +
                '</div>';
        } else if (type === 'nendat') {
            var stN = d.stats || {};
            html += '<div class="ndm-kpi-grid">' +
                '<div class="ndm-kpi-box"><div class="ndm-kpi-label">Nền còn trống</div><div class="ndm-kpi-val text-success">' + fmtNum(stN.trong) + ' <span class="fs-6 text-muted fw-normal">/ ' + fmtNum(stN.tong) + '</span></div></div>' +
                '<div class="ndm-kpi-box"><div class="ndm-kpi-label">Trạng thái</div><div class="ndm-kpi-val" style="font-size:14px;color:#047857;">' + (stN.trong > 0 ? 'Sẵn sàng bố trí' : 'Đã bố trí hết') + '</div></div>' +
                '</div>';

            html += '<div class="mb-3 p-2 bg-light rounded border small">' +
                '<div class="ndm-status-row"><span>Chưa bố trí</span><strong class="text-danger">' + fmtNum(stN.chua_botri) + ' nền</strong></div>' +
                '<div class="ndm-status-row"><span>Đã có QĐ bố trí</span><strong class="text-primary">' + fmtNum(stN.da_co_qd) + ' nền</strong></div>' +
                '<div class="ndm-status-row"><span>Đã bàn giao</span><strong class="text-success">' + fmtNum(stN.da_bangiao) + ' nền</strong></div>' +
                (stN.chua_tiendo > 0 ? '<div class="ndm-status-row"><span>Chưa cập nhật tiến độ</span><strong class="text-muted">' + fmtNum(stN.chua_tiendo) + ' nền</strong></div>' : '') +
                (d.donvi_quanly ? '<div class="ndm-status-row"><span>Đơn vị quản lý</span><strong class="text-end">' + esc(d.donvi_quanly) + '</strong></div>' : '') +
                '</div>';

            if (d.ghichu) html += '<div class="small text-muted mb-2">' + esc(d.ghichu) + '</div>';

            html += '<div class="d-flex gap-2 mt-3 pt-2 border-top">' +
                '<a href="' + esc(d.view_url) + '" target="_blank" class="btn btn-sm btn-success flex-fill"><i class="fa fa-eye me-1"></i>Chi tiết khu HTKT</a>' +
                '<a href="' + esc(d.list_url) + '" target="_blank" class="btn btn-sm btn-outline-success flex-fill"><i class="fa fa-th-large me-1"></i>DS Nền đất</a>' +
                '</div>';
        } else if (type === 'noxh') {
            if (d.chu_dautu) {
                html += '<div class="small mb-2"><span class="text-muted">Chủ đầu tư:</span> <strong>' + esc(d.chu_dautu) + '</strong></div>';
            }
            html += '<div class="d-flex flex-wrap gap-1 mb-2">';
            if (d.dang_tiepnhan_hs) html += '<span class="badge bg-success">Đang nhận hồ sơ</span>';
            if (d.du_dk_moban) html += '<span class="badge bg-primary">Đủ điều kiện mở bán</span>';
            if (!d.dang_tiepnhan_hs && !d.du_dk_moban) html += '<span class="badge bg-secondary">Đang triển khai</span>';
            html += '</div>';

            html += '<div class="ndm-kpi-grid">' +
                '<div class="ndm-kpi-box"><div class="ndm-kpi-label">Tổng số căn NOXH</div><div class="ndm-kpi-val text-warning-dark">' + fmtNum(d.tong_ch_noxh) + '</div></div>' +
                '<div class="ndm-kpi-box"><div class="ndm-kpi-label">Đủ ĐK mở bán</div><div class="ndm-kpi-val text-primary">' + fmtNum(d.tong_ch_du_dk_moban) + '</div></div>' +
                '</div>';

            if (d.dieukien_moban) html += '<div class="alert alert-light border small py-2 px-3 mb-2">' + esc(d.dieukien_moban) + '</div>';

            html += '<div class="p-2 bg-light rounded border small">';
            if (d.so_ch_mua_thuemua !== null) html += '<div class="ndm-status-row"><span>Căn bán / thuê mua</span><strong>' + fmtNum(d.so_ch_mua_thuemua) + ' căn</strong></div>';
            if (d.so_ch_thue !== null) html += '<div class="ndm-status-row"><span>Căn cho thuê</span><strong>' + fmtNum(d.so_ch_thue) + ' căn</strong></div>';
            if (d.gia_mua_thuemua_text) {
                html += '<div class="ndm-status-row"><span>Giá bán / thuê mua</span><strong class="text-end">' + esc(d.gia_mua_thuemua_text) + '</strong></div>';
            } else if (d.gia_mua_thuemua_min) {
                html += '<div class="ndm-status-row"><span>Giá bán / thuê mua</span><strong>' + fmtNum(d.gia_mua_thuemua_min) + ' đ/m²</strong></div>';
            }
            if (d.gia_thue) html += '<div class="ndm-status-row"><span>Giá thuê</span><strong>' + fmtNum(d.gia_thue) + ' đ/m²</strong></div>';
            if (d.thoigian_tiepnhan_hs) html += '<div class="ndm-status-row"><span>Thời gian nhận HS</span><strong class="text-end">' + esc(d.thoigian_tiepnhan_hs) + '</strong></div>';
            if (d.vanban_quyetdinh) html += '<div class="ndm-status-row"><span>Văn bản pháp lý</span><strong class="text-end">' + esc(d.vanban_quyetdinh) + '</strong></div>';
            html += '</div>';
        }

        html += '</div>';
        drawerBodyEl.innerHTML = html;

        var closeBtn = drawerBodyEl.querySelector('.ndm-drawer-close');
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    }

    // Build / refresh Heatmap polygon layer on Leaflet
    function renderHeatmapLayer(res) {
        if (!hmState.geojson || !res) return;
        layerGroups.heatmap.clearLayers();
        hmState.wardLayers = {};
        hmState.highlightedLayer = null;

        var dataByName = {};
        (res.data || []).forEach(function(d) {
            dataByName[normalizeStr(d.name)] = d;
        });
        var maxVal = Math.max(1, res.max || 1);
        var heatMaxEl = document.getElementById(uid + '-heat-max');
        if (heatMaxEl) heatMaxEl.textContent = 'Cao (' + fmtNum(res.max || 0) + ')';

        hmState.geoLayer = L.geoJSON(hmState.geojson, {
            pane: 'heatmapPane',
            style: function(feature) {
                var wName = (feature.properties && feature.properties.name) || '';
                var d = dataByName[normalizeStr(wName)] || { value: 0 };
                var val = Number(d.value || 0);
                return {
                    fillColor: getHeatColor(val, maxVal),
                    fillOpacity: val > 0 ? 0.52 : 0.14,
                    color: val > 0 ? '#ffffff' : '#94a3b8',
                    weight: val > 0 ? 1.2 : 0.6,
                    opacity: 0.85
                };
            },
            onEachFeature: function(feature, layer) {
                var wName = (feature.properties && feature.properties.name) || '';
                var normName = normalizeStr(wName);
                var d = dataByName[normName] || { value: 0 };
                hmState.wardLayers[normName] = { layer: layer, name: wName, data: d };

                layer.bindTooltip(function() {
                    var sup = wardSupplyMap[normName] || { canho_trong: 0, nendat_trong: 0, noxh_tong: 0 };
                    var html = '<div style="min-width:190px;">' +
                        '<div style="font-weight:700;font-size:13px;margin-bottom:3px;">' + esc(wName) + '</div>' +
                        '<div>' + esc(res.label) + ': <strong style="color:#4338ca;">' + fmtNum(d.value || 0) + ' ' + esc(res.unit || '') + '</strong></div>';
                    if (res.metric === 'dot_dangky' && d.value > 0) {
                        html += '<div style="font-size:11.5px;color:#475569;">• Nhu cầu CH: ' + fmtNum(d.nhucau_canho || 0) + ' | NĐ: ' + fmtNum(d.nhucau_nendat || 0) + ' (' + (d.so_dot || 0) + ' đợt)</div>';
                    } else if (res.metric === 'soho_anhhuong' && d.so_duan) {
                        html += '<div style="font-size:11.5px;color:#475569;">• Số dự án ĐTC: ' + fmtNum(d.so_duan) + '</div>';
                    } else if (res.metric === 'so_duan' && d.soho_anhhuong !== undefined) {
                        html += '<div style="font-size:11.5px;color:#475569;">• Tổng hộ ảnh hưởng: ' + fmtNum(d.soho_anhhuong) + '</div>';
                    }
                    if (sup.canho_trong > 0 || sup.nendat_trong > 0 || sup.noxh_tong > 0) {
                        html += '<div style="margin-top:4px;padding-top:4px;border-top:1px dashed #cbd5e1;font-size:11.5px;">' +
                            '<span style="color:#64748b;">Quỹ trên địa bàn:</span> ' +
                            (sup.canho_trong > 0 ? '<strong style="color:#d40924;">' + fmtNum(sup.canho_trong) + ' CH trống</strong> ' : '') +
                            (sup.nendat_trong > 0 ? '<strong style="color:#009966;">' + fmtNum(sup.nendat_trong) + ' NĐ trống</strong> ' : '') +
                            (sup.noxh_tong > 0 ? '<strong style="color:#d97706;">' + fmtNum(sup.noxh_tong) + ' NOXH</strong>' : '') +
                            '</div>';
                    }
                    html += '</div>';
                    return html;
                }, { sticky: true, opacity: 0.96 });

                layer.on('mouseover', function() {
                    if (hmState.highlightedLayer !== layer) {
                        layer.setStyle({ weight: 2.2, color: '#0284c7', fillOpacity: 0.65 });
                    }
                });
                layer.on('mouseout', function() {
                    if (hmState.highlightedLayer !== layer && hmState.geoLayer) {
                        hmState.geoLayer.resetStyle(layer);
                    }
                });
                layer.on('click', function() {
                    focusWard(normName, false);
                });
            }
        });
        hmState.geoLayer.addTo(layerGroups.heatmap);
    }

    function focusWard(normName, zoomToBounds) {
        var entry = hmState.wardLayers[normName];
        if (!entry) return;
        // Đảm bảo lớp heatmap đang bật
        var cb = shellEl.querySelector('.ndm-layer-toggle[data-layer="heatmap"]');
        if (cb && !cb.checked) {
            cb.checked = true;
            map.addLayer(layerGroups.heatmap);
        }
        if (hmState.highlightedLayer && hmState.geoLayer) {
            hmState.geoLayer.resetStyle(hmState.highlightedLayer);
        }
        hmState.highlightedLayer = entry.layer;
        entry.layer.setStyle({ weight: 3, color: '#0284c7', fillOpacity: 0.72 });
        if (zoomToBounds && entry.layer.getBounds) {
            map.fitBounds(entry.layer.getBounds(), { padding: [45, 45], maxZoom: 14 });
        }
        entry.layer.openTooltip();
    }

    function renderRanking() {
        var res = hmState.lastRes;
        var listEl = document.getElementById(uid + '-rank-list');
        if (!res || !listEl) return;

        var totalEl = document.getElementById(uid + '-hm-total');
        var unitEl = document.getElementById(uid + '-hm-unit');
        var actEl = document.getElementById(uid + '-hm-active');
        var zeroEl = document.getElementById(uid + '-hm-zero');
        if (totalEl) totalEl.textContent = fmtNum(res.summary && res.summary.total);
        if (unitEl) unitEl.textContent = res.unit || '';
        if (actEl) actEl.textContent = ((res.summary && res.summary.active_wards) || 0) + ' / ' + ((res.summary && res.summary.total_wards) || 168);
        if (zeroEl) zeroEl.textContent = (res.summary && res.summary.zero_wards) || 0;

        var list = hmState.rankTab === 'bottom' ? (res.bottom10 || []) : (res.top10 || []);
        var maxVal = Math.max(1, res.max || 1);
        if (!list.length) {
            listEl.innerHTML = '<div class="text-center text-muted py-4 small">Chưa có dữ liệu phát sinh cho chỉ tiêu này.</div>';
            return;
        }
        var html = '';
        list.forEach(function(item, idx) {
            var pct = Math.min(100, Math.round((item.value / maxVal) * 100));
            var barColor = hmState.rankTab === 'bottom' ? 'bg-info' : (pct > 65 ? 'bg-primary' : 'bg-info');
            var normW = normalizeStr(item.name);
            var sup = wardSupplyMap[normW] || { canho_trong: 0, nendat_trong: 0 };
            var supBadge = '';
            if (sup.canho_trong > 0 || sup.nendat_trong > 0) {
                supBadge = '<div class="mt-1" style="font-size:10.5px;color:#64748b;">Quỹ trống tại chỗ: ' +
                    (sup.canho_trong > 0 ? '<span class="text-danger fw-semibold">' + fmtNum(sup.canho_trong) + ' CH</span> ' : '') +
                    (sup.nendat_trong > 0 ? '<span class="text-success fw-semibold">' + fmtNum(sup.nendat_trong) + ' NĐ</span>' : '') +
                    '</div>';
            }
            html += '<div class="ndm-rank-row" data-ward="' + esc(normW) + '">' +
                '<div class="d-flex justify-content-between align-items-center mb-1 gap-2">' +
                    '<span class="small fw-semibold text-dark text-truncate"><span class="badge bg-light text-dark border me-1">' + (idx + 1) + '</span>' + esc(item.name) + '</span>' +
                    '<span class="small fw-bold text-indigo text-nowrap">' + fmtNum(item.value) + ' ' + esc(res.unit || '') + '</span>' +
                '</div>' +
                '<div class="progress" style="height: 4px;"><div class="progress-bar ' + barColor + '" style="width:' + pct + '%"></div></div>' +
                supBadge +
                '</div>';
        });
        listEl.innerHTML = html;

        listEl.querySelectorAll('.ndm-rank-row').forEach(function(row) {
            row.addEventListener('click', function() {
                listEl.querySelectorAll('.ndm-rank-row').forEach(function(r) { r.classList.remove('is-active'); });
                row.classList.add('is-active');
                focusWard(row.getAttribute('data-ward'), true);
            });
        });
    }

    function loadHeatmap(metric) {
        hmState.metric = metric || hmState.metric || 'dot_dangky';
        shellEl.querySelectorAll('.ndm-metric-btn').forEach(function(b) {
            b.classList.toggle('active', b.getAttribute('data-metric') === hmState.metric);
        });
        var includeGeo = hmState.geojson ? '0' : '1';
        var url = heatmapUrl + (heatmapUrl.indexOf('?') === -1 ? '?' : '&') + 'metric=' + encodeURIComponent(hmState.metric) + '&includeGeo=' + includeGeo;
        return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (!res) return;
                if (res.geojson && !hmState.geojson) {
                    hmState.geojson = res.geojson;
                    renderOutsideMask(hmState.geojson);
                }
                hmState.lastRes = res;
                renderHeatmapLayer(res);
                renderRanking();
            });
    }

    function loadSupply() {
        return fetch(dataUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (!res || !res.success) return;
                var totals = res.totals || {};
                var cntCh = document.getElementById(uid + '-cnt-canho');
                var cntNd = document.getElementById(uid + '-cnt-nendat');
                var cntNoxh = document.getElementById(uid + '-cnt-noxh');
                if (cntCh) cntCh.textContent = fmtNum(totals.canho_trong) + ' căn';
                if (cntNd) cntNd.textContent = fmtNum(totals.nendat_trong) + ' nền';
                if (cntNoxh) cntNoxh.textContent = fmtNum(totals.noxh_tong) + ' căn';

                var layers = res.layers || {};
                ['canho', 'nendat', 'noxh'].forEach(function(type) {
                    (layers[type] || []).forEach(function(item) {
                        item._search = normalizeStr([item.name, item.code, item.diachi, item.phuongxa, item.chu_dautu].join(' '));
                        allItems.push(item);

                        // Aggregate ward supply for Supply-Demand cross-reference
                        var normPx = normalizeStr(item.phuongxa);
                        if (normPx) {
                            if (!wardSupplyMap[normPx]) wardSupplyMap[normPx] = { canho_trong: 0, nendat_trong: 0, noxh_tong: 0 };
                            if (type === 'canho') wardSupplyMap[normPx].canho_trong += (item.trong || 0);
                            if (type === 'nendat') wardSupplyMap[normPx].nendat_trong += (item.trong || 0);
                            if (type === 'noxh') wardSupplyMap[normPx].noxh_tong += (item.tong || 0);
                        }

                        var icon = type === 'noxh' ? createNoxhIcon(item) : createSplitIcon(item);
                        var marker = L.marker([item.lat, item.lng], { icon: icon });
                        var tipText = type === 'noxh'
                            ? '<strong>' + esc(item.name) + '</strong><br>NOXH: <b>' + fmtNum(item.tong) + ' căn</b>'
                            : '<strong>' + esc(item.name) + '</strong><br>Trống: <b>' + fmtNum(item.trong) + '</b> / Tổng: <b>' + fmtNum(item.tong) + '</b>';
                        marker.bindTooltip(tipText, { direction: 'top', offset: [0, -18], opacity: 0.96 });
                        marker.on('click', function() { openDetail(item); });
                        marker.addTo(layerGroups[type]);
                        markerByKey[type + '-' + item.id] = { marker: marker, item: item };
                    });
                });
            });
    }

    // Load both Supply & Demand in parallel
    var loadingEl = document.getElementById(uid + '-loading');
    Promise.all([loadSupply(), loadHeatmap('dot_dangky')])
        .then(function() {
            if (loadingEl) loadingEl.style.display = 'none';
            renderRanking(); // refresh ranking with wardSupplyMap badges
        })
        .catch(function() {
            if (loadingEl) loadingEl.innerHTML = '<div class="ndm-loading-pill text-danger">Không tải được dữ liệu bản đồ.</div>';
        });

    // Mode switcher (Combined / Supply / Heatmap)
    function applyMode(mode) {
        shellEl.querySelectorAll('.ndm-mode-btn').forEach(function(b) {
            b.classList.toggle('active', b.getAttribute('data-mode') === mode);
        });
        var showSupply = (mode === 'combined' || mode === 'supply');
        var showHeat = (mode === 'combined' || mode === 'heatmap');

        ['canho', 'nendat', 'noxh'].forEach(function(l) {
            var cb = shellEl.querySelector('.ndm-layer-toggle[data-layer="' + l + '"]');
            if (cb) cb.checked = showSupply;
            if (showSupply) map.addLayer(layerGroups[l]); else map.removeLayer(layerGroups[l]);
        });
        var cbHm = shellEl.querySelector('.ndm-layer-toggle[data-layer="heatmap"]');
        if (cbHm) cbHm.checked = showHeat;
        if (showHeat) map.addLayer(layerGroups.heatmap); else map.removeLayer(layerGroups.heatmap);

        var scaleEl = document.getElementById(uid + '-heat-scale');
        if (scaleEl) scaleEl.style.display = showHeat ? '' : 'none';
    }

    shellEl.querySelectorAll('.ndm-mode-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            applyMode(btn.getAttribute('data-mode'));
        });
    });

    // Individual layer checkboxes
    shellEl.querySelectorAll('.ndm-layer-toggle').forEach(function(cb) {
        cb.addEventListener('change', function() {
            var layerName = cb.getAttribute('data-layer');
            if (!layerGroups[layerName]) return;
            if (cb.checked) map.addLayer(layerGroups[layerName]); else map.removeLayer(layerGroups[layerName]);
            if (layerName === 'heatmap') {
                var scaleEl = document.getElementById(uid + '-heat-scale');
                if (scaleEl) scaleEl.style.display = cb.checked ? '' : 'none';
            }
        });
    });

    // Metric & Ranking tab switches
    shellEl.querySelectorAll('.ndm-metric-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            loadHeatmap(btn.getAttribute('data-metric'));
        });
    });
    shellEl.querySelectorAll('.ndm-rank-tab').forEach(function(btn) {
        btn.addEventListener('click', function() {
            shellEl.querySelectorAll('.ndm-rank-tab').forEach(function(b) { b.classList.remove('active'); });
            btn.classList.add('active');
            hmState.rankTab = btn.getAttribute('data-tab');
            renderRanking();
        });
    });

    // Search (matches Chung cư, Nền đất, NOXH, and Phường/Xã)
    var searchInput = document.getElementById(uid + '-search');
    var searchClear = document.getElementById(uid + '-search-clear');
    var searchResults = document.getElementById(uid + '-search-results');

    function renderSearchResults(q) {
        var norm = normalizeStr(q);
        searchClear.classList.toggle('d-none', norm === '');
        if (!norm) {
            searchResults.classList.add('d-none');
            searchResults.innerHTML = '';
            return;
        }
        var wardMatches = Object.keys(hmState.wardLayers)
            .filter(function(k) { return k.indexOf(norm) !== -1; })
            .slice(0, 4)
            .map(function(k) { return hmState.wardLayers[k]; });
        var pointMatches = allItems.filter(function(it) { return it._search.indexOf(norm) !== -1; }).slice(0, 10);

        if (!wardMatches.length && !pointMatches.length) {
            searchResults.innerHTML = '<div class="p-3 text-center small text-muted">Không tìm thấy kết quả phù hợp</div>';
            searchResults.classList.remove('d-none');
            return;
        }

        var html = '';
        wardMatches.forEach(function(w) {
            html += '<div class="ndm-search-item" data-ward="' + esc(normalizeStr(w.name)) + '">' +
                '<div style="min-width:0;">' +
                    '<div class="ndm-search-item-title text-truncate"><i class="fa fa-map-pin text-indigo me-1"></i>' + esc(w.name) + '</div>' +
                    '<div class="ndm-search-item-sub">Ranh giới Phường/Xã · Heatmap nhu cầu</div>' +
                '</div>' +
                '<span class="badge bg-primary">' + fmtNum(w.data && w.data.value || 0) + '</span>' +
                '</div>';
        });
        pointMatches.forEach(function(it) {
            var badge = it.type === 'canho'
                ? '<span class="badge bg-danger">' + it.trong + '/' + it.tong + ' căn</span>'
                : (it.type === 'nendat'
                    ? '<span class="badge bg-success">' + it.trong + '/' + it.tong + ' nền</span>'
                    : '<span class="badge bg-warning text-dark">' + fmtNum(it.tong) + ' NOXH</span>');
            html += '<div class="ndm-search-item" data-key="' + it.type + '-' + it.id + '">' +
                '<div style="min-width:0;">' +
                    '<div class="ndm-search-item-title text-truncate">' + esc(it.name) + '</div>' +
                    '<div class="ndm-search-item-sub text-truncate">' + esc(it.phuongxa || it.diachi || it.code) + '</div>' +
                '</div>' +
                badge +
                '</div>';
        });
        searchResults.innerHTML = html;
        searchResults.classList.remove('d-none');

        searchResults.querySelectorAll('.ndm-search-item').forEach(function(el) {
            el.addEventListener('click', function() {
                var wardKey = el.getAttribute('data-ward');
                if (wardKey) {
                    focusWard(wardKey, true);
                    searchResults.classList.add('d-none');
                    return;
                }
                var key = el.getAttribute('data-key');
                var entry = markerByKey[key];
                if (!entry) return;
                var cb = shellEl.querySelector('.ndm-layer-toggle[data-layer="' + entry.item.type + '"]');
                if (cb && !cb.checked) {
                    cb.checked = true;
                    map.addLayer(layerGroups[entry.item.type]);
                }
                map.setView([entry.item.lat, entry.item.lng], 15, { animate: true });
                openDetail(entry.item);
                searchResults.classList.add('d-none');
            });
        });
    }

    searchInput.addEventListener('input', function() { renderSearchResults(this.value); });
    searchInput.addEventListener('focus', function() { if (this.value.trim()) renderSearchResults(this.value); });
    searchClear.addEventListener('click', function() {
        searchInput.value = '';
        renderSearchResults('');
        searchInput.focus();
    });
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#' + uid + '-shell .ndm-search-wrap')) {
            searchResults.classList.add('d-none');
        }
    });

    // Toggle Ranking Panel / Reset View / Fullscreen
    var btnRanking = document.getElementById(uid + '-btn-ranking');
    var rankingPanel = document.getElementById(uid + '-ranking-panel');
    if (btnRanking && rankingPanel) {
        btnRanking.addEventListener('click', function() {
            rankingPanel.classList.toggle('is-hidden');
            btnRanking.classList.toggle('active', !rankingPanel.classList.contains('is-hidden'));
            setTimeout(function() { map.invalidateSize(); }, 200);
        });
    }
    var btnReset = document.getElementById(uid + '-btn-reset');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            closeDrawer();
            if (hmState.highlightedLayer && hmState.geoLayer) {
                hmState.geoLayer.resetStyle(hmState.highlightedLayer);
                hmState.highlightedLayer = null;
            }
            map.setView(defaultCenter, defaultZoom, { animate: true });
        });
    }
    var btnFs = document.getElementById(uid + '-btn-fullscreen');
    if (btnFs) {
        btnFs.addEventListener('click', function() {
            shellEl.classList.toggle('ndm-fullscreen');
            var icon = btnFs.querySelector('i');
            if (icon) {
                icon.className = shellEl.classList.contains('ndm-fullscreen') ? 'fa fa-compress' : 'fa fa-expand';
            }
            setTimeout(function() { map.invalidateSize(); }, 200);
        });
    }

    document.addEventListener('shown.bs.tab', function() {
        setTimeout(function() { map.invalidateSize(); }, 150);
    });
    setTimeout(function() { map.invalidateSize(); }, 350);
})();
JS;
$this->registerJs($js, \yii\web\View::POS_READY);
?>
