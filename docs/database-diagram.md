# Sơ đồ CSDL — các bảng dữ liệu

Nguồn: `database/taidinhcu-20261104.sql` (PostgreSQL, schema `public`).

![Sơ đồ quan hệ các bảng dữ liệu](database-diagram.png)

Bản vector (không vỡ khi phóng to): [database-diagram.svg](database-diagram.svg). Chi tiết cột ở sơ đồ Mermaid bên dưới.

Phạm vi: chỉ các **bảng dữ liệu nghiệp vụ**. Không đưa vào sơ đồ:

- Bảng danh mục: `dm_*`, `phuongxa` — các cột tham chiếu tới chúng vẫn được giữ, ghi chú `-> dm_xxx`.
- Bảng hệ thống: `auth_*`, `donvi_quanly`, `session`, `migration`, `sys_files`, `activity`, `version`.

Để sơ đồ dễ đọc, mỗi bảng chỉ liệt kê khóa chính, khóa ngoại và các cột nghiệp vụ chính. Các cột kiểm vết (`status`, `created_by`, `created_at`, `updated_by`, `updated_at`) có ở hầu hết các bảng và được lược bỏ.

```mermaid
erDiagram
    %% ===== Dự án =====
    du_an {
        int id PK
        varchar ma
        varchar ten
        varchar chudautu
        varchar loai
        int phuongxa_id FK "-> phuongxa"
        int trangthai_id FK "-> dm_trangthai_da"
        bigint nhucau_canho
        bigint nhucau_nendat
        geometry geom
    }

    duan_dtc {
        int id PK
        varchar ma
        varchar ten
        int chudautu_id
        int phuongxa_id FK "-> phuongxa"
        int trangthai_id FK "-> dm_trangthai_da"
        bigint soho_anhhuong
        bigint nhucau_canho
        bigint nhucau_nendat
        bool truonghop_dacbiet
        geometry geom
    }

    duantdc_px {
        int id PK
        int duan_id FK
        int phuongxa_id FK "-> phuongxa"
        numeric nhucau_canho
        varchar nhucau_nendat
    }

    duandtc_tiendo {
        int id PK
        int duandtc_id FK
        int tiendo_id FK "-> dm_tiendo_dtc"
    }

    %% ===== Quỹ nhà, đất =====
    chung_cu {
        int id PK
        varchar ma_dinhdanh
        varchar ten_chungcu
        varchar diachi
        int duan_id FK
        int phuongxa_id FK "-> phuongxa"
        int nguonvon_id FK "-> dm_nguonvon"
        int tongso_can
        int sotang
        geometry geom
    }

    chungcu_tag {
        int id PK
        int chungcu_id FK
        int tag_id FK "-> dm_tag"
    }

    khu_tdc {
        int id PK
        varchar ma_dinhdanh
        varchar ten_khu
        varchar diachi
        int duan_id FK
        int phuongxa_id FK "-> phuongxa"
        int nguonvon_id FK "-> dm_nguonvon"
        int tongso_can
        geometry geom
    }

    can_ho {
        int id PK
        varchar ch_madinhdanh
        int chungcu_id FK
        int nguoidan_id FK "-> ho_dan"
        int da_boithuong_id FK "-> duan_dtc"
        varchar khoi
        varchar tang
        varchar sohieu_can
        numeric dientich
        int trangthaisudung_id FK "-> dm_trangthaisudung"
        int trangthaiphaply_id FK "-> dm_phaply"
        int tinhtrangvatly_id FK "-> dm_tinhtrang_vatly"
        int tiendo_id FK "-> dm_tiendobotri"
        int hinhthucbotri_id FK "-> dm_hinhthucbotri"
        int dacbiet_id FK "-> dm_duan_dacbiet"
        varchar so_hd
        date ngay_hd
        geometry geom
    }

    can_ho_noxh {
        int id PK
        varchar ch_madinhdanh
        int chungcu_id FK
        int nguoidan_id FK "-> ho_dan"
        varchar khoi
        varchar tang
        varchar sohieu_can
        numeric dientich
        int trangthaisudung_id FK "-> dm_trangthaisudung"
        int trangthaiphaply_id FK "-> dm_phaply"
        int tinhtrangvatly_id FK "-> dm_tinhtrang_vatly"
        int tiendo_id FK "-> dm_tiendobotri"
        int hinhthucbotri_id FK "-> dm_hinhthucbotri"
        int dacbiet_id FK "-> dm_duan_dacbiet"
        varchar so_hd
        date ngay_hd
        geometry geom
    }

    nen_dat {
        int id PK
        varchar nd_madinhdanh
        int khu_tdc_id FK
        int phuongxa_id FK "-> phuongxa"
        varchar soto_bando
        varchar sothua
        numeric dientich
        int trangthaisudung_id FK "-> dm_trangthaisudung"
        int trangthaiphaply_id FK "-> dm_phaply"
        int tiendo_id FK "-> dm_tiendobotri"
        varchar so_hd
        date ngay_hd
        geometry geom
    }

    chuho {
        int id PK
        int canho_id FK "ON DELETE CASCADE"
        int nendat_id FK "ON DELETE CASCADE"
        varchar hoten
        date ngaysinh
        varchar cccd
        varchar sdt
    }

    %% ===== Hộ dân & đợt đăng ký =====
    ho_dan {
        int id PK
        varchar ma_hs
        text ten
        text cccd
        text diachi_giaitoa
        int giaitoa_id FK "-> dm_loaigiaitoa"
        int vitridat_id FK "-> dm_vitridat"
        int hoso_id FK "-> dm_loaihoso"
        numeric tong_dt_thuhoi
        text tieuchuan_tdc
    }

    dot_dangky {
        int id PK
        varchar ten
        date thoihan
        int duan_id FK "-> duan_dtc"
        numeric nhucau_canho
        numeric nhucau_nendat
        float filter_lat
        float filter_lng
        float filter_radius
    }

    dot_hodan {
        int id PK
        int dot_id FK
        int hodan_id FK
    }

    dot_canho {
        int id PK
        int dot_id FK
        int canho_id FK
    }

    dot_nendat {
        int id PK
        int dot_id FK
        int nendat_id FK
    }

    resettlement_process {
        int id PK
        varchar process_id
        int dot_id FK "ON DELETE SET NULL"
        int ho_dan_id FK "ON DELETE SET NULL"
        int canho_id FK
        int nendat_id FK
        text status
        timestamp first_registered_at
    }

    %% ===== Quan hệ =====
    du_an       ||--o{ chung_cu        : "duan_id"
    du_an       ||--o{ khu_tdc         : "duan_id"

    duan_dtc    ||--o{ duantdc_px      : "duan_id"
    duan_dtc    ||--o{ duandtc_tiendo  : "duandtc_id"
    duan_dtc    ||--o{ dot_dangky      : "duan_id"
    duan_dtc    ||--o{ can_ho          : "da_boithuong_id"

    chung_cu    ||--o{ can_ho          : "chungcu_id"
    chung_cu    ||--o{ can_ho_noxh     : "chungcu_id"
    chung_cu    ||--o{ chungcu_tag     : "chungcu_id"
    khu_tdc     ||--o{ nen_dat         : "khu_tdc_id"

    ho_dan      ||--o{ can_ho          : "nguoidan_id"
    ho_dan      ||--o{ can_ho_noxh     : "nguoidan_id"

    can_ho      ||--o{ chuho           : "canho_id"
    nen_dat     ||--o{ chuho           : "nendat_id"

    dot_dangky  ||--o{ dot_hodan       : "dot_id"
    ho_dan      ||--o{ dot_hodan       : "hodan_id"
    dot_dangky  ||--o{ dot_canho       : "dot_id"
    can_ho      ||--o{ dot_canho       : "canho_id"
    dot_dangky  ||--o{ dot_nendat      : "dot_id"
    nen_dat     ||--o{ dot_nendat      : "nendat_id"

    dot_dangky  ||--o{ resettlement_process : "dot_id"
    ho_dan      ||--o{ resettlement_process : "ho_dan_id"
    can_ho      ||--o{ resettlement_process : "canho_id"
    nen_dat     ||--o{ resettlement_process : "nendat_id"
```

## Ghi chú

- Có hai bảng dự án riêng biệt: `du_an` (dự án xây dựng quỹ nhà/đất — cha của `chung_cu`, `khu_tdc`) và `duan_dtc` (dự án đầu tư công có hộ dân bị ảnh hưởng — cha của `dot_dangky`, và được `can_ho.da_boithuong_id` tham chiếu).
- `can_ho_noxh` (nhà ở xã hội) có cấu trúc giống `can_ho`, nhưng không có `da_boithuong_id` và không có bảng `chuho`/`dot_*` nào trỏ tới.
- `chuho` thuộc về **hoặc** một căn hộ (`canho_id`) **hoặc** một nền đất (`nendat_id`).
- `can_ho` và `nen_dat` vẫn còn các cột chủ hộ cũ dạng phẳng (`chuho_1`, `chuho_2`, `cccd_ch1`, …), song song với bảng `chuho` (xem migration `m261103_120000_migrate_old_chuho_data`).
