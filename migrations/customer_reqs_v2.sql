-- Customer Requirements v2 Migration (Muc 2, 3, 5 & Quy che)

-- 1. Bo sung cac cot nghiep vu cho bang can_ho
ALTER TABLE can_ho ADD COLUMN IF NOT EXISTS da_tiepnhan BOOLEAN NOT NULL DEFAULT FALSE;
ALTER TABLE can_ho ADD COLUMN IF NOT EXISTS ngay_boctham TIMESTAMP NULL;
ALTER TABLE can_ho ADD COLUMN IF NOT EXISTS qd_khong_sudung BOOLEAN NOT NULL DEFAULT FALSE;
ALTER TABLE can_ho ADD COLUMN IF NOT EXISTS so_qd_huy_botri VARCHAR(255) NULL;
ALTER TABLE can_ho ADD COLUMN IF NOT EXISTS ngay_qd_huy_botri DATE NULL;
ALTER TABLE can_ho ADD COLUMN IF NOT EXISTS lydo_huy_botri TEXT NULL;
ALTER TABLE can_ho ADD COLUMN IF NOT EXISTS huy_qd_by INTEGER NULL;
ALTER TABLE can_ho ADD COLUMN IF NOT EXISTS huy_qd_at TIMESTAMP NULL;

CREATE INDEX IF NOT EXISTS idx_can_ho_da_tiepnhan ON can_ho (status, da_tiepnhan);
CREATE INDEX IF NOT EXISTS idx_can_ho_qd_khong_sd ON can_ho (status, qd_khong_sudung);

-- 2. Bo sung cac cot nghiep vu cho bang nen_dat
ALTER TABLE nen_dat ADD COLUMN IF NOT EXISTS da_tiepnhan BOOLEAN NOT NULL DEFAULT FALSE;
ALTER TABLE nen_dat ADD COLUMN IF NOT EXISTS ngay_boctham TIMESTAMP NULL;
ALTER TABLE nen_dat ADD COLUMN IF NOT EXISTS qd_khong_sudung BOOLEAN NOT NULL DEFAULT FALSE;
ALTER TABLE nen_dat ADD COLUMN IF NOT EXISTS so_qd_huy_botri VARCHAR(255) NULL;
ALTER TABLE nen_dat ADD COLUMN IF NOT EXISTS ngay_qd_huy_botri DATE NULL;
ALTER TABLE nen_dat ADD COLUMN IF NOT EXISTS lydo_huy_botri TEXT NULL;
ALTER TABLE nen_dat ADD COLUMN IF NOT EXISTS huy_qd_by INTEGER NULL;
ALTER TABLE nen_dat ADD COLUMN IF NOT EXISTS huy_qd_at TIMESTAMP NULL;

CREATE INDEX IF NOT EXISTS idx_nen_dat_da_tiepnhan ON nen_dat (status, da_tiepnhan);
CREATE INDEX IF NOT EXISTS idx_nen_dat_qd_khong_sd ON nen_dat (status, qd_khong_sudung);

-- 3. Tao bang qd_botri_dieuchinh (Muc 5: Quyet dinh bo tri dieu chinh dang bang nhieu dong)
CREATE TABLE IF NOT EXISTS qd_botri_dieuchinh (
    id SERIAL PRIMARY KEY,
    object_type VARCHAR(20) NOT NULL,
    object_id INTEGER NOT NULL,
    so_qd VARCHAR(255) NOT NULL,
    ngay_qd DATE NULL,
    noi_ban_hanh VARCHAR(255) NULL,
    ghi_chu TEXT NULL,
    status SMALLINT NOT NULL DEFAULT 1,
    created_by INTEGER NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_by INTEGER NULL,
    updated_at TIMESTAMP NULL
);

CREATE INDEX IF NOT EXISTS idx_qd_botri_dc_obj ON qd_botri_dieuchinh (object_type, object_id, status);
