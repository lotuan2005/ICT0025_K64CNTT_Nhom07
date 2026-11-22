-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 19, 2026 lúc 09:01 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quanlykhohangmini`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietphieunhap`
--

CREATE TABLE `chitietphieunhap` (
  `mapn` int(11) NOT NULL,
  `mahang` int(11) NOT NULL,
  `soluongnhap` int(11) NOT NULL,
  `dongianhap` decimal(12,2) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `chitietphieunhap`
--

INSERT INTO `chitietphieunhap` (`mapn`, `mahang`, `soluongnhap`, `dongianhap`) VALUES
(1, 1, 100, 3000.00),
(1, 2, 200, 8000.00),
(2, 3, 30, 120000.00),
(2, 4, 10, 300000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietphieuxuat`
--

CREATE TABLE `chitietphieuxuat` (
  `mapx` int(11) NOT NULL,
  `mahang` int(11) NOT NULL,
  `soluongxuat` int(11) NOT NULL,
  `dongiaxuat` decimal(12,2) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `chitietphieuxuat`
--

INSERT INTO `chitietphieuxuat` (`mapx`, `mahang`, `soluongxuat`, `dongiaxuat`) VALUES
(1, 1, 20, 5000.00),
(1, 2, 20, 10000.00),
(2, 3, 5, 180000.00),
(2, 4, 5, 400000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hanghoa`
--

CREATE TABLE `hanghoa` (
  `mahang` int(11) NOT NULL,
  `tenhang` varchar(150) NOT NULL,
  `maloai` int(11) NOT NULL,
  `donvitinh` varchar(30) NOT NULL,
  `dongia` decimal(12,2) NOT NULL,
  `soluong` int(11) NOT NULL DEFAULT 0,
  `muctontoithieu` int(11) NOT NULL DEFAULT 0,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1
) ;

--
-- Đang đổ dữ liệu cho bảng `hanghoa`
--

INSERT INTO `hanghoa` (`mahang`, `tenhang`, `maloai`, `donvitinh`, `dongia`, `soluong`, `muctontoithieu`, `trangthai`) VALUES
(1, 'Bút bi Thiên Long', 1, 'Cái', 5000.00, 80, 20, 1),
(2, 'Vở học sinh 96 trang', 1, 'Quyển', 12000.00, 180, 50, 1),
(3, 'Chuột không dây', 2, 'Cái', 180000.00, 25, 10, 1),
(4, 'Bàn phím cơ', 2, 'Cái', 450000.00, 5, 10, 1),
(5, 'Màn hình máy tính', 2, 'Cái', 10000000.00, 0, 0, 0),
(6, 'Bìa kẹp', 1, 'Cái', 5000.00, 8, 0, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaihang`
--

CREATE TABLE `loaihang` (
  `maloai` int(11) NOT NULL,
  `tenloai` varchar(100) NOT NULL,
  `mota` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loaihang`
--

INSERT INTO `loaihang` (`maloai`, `tenloai`, `mota`) VALUES
(1, 'Văn phòng phẩm', 'Bút, vở và các dụng cụ học tập, văn phòng.'),
(2, 'Thiết bị điện tử', 'Các thiết bị và phụ kiện điện tử.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhacungcap`
--

CREATE TABLE `nhacungcap` (
  `mancc` int(11) NOT NULL,
  `tenncc` varchar(150) NOT NULL,
  `sdt` varchar(15) DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhacungcap`
--

INSERT INTO `nhacungcap` (`mancc`, `tenncc`, `sdt`, `diachi`, `email`) VALUES
(1, 'Công ty Văn phòng phẩm Hoa Sen', '0241111111', 'Hà Nội', 'hoasen@example.com'),
(2, 'Công ty Thiết bị Minh Long', '0222222222', 'Hải Phòng', 'minhlong@example.com');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieunhap`
--

CREATE TABLE `phieunhap` (
  `mapn` int(11) NOT NULL,
  `mancc` int(11) NOT NULL,
  `matk` int(11) NOT NULL,
  `ngaynhap` datetime NOT NULL,
  `ghichu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieunhap`
--

INSERT INTO `phieunhap` (`mapn`, `mancc`, `matk`, `ngaynhap`, `ghichu`) VALUES
(1, 1, 2, '2026-11-01 08:30:00', 'Nhập văn phòng phẩm: bút bi và vở học sinh.'),
(2, 2, 2, '2026-11-10 09:15:00', 'Nhập thiết bị điện tử và phụ kiện máy tính.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieuxuat`
--

CREATE TABLE `phieuxuat` (
  `mapx` int(11) NOT NULL,
  `matk` int(11) NOT NULL,
  `ngayxuat` datetime NOT NULL,
  `nguoinhan` varchar(100) NOT NULL,
  `ghichu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieuxuat`
--

INSERT INTO `phieuxuat` (`mapx`, `matk`, `ngayxuat`, `nguoinhan`, `ghichu`) VALUES
(1, 2, '2026-11-12 14:00:00', 'Phòng Hành chính', 'Xuất bút và vở phục vụ công việc văn phòng.'),
(2, 2, '2026-11-13 10:30:00', 'Bộ phận Kỹ thuật', 'Xuất chuột và bàn phím phục vụ bộ phận kỹ thuật.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
--

CREATE TABLE `taikhoan` (
  `matk` int(11) NOT NULL,
  `tendangnhap` varchar(50) NOT NULL,
  `matkhau` varchar(255) NOT NULL,
  `hoten` varchar(100) NOT NULL,
  `vaitro` varchar(20) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`matk`, `tendangnhap`, `matkhau`, `hoten`, `vaitro`) VALUES
(1, 'admin', '$2y$12$nC.8n7/M1VBloYoMvh0Sv.Amze/IaK9ZPNcBXWFWkMy8j.TXcP35i', 'Quản trị viên', 'admin'),
(2, 'nv01', '$2y$12$BpEnc6Z8upLcL4.hqKn05e8fm83HFrZyOPaORVnyU8DhmFSRIDRB.', 'Nguyễn Văn An', 'nhanvien');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD PRIMARY KEY (`mapn`,`mahang`),
  ADD KEY `idx_ctpn_mahang` (`mahang`);

--
-- Chỉ mục cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  ADD PRIMARY KEY (`mapx`,`mahang`),
  ADD KEY `idx_ctpx_mahang` (`mahang`);

--
-- Chỉ mục cho bảng `hanghoa`
--
ALTER TABLE `hanghoa`
  ADD PRIMARY KEY (`mahang`),
  ADD KEY `idx_hanghoa_maloai` (`maloai`);

--
-- Chỉ mục cho bảng `loaihang`
--
ALTER TABLE `loaihang`
  ADD PRIMARY KEY (`maloai`);

--
-- Chỉ mục cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  ADD PRIMARY KEY (`mancc`);

--
-- Chỉ mục cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD PRIMARY KEY (`mapn`),
  ADD KEY `idx_phieunhap_mancc` (`mancc`),
  ADD KEY `idx_phieunhap_matk` (`matk`);

--
-- Chỉ mục cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  ADD PRIMARY KEY (`mapx`),
  ADD KEY `idx_phieuxuat_matk` (`matk`);

--
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`matk`),
  ADD UNIQUE KEY `uq_taikhoan_tendangnhap` (`tendangnhap`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `hanghoa`
--
ALTER TABLE `hanghoa`
  MODIFY `mahang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `loaihang`
--
ALTER TABLE `loaihang`
  MODIFY `maloai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `mancc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `mapn` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  MODIFY `mapx` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `matk` int(11) NOT NULL AUTO_INCREMENT;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD CONSTRAINT `fk_ctpn_hanghoa` FOREIGN KEY (`mahang`) REFERENCES `hanghoa` (`mahang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctpn_phieunhap` FOREIGN KEY (`mapn`) REFERENCES `phieunhap` (`mapn`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  ADD CONSTRAINT `fk_ctpx_hanghoa` FOREIGN KEY (`mahang`) REFERENCES `hanghoa` (`mahang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctpx_phieuxuat` FOREIGN KEY (`mapx`) REFERENCES `phieuxuat` (`mapx`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `hanghoa`
--
ALTER TABLE `hanghoa`
  ADD CONSTRAINT `fk_hanghoa_loaihang` FOREIGN KEY (`maloai`) REFERENCES `loaihang` (`maloai`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD CONSTRAINT `fk_phieunhap_nhacungcap` FOREIGN KEY (`mancc`) REFERENCES `nhacungcap` (`mancc`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_phieunhap_taikhoan` FOREIGN KEY (`matk`) REFERENCES `taikhoan` (`matk`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  ADD CONSTRAINT `fk_phieuxuat_taikhoan` FOREIGN KEY (`matk`) REFERENCES `taikhoan` (`matk`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
