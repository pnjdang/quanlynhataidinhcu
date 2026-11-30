-- Migration idempotent cho Bộ Quản trị hệ thống, Ma trận Phân quyền, Cấu hình động & Chuông thông báo
-- Thực thi trên PostgreSQL (schema public)

BEGIN;

-- 1) Cấu hình hệ thống động
CREATE TABLE IF NOT EXISTS sys_config (
    id SERIAL PRIMARY KEY,
    config_key VARCHAR(100) NOT NULL UNIQUE,
    group_code VARCHAR(50) NOT NULL DEFAULT 'general',
    label VARCHAR(255) NOT NULL,
    description TEXT NULL,
    value_type VARCHAR(30) NOT NULL DEFAULT 'string', -- string | user_ids | bool | json
    config_value TEXT NULL,
    updated_by INTEGER NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2) Tùy chọn nhận thông báo theo từng tài khoản (lọc theo quyền RBAC)
CREATE TABLE IF NOT EXISTS sys_user_notif_pref (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL,
    notif_type VARCHAR(80) NOT NULL,
    enabled BOOLEAN NOT NULL DEFAULT TRUE,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX IF NOT EXISTS uq_sys_user_notif_pref_user_type
    ON sys_user_notif_pref (user_id, notif_type);
CREATE INDEX IF NOT EXISTS idx_sys_user_notif_pref_user
    ON sys_user_notif_pref (user_id);

-- 3) Thông báo trên chuông #page-header
CREATE TABLE IF NOT EXISTS sys_notification (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL,
    notif_type VARCHAR(80) NOT NULL,
    module VARCHAR(60) NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NULL,
    link_url VARCHAR(500) NULL,
    icon VARCHAR(60) NULL,
    ref_table VARCHAR(80) NULL,
    ref_id INTEGER NULL,
    dedupe_key VARCHAR(120) NULL,
    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_sys_notif_user_unread
    ON sys_notification (user_id, is_read, created_at DESC);
CREATE INDEX IF NOT EXISTS idx_sys_notif_user_dedupe
    ON sys_notification (user_id, dedupe_key);

COMMIT;
