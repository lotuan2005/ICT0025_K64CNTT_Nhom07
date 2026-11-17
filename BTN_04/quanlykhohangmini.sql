-- ============================================================================
-- BTN_04 - WEBSITE QUAN LY KHO HANG MINI (NHOM 07)
-- Database: quanlykhohangmini
-- File: quanlykhohangmini.sql
-- Nen tang: MySQL 8.0.16+ / MariaDB 10.2.1+ (de CHECK duoc thuc thi)
--
-- Luu y an toan:
--   * Khong co lenh xoa CSDL hoac bang.
--   * CREATE DATABASE/TABLE IF NOT EXISTS khong xoa du lieu hien co.
--   * Neu CSDL quanlykhohangmini dang ton tai voi cau truc cu, cac lenh
--     CREATE TABLE IF NOT EXISTS se KHONG tu dong sua cot cu. Hay sao luu va
--     import vao mot CSDL rong moi, hoac thuc hien migration co kiem soat.
--   * Hai bang chi tiet dung khoa chinh ghep theo dung ban thiet ke PDF.
--
-- Bao mat mat khau:
--   * Cac tai khoan mau ben duoi luu chuoi bcrypt hash, khong luu mat khau ro.
--   * PHP tao hash bang password_hash($matKhau, PASSWORD_DEFAULT).
--   * PHP kiem tra bang password_verify($matKhauNhap, $dong['matkhau']).
--   * Khong dua mat khau that vao SQL, source code hoac log.
--
-- Nghiep vu:
--   * Xuat kho la xuat hang cho nguoi nhan, khong co thanh toan.
--   * PHP can cap nhat hanghoa.soluong trong cung transaction voi viec luu
--     phieu va chi tiet phieu; kiem tra du ton truoc khi xuat.
--   * Khong tao trigger cap nhat ton kho de tranh cap nhat hai lan neu PHP
--     da thuc hien transaction nghiep vu.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `quanlykhohangmini`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `quanlykhohangmini`;
SET NAMES utf8mb4;

-- ============================================================================
-- 1. LOAI HANG
-- PDF: maLoai, tenLoai, moTa
-- ============================================================================
CREATE TABLE IF NOT EXISTS `loaihang` (
  `maloai` INT NOT NULL AUTO_INCREMENT,
  `tenloai` VARCHAR(100) NOT NULL,
  `mota` VARCHAR(255) NULL,
  PRIMARY KEY (`maloai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. NHA CUNG CAP
-- PDF: maNCC, tenNCC, sdt, diaChi, email
-- ============================================================================
CREATE TABLE IF NOT EXISTS `nhacungcap` (
  `mancc` INT NOT NULL AUTO_INCREMENT,
  `tenncc` VARCHAR(150) NOT NULL,
  `sdt` VARCHAR(15) NULL,
  `diachi` VARCHAR(255) NULL,
  `email` VARCHAR(100) NULL,
  PRIMARY KEY (`mancc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. TAI KHOAN
-- PDF: maTK, tenDangNhap, matKhau, hoTen, vaiTro
-- Khong them cot trangthai ngoai thiet ke.
-- ============================================================================
CREATE TABLE IF NOT EXISTS `taikhoan` (
  `matk` INT NOT NULL AUTO_INCREMENT,
  `tendangnhap` VARCHAR(50) NOT NULL,
  `matkhau` VARCHAR(255) NOT NULL,
  `hoten` VARCHAR(100) NOT NULL,
  `vaitro` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`matk`),
  UNIQUE KEY `uq_taikhoan_tendangnhap` (`tendangnhap`),
  CONSTRAINT `chk_taikhoan_vaitro`
    CHECK (`vaitro` IN ('admin', 'nhanvien'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. HANG HOA
-- PDF: maHang, tenHang, maLoai, donViTinh, donGia, soLuong,
--      mucTonToiThieu
-- ============================================================================
CREATE TABLE IF NOT EXISTS `hanghoa` (
  `mahang` INT NOT NULL AUTO_INCREMENT,
  `tenhang` VARCHAR(150) NOT NULL,
  `maloai` INT NOT NULL,
  `donvitinh` VARCHAR(30) NOT NULL,
  `dongia` DECIMAL(12,2) NOT NULL,
  `soluong` INT NOT NULL DEFAULT 0,
  `muctontoithieu` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`mahang`),
  KEY `idx_hanghoa_maloai` (`maloai`),
  CONSTRAINT `chk_hanghoa_dongia` CHECK (`dongia` >= 0),
  CONSTRAINT `chk_hanghoa_soluong` CHECK (`soluong` >= 0),
  CONSTRAINT `chk_hanghoa_muctontoithieu` CHECK (`muctontoithieu` >= 0),
  CONSTRAINT `fk_hanghoa_loaihang`
    FOREIGN KEY (`maloai`) REFERENCES `loaihang` (`maloai`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. PHIEU NHAP
-- PDF: maPN, maNCC, maTK, ngayNhap DATETIME, ghiChu TEXT
-- ============================================================================
CREATE TABLE IF NOT EXISTS `phieunhap` (
  `mapn` INT NOT NULL AUTO_INCREMENT,
  `mancc` INT NOT NULL,
  `matk` INT NOT NULL,
  `ngaynhap` DATETIME NOT NULL,
  `ghichu` TEXT NULL,
  PRIMARY KEY (`mapn`),
  KEY `idx_phieunhap_mancc` (`mancc`),
  KEY `idx_phieunhap_matk` (`matk`),
  CONSTRAINT `fk_phieunhap_nhacungcap`
    FOREIGN KEY (`mancc`) REFERENCES `nhacungcap` (`mancc`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_phieunhap_taikhoan`
    FOREIGN KEY (`matk`) REFERENCES `taikhoan` (`matk`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. CHI TIET PHIEU NHAP
-- PDF: PK ghep (maPN, maHang); soLuongNhap > 0; donGiaNhap >= 0
-- ============================================================================
CREATE TABLE IF NOT EXISTS `chitietphieunhap` (
  `mapn` INT NOT NULL,
  `mahang` INT NOT NULL,
  `soluongnhap` INT NOT NULL,
  `dongianhap` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`mapn`, `mahang`),
  KEY `idx_ctpn_mahang` (`mahang`),
  CONSTRAINT `chk_ctpn_soluongnhap` CHECK (`soluongnhap` > 0),
  CONSTRAINT `chk_ctpn_dongianhap` CHECK (`dongianhap` >= 0),
  CONSTRAINT `fk_ctpn_phieunhap`
    FOREIGN KEY (`mapn`) REFERENCES `phieunhap` (`mapn`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_ctpn_hanghoa`
    FOREIGN KEY (`mahang`) REFERENCES `hanghoa` (`mahang`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. PHIEU XUAT
-- PDF: maPX, maTK, ngayXuat DATETIME, nguoiNhan NOT NULL, ghiChu TEXT
-- ============================================================================
CREATE TABLE IF NOT EXISTS `phieuxuat` (
  `mapx` INT NOT NULL AUTO_INCREMENT,
  `matk` INT NOT NULL,
  `ngayxuat` DATETIME NOT NULL,
  `nguoinhan` VARCHAR(100) NOT NULL,
  `ghichu` TEXT NULL,
  PRIMARY KEY (`mapx`),
  KEY `idx_phieuxuat_matk` (`matk`),
  CONSTRAINT `fk_phieuxuat_taikhoan`
    FOREIGN KEY (`matk`) REFERENCES `taikhoan` (`matk`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. CHI TIET PHIEU XUAT
-- PDF: PK ghep (maPX, maHang); soLuongXuat > 0; donGiaXuat >= 0
-- ============================================================================
CREATE TABLE IF NOT EXISTS `chitietphieuxuat` (
  `mapx` INT NOT NULL,
  `mahang` INT NOT NULL,
  `soluongxuat` INT NOT NULL,
  `dongiaxuat` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`mapx`, `mahang`),
  KEY `idx_ctpx_mahang` (`mahang`),
  CONSTRAINT `chk_ctpx_soluongxuat` CHECK (`soluongxuat` > 0),
  CONSTRAINT `chk_ctpx_dongiaxuat` CHECK (`dongiaxuat` >= 0),
  CONSTRAINT `fk_ctpx_phieuxuat`
    FOREIGN KEY (`mapx`) REFERENCES `phieuxuat` (`mapx`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_ctpx_hanghoa`
    FOREIGN KEY (`mahang`) REFERENCES `hanghoa` (`mahang`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DU LIEU MAU
-- Ton kho duoc tinh bang tong so luong nhap tru tong so luong xuat:
--   But bi Thien Long:       100 - 20 = 80
--   Vo hoc sinh 96 trang:    200 - 20 = 180
--   Chuot khong day:          30 - 5  = 25
--   Ban phim co:              10 - 5  = 5  (co canh bao ton toi thieu)
-- Cac cau INSERT duoi day bo sung neu chua ton tai de han che trung du lieu
-- khi nap lai tren mot CSDL da co dung cac mau ghi nay.
-- ============================================================================

START TRANSACTION;

-- Loai hang
INSERT INTO `loaihang` (`tenloai`, `mota`)
SELECT 'Văn phòng phẩm', 'Bút, vở và các dụng cụ học tập, văn phòng.'
WHERE NOT EXISTS (
  SELECT 1 FROM `loaihang` WHERE `tenloai` = 'Văn phòng phẩm'
);

INSERT INTO `loaihang` (`tenloai`, `mota`)
SELECT 'Thiết bị điện tử', 'Các thiết bị và phụ kiện điện tử.'
WHERE NOT EXISTS (
  SELECT 1 FROM `loaihang` WHERE `tenloai` = 'Thiết bị điện tử'
);

-- Nha cung cap
INSERT INTO `nhacungcap` (`tenncc`, `sdt`, `diachi`, `email`)
SELECT 'Công ty Văn phòng phẩm Hoa Sen', '0241111111', 'Hà Nội', 'hoasen@example.com'
WHERE NOT EXISTS (
  SELECT 1 FROM `nhacungcap`
  WHERE `tenncc` = 'Công ty Văn phòng phẩm Hoa Sen'
);

INSERT INTO `nhacungcap` (`tenncc`, `sdt`, `diachi`, `email`)
SELECT 'Công ty Thiết bị Minh Long', '0222222222', 'Hải Phòng', 'minhlong@example.com'
WHERE NOT EXISTS (
  SELECT 1 FROM `nhacungcap`
  WHERE `tenncc` = 'Công ty Thiết bị Minh Long'
);

-- Tai khoan mau: hai gia tri matkhau la bcrypt hash, khong phai mat khau ro.
INSERT INTO `taikhoan` (`tendangnhap`, `matkhau`, `hoten`, `vaitro`)
SELECT 'admin', '$2y$12$nC.8n7/M1VBloYoMvh0Sv.Amze/IaK9ZPNcBXWFWkMy8j.TXcP35i',
       'Quản trị viên', 'admin'
WHERE NOT EXISTS (
  SELECT 1 FROM `taikhoan` WHERE `tendangnhap` = 'admin'
);

INSERT INTO `taikhoan` (`tendangnhap`, `matkhau`, `hoten`, `vaitro`)
SELECT 'nv01', '$2y$12$BpEnc6Z8upLcL4.hqKn05e8fm83HFrZyOPaORVnyU8DhmFSRIDRB.',
       'Nguyễn Văn An', 'nhanvien'
WHERE NOT EXISTS (
  SELECT 1 FROM `taikhoan` WHERE `tendangnhap` = 'nv01'
);

-- Lay ma dinh danh theo ten/tai khoan de khong phu thuoc ID tu dong.
SET @ma_loai_vpp := (
  SELECT `maloai` FROM `loaihang`
  WHERE `tenloai` = 'Văn phòng phẩm' ORDER BY `maloai` LIMIT 1
);
SET @ma_loai_dientu := (
  SELECT `maloai` FROM `loaihang`
  WHERE `tenloai` = 'Thiết bị điện tử' ORDER BY `maloai` LIMIT 1
);
SET @ma_ncc_hoasen := (
  SELECT `mancc` FROM `nhacungcap`
  WHERE `tenncc` = 'Công ty Văn phòng phẩm Hoa Sen' ORDER BY `mancc` LIMIT 1
);
SET @ma_ncc_minhlong := (
  SELECT `mancc` FROM `nhacungcap`
  WHERE `tenncc` = 'Công ty Thiết bị Minh Long' ORDER BY `mancc` LIMIT 1
);
SET @ma_tk_nv01 := (
  SELECT `matk` FROM `taikhoan`
  WHERE `tendangnhap` = 'nv01' ORDER BY `matk` LIMIT 1
);

-- Hang hoa: soLuong la ton cuoi ky, da doi chieu voi phieu nhap/xuat mau.
INSERT INTO `hanghoa`
  (`tenhang`, `donvitinh`, `dongia`, `soluong`, `muctontoithieu`, `maloai`)
SELECT 'Bút bi Thiên Long', 'Cái', 5000.00, 80, 20, @ma_loai_vpp
WHERE @ma_loai_vpp IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `hanghoa` WHERE `tenhang` = 'Bút bi Thiên Long');

INSERT INTO `hanghoa`
  (`tenhang`, `donvitinh`, `dongia`, `soluong`, `muctontoithieu`, `maloai`)
SELECT 'Vở học sinh 96 trang', 'Quyển', 12000.00, 180, 50, @ma_loai_vpp
WHERE @ma_loai_vpp IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `hanghoa` WHERE `tenhang` = 'Vở học sinh 96 trang');

INSERT INTO `hanghoa`
  (`tenhang`, `donvitinh`, `dongia`, `soluong`, `muctontoithieu`, `maloai`)
SELECT 'Chuột không dây', 'Cái', 180000.00, 25, 10, @ma_loai_dientu
WHERE @ma_loai_dientu IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `hanghoa` WHERE `tenhang` = 'Chuột không dây');

INSERT INTO `hanghoa`
  (`tenhang`, `donvitinh`, `dongia`, `soluong`, `muctontoithieu`, `maloai`)
SELECT 'Bàn phím cơ', 'Cái', 450000.00, 5, 10, @ma_loai_dientu
WHERE @ma_loai_dientu IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `hanghoa` WHERE `tenhang` = 'Bàn phím cơ');

SET @ma_hang_but := (
  SELECT `mahang` FROM `hanghoa`
  WHERE `tenhang` = 'Bút bi Thiên Long' ORDER BY `mahang` LIMIT 1
);
SET @ma_hang_vo := (
  SELECT `mahang` FROM `hanghoa`
  WHERE `tenhang` = 'Vở học sinh 96 trang' ORDER BY `mahang` LIMIT 1
);
SET @ma_hang_chuot := (
  SELECT `mahang` FROM `hanghoa`
  WHERE `tenhang` = 'Chuột không dây' ORDER BY `mahang` LIMIT 1
);
SET @ma_hang_banphim := (
  SELECT `mahang` FROM `hanghoa`
  WHERE `tenhang` = 'Bàn phím cơ' ORDER BY `mahang` LIMIT 1
);

-- Phieu nhap
INSERT INTO `phieunhap` (`mancc`, `matk`, `ngaynhap`, `ghichu`)
SELECT @ma_ncc_hoasen, @ma_tk_nv01, '2026-11-01 08:30:00',
       'Nhập văn phòng phẩm: bút bi và vở học sinh.'
WHERE @ma_ncc_hoasen IS NOT NULL AND @ma_tk_nv01 IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `phieunhap`
    WHERE `mancc` = @ma_ncc_hoasen AND `matk` = @ma_tk_nv01
      AND `ngaynhap` = '2026-11-01 08:30:00'
  );

INSERT INTO `phieunhap` (`mancc`, `matk`, `ngaynhap`, `ghichu`)
SELECT @ma_ncc_minhlong, @ma_tk_nv01, '2026-11-10 09:15:00',
       'Nhập thiết bị điện tử và phụ kiện máy tính.'
WHERE @ma_ncc_minhlong IS NOT NULL AND @ma_tk_nv01 IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `phieunhap`
    WHERE `mancc` = @ma_ncc_minhlong AND `matk` = @ma_tk_nv01
      AND `ngaynhap` = '2026-11-10 09:15:00'
  );

SET @ma_pn_vpp := (
  SELECT `mapn` FROM `phieunhap`
  WHERE `mancc` = @ma_ncc_hoasen AND `matk` = @ma_tk_nv01
    AND `ngaynhap` = '2026-11-01 08:30:00'
  ORDER BY `mapn` LIMIT 1
);
SET @ma_pn_dientu := (
  SELECT `mapn` FROM `phieunhap`
  WHERE `mancc` = @ma_ncc_minhlong AND `matk` = @ma_tk_nv01
    AND `ngaynhap` = '2026-11-10 09:15:00'
  ORDER BY `mapn` LIMIT 1
);

-- Chi tiet phieu nhap
INSERT INTO `chitietphieunhap` (`mapn`, `mahang`, `soluongnhap`, `dongianhap`)
SELECT @ma_pn_vpp, @ma_hang_but, 100, 3000.00
WHERE @ma_pn_vpp IS NOT NULL AND @ma_hang_but IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `chitietphieunhap`
    WHERE `mapn` = @ma_pn_vpp AND `mahang` = @ma_hang_but
  );

INSERT INTO `chitietphieunhap` (`mapn`, `mahang`, `soluongnhap`, `dongianhap`)
SELECT @ma_pn_vpp, @ma_hang_vo, 200, 8000.00
WHERE @ma_pn_vpp IS NOT NULL AND @ma_hang_vo IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `chitietphieunhap`
    WHERE `mapn` = @ma_pn_vpp AND `mahang` = @ma_hang_vo
  );

INSERT INTO `chitietphieunhap` (`mapn`, `mahang`, `soluongnhap`, `dongianhap`)
SELECT @ma_pn_dientu, @ma_hang_chuot, 30, 120000.00
WHERE @ma_pn_dientu IS NOT NULL AND @ma_hang_chuot IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `chitietphieunhap`
    WHERE `mapn` = @ma_pn_dientu AND `mahang` = @ma_hang_chuot
  );

INSERT INTO `chitietphieunhap` (`mapn`, `mahang`, `soluongnhap`, `dongianhap`)
SELECT @ma_pn_dientu, @ma_hang_banphim, 10, 300000.00
WHERE @ma_pn_dientu IS NOT NULL AND @ma_hang_banphim IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `chitietphieunhap`
    WHERE `mapn` = @ma_pn_dientu AND `mahang` = @ma_hang_banphim
  );

-- Phieu xuat (xuat dung noi bo cho nguoi nhan, khong co thanh toan)
INSERT INTO `phieuxuat` (`matk`, `ngayxuat`, `nguoinhan`, `ghichu`)
SELECT @ma_tk_nv01, '2026-11-12 14:00:00', 'Phòng Hành chính',
       'Xuất bút và vở phục vụ công việc văn phòng.'
WHERE @ma_tk_nv01 IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `phieuxuat`
    WHERE `matk` = @ma_tk_nv01 AND `ngayxuat` = '2026-11-12 14:00:00'
      AND `nguoinhan` = 'Phòng Hành chính'
  );

INSERT INTO `phieuxuat` (`matk`, `ngayxuat`, `nguoinhan`, `ghichu`)
SELECT @ma_tk_nv01, '2026-11-13 10:30:00', 'Bộ phận Kỹ thuật',
       'Xuất chuột và bàn phím phục vụ bộ phận kỹ thuật.'
WHERE @ma_tk_nv01 IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `phieuxuat`
    WHERE `matk` = @ma_tk_nv01 AND `ngayxuat` = '2026-11-13 10:30:00'
      AND `nguoinhan` = 'Bộ phận Kỹ thuật'
  );

SET @ma_px_vpp := (
  SELECT `mapx` FROM `phieuxuat`
  WHERE `matk` = @ma_tk_nv01 AND `ngayxuat` = '2026-11-12 14:00:00'
    AND `nguoinhan` = 'Phòng Hành chính'
  ORDER BY `mapx` LIMIT 1
);
SET @ma_px_dientu := (
  SELECT `mapx` FROM `phieuxuat`
  WHERE `matk` = @ma_tk_nv01 AND `ngayxuat` = '2026-11-13 10:30:00'
    AND `nguoinhan` = 'Bộ phận Kỹ thuật'
  ORDER BY `mapx` LIMIT 1
);

-- Chi tiet phieu xuat
INSERT INTO `chitietphieuxuat` (`mapx`, `mahang`, `soluongxuat`, `dongiaxuat`)
SELECT @ma_px_vpp, @ma_hang_but, 20, 5000.00
WHERE @ma_px_vpp IS NOT NULL AND @ma_hang_but IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `chitietphieuxuat`
    WHERE `mapx` = @ma_px_vpp AND `mahang` = @ma_hang_but
  );

INSERT INTO `chitietphieuxuat` (`mapx`, `mahang`, `soluongxuat`, `dongiaxuat`)
SELECT @ma_px_vpp, @ma_hang_vo, 20, 10000.00
WHERE @ma_px_vpp IS NOT NULL AND @ma_hang_vo IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `chitietphieuxuat`
    WHERE `mapx` = @ma_px_vpp AND `mahang` = @ma_hang_vo
  );

INSERT INTO `chitietphieuxuat` (`mapx`, `mahang`, `soluongxuat`, `dongiaxuat`)
SELECT @ma_px_dientu, @ma_hang_chuot, 5, 180000.00
WHERE @ma_px_dientu IS NOT NULL AND @ma_hang_chuot IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `chitietphieuxuat`
    WHERE `mapx` = @ma_px_dientu AND `mahang` = @ma_hang_chuot
  );

INSERT INTO `chitietphieuxuat` (`mapx`, `mahang`, `soluongxuat`, `dongiaxuat`)
SELECT @ma_px_dientu, @ma_hang_banphim, 5, 400000.00
WHERE @ma_px_dientu IS NOT NULL AND @ma_hang_banphim IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `chitietphieuxuat`
    WHERE `mapx` = @ma_px_dientu AND `mahang` = @ma_hang_banphim
  );

COMMIT;

-- ============================================================================
-- CAC CAU LENH KIEM TRA SAU KHI IMPORT
-- ============================================================================

-- 1. Liet ke cac bang trong CSDL hien tai (CSDL rong moi phai co dung 8 bang).
SHOW TABLES;

SELECT COUNT(*) AS `so_bang_hien_co`
FROM information_schema.tables
WHERE table_schema = DATABASE()
  AND table_type = 'BASE TABLE';

-- 2. Dem so dong cua tung bang.
SELECT 'loaihang' AS `bang`, COUNT(*) AS `so_dong` FROM `loaihang`
UNION ALL SELECT 'nhacungcap', COUNT(*) FROM `nhacungcap`
UNION ALL SELECT 'taikhoan', COUNT(*) FROM `taikhoan`
UNION ALL SELECT 'hanghoa', COUNT(*) FROM `hanghoa`
UNION ALL SELECT 'phieunhap', COUNT(*) FROM `phieunhap`
UNION ALL SELECT 'chitietphieunhap', COUNT(*) FROM `chitietphieunhap`
UNION ALL SELECT 'phieuxuat', COUNT(*) FROM `phieuxuat`
UNION ALL SELECT 'chitietphieuxuat', COUNT(*) FROM `chitietphieuxuat`;

-- 3. Xem toan bo du lieu tung bang.
SELECT * FROM `loaihang` ORDER BY `maloai`;
SELECT * FROM `nhacungcap` ORDER BY `mancc`;
SELECT * FROM `taikhoan` ORDER BY `matk`;
SELECT * FROM `hanghoa` ORDER BY `mahang`;
SELECT * FROM `phieunhap` ORDER BY `mapn`;
SELECT * FROM `chitietphieunhap` ORDER BY `mapn`, `mahang`;
SELECT * FROM `phieuxuat` ORDER BY `mapx`;
SELECT * FROM `chitietphieuxuat` ORDER BY `mapx`, `mahang`;

-- 4. Kiem tra lien ket phieu nhap - nha cung cap - tai khoan - hang hoa.
SELECT pn.`mapn`, pn.`ngaynhap`, ncc.`tenncc`, tk.`hoten`,
       hh.`tenhang`, ct.`soluongnhap`, ct.`dongianhap`
FROM `phieunhap` AS pn
JOIN `nhacungcap` AS ncc ON ncc.`mancc` = pn.`mancc`
JOIN `taikhoan` AS tk ON tk.`matk` = pn.`matk`
JOIN `chitietphieunhap` AS ct ON ct.`mapn` = pn.`mapn`
JOIN `hanghoa` AS hh ON hh.`mahang` = ct.`mahang`
ORDER BY pn.`mapn`, hh.`mahang`;

-- 5. Kiem tra lien ket phieu xuat - tai khoan - hang hoa - nguoi nhan.
SELECT px.`mapx`, px.`ngayxuat`, px.`nguoinhan`, tk.`hoten`,
       hh.`tenhang`, ct.`soluongxuat`, ct.`dongiaxuat`
FROM `phieuxuat` AS px
JOIN `taikhoan` AS tk ON tk.`matk` = px.`matk`
JOIN `chitietphieuxuat` AS ct ON ct.`mapx` = px.`mapx`
JOIN `hanghoa` AS hh ON hh.`mahang` = ct.`mahang`
ORDER BY px.`mapx`, hh.`mahang`;

-- 6. Doi chieu ton kho: soLuong phai bang tong nhap tru tong xuat.
SELECT hh.`mahang`, hh.`tenhang`, hh.`soluong` AS `ton_trong_hanghoa`,
       COALESCE(n.`tongnhap`, 0) AS `tong_nhap`,
       COALESCE(x.`tongxuat`, 0) AS `tong_xuat`,
       COALESCE(n.`tongnhap`, 0) - COALESCE(x.`tongxuat`, 0) AS `ton_tinh_tu_phieu`,
       CASE
         WHEN hh.`soluong` = COALESCE(n.`tongnhap`, 0) - COALESCE(x.`tongxuat`, 0)
           THEN 'KHỚP'
         ELSE 'LỆCH'
       END AS `ket_qua`
FROM `hanghoa` AS hh
LEFT JOIN (
  SELECT `mahang`, SUM(`soluongnhap`) AS `tongnhap`
  FROM `chitietphieunhap`
  GROUP BY `mahang`
) AS n ON n.`mahang` = hh.`mahang`
LEFT JOIN (
  SELECT `mahang`, SUM(`soluongxuat`) AS `tongxuat`
  FROM `chitietphieuxuat`
  GROUP BY `mahang`
) AS x ON x.`mahang` = hh.`mahang`
ORDER BY hh.`mahang`;

-- 7. Canh bao hang hoa co ton bang hoac thap hon muc ton toi thieu.
SELECT `mahang`, `tenhang`, `soluong`, `muctontoithieu`
FROM `hanghoa`
WHERE `soluong` <= `muctontoithieu`
ORDER BY `tenhang`;

-- 8. Cac truy van duoi day phai tra ve 0 dong neu du lieu hop le.
-- Kiem tra ten dang nhap bi trung.
SELECT `tendangnhap`, COUNT(*) AS `so_luong`
FROM `taikhoan`
GROUP BY `tendangnhap`
HAVING COUNT(*) > 1;

-- Kiem tra so luong/ton kho am hoac so luong chi tiet khong hop le.
SELECT 'hanghoa' AS `bang`, `mahang` AS `ma_dong`
FROM `hanghoa`
WHERE `soluong` < 0 OR `muctontoithieu` < 0 OR `dongia` < 0
UNION ALL
SELECT 'chitietphieunhap', `mapn`
FROM `chitietphieunhap`
WHERE `soluongnhap` <= 0 OR `dongianhap` < 0
UNION ALL
SELECT 'chitietphieuxuat', `mapx`
FROM `chitietphieuxuat`
WHERE `soluongxuat` <= 0 OR `dongiaxuat` < 0;

-- Kiem tra orphan (FK khong co ban ghi cha); cac truy van phai rong.
SELECT 'chitietphieunhap -> phieunhap' AS `loi_lien_ket`, ct.`mapn` AS `ma_phieu`
FROM `chitietphieunhap` AS ct
LEFT JOIN `phieunhap` AS p ON p.`mapn` = ct.`mapn`
WHERE p.`mapn` IS NULL
UNION ALL
SELECT 'chitietphieunhap -> hanghoa', ct.`mahang`
FROM `chitietphieunhap` AS ct
LEFT JOIN `hanghoa` AS h ON h.`mahang` = ct.`mahang`
WHERE h.`mahang` IS NULL
UNION ALL
SELECT 'chitietphieuxuat -> phieuxuat', ct.`mapx`
FROM `chitietphieuxuat` AS ct
LEFT JOIN `phieuxuat` AS p ON p.`mapx` = ct.`mapx`
WHERE p.`mapx` IS NULL
UNION ALL
SELECT 'chitietphieuxuat -> hanghoa', ct.`mahang`
FROM `chitietphieuxuat` AS ct
LEFT JOIN `hanghoa` AS h ON h.`mahang` = ct.`mahang`
WHERE h.`mahang` IS NULL;

-- 9. Xem cau truc PK/FK va cac rang buoc cua tung bang khi can doi chieu.
SHOW CREATE TABLE `loaihang`;
SHOW CREATE TABLE `nhacungcap`;
SHOW CREATE TABLE `taikhoan`;
SHOW CREATE TABLE `hanghoa`;
SHOW CREATE TABLE `phieunhap`;
SHOW CREATE TABLE `chitietphieunhap`;
SHOW CREATE TABLE `phieuxuat`;
SHOW CREATE TABLE `chitietphieuxuat`;
