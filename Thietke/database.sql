-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 22, 2026 lúc 04:29 PM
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
-- Cơ sở dữ liệu: `quanlykho_mini`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietphieunhap`
--

CREATE TABLE `chitietphieunhap` (
  `maPN` int(11) NOT NULL,
  `maHang` int(11) NOT NULL,
  `soLuongNhap` int(11) NOT NULL,
  `donGiaNhap` decimal(12,2) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `chitietphieunhap`
--

INSERT INTO `chitietphieunhap` (`maPN`, `maHang`, `soLuongNhap`, `donGiaNhap`) VALUES
(1, 1, 100, 23000.00),
(1, 2, 40, 88000.00),
(1, 3, 30, 32000.00),
(2, 13, 25, 105000.00),
(2, 14, 20, 160000.00),
(2, 15, 10, 80000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietphieuxuat`
--

CREATE TABLE `chitietphieuxuat` (
  `maPX` int(11) NOT NULL,
  `maHang` int(11) NOT NULL,
  `soLuongXuat` int(11) NOT NULL,
  `donGiaXuat` decimal(12,2) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `chitietphieuxuat`
--

INSERT INTO `chitietphieuxuat` (`maPX`, `maHang`, `soLuongXuat`, `donGiaXuat`) VALUES
(1, 10, 5, 45000.00),
(1, 13, 2, 120000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hanghoa`
--

CREATE TABLE `hanghoa` (
  `maHang` int(11) NOT NULL,
  `tenHang` varchar(150) NOT NULL,
  `maLoai` int(11) NOT NULL,
  `donViTinh` varchar(30) NOT NULL,
  `donGia` decimal(12,2) NOT NULL DEFAULT 0.00,
  `soLuong` int(11) NOT NULL DEFAULT 0,
  `mucTonToiThieu` int(11) NOT NULL DEFAULT 0,
  `trangThai` tinyint(1) NOT NULL DEFAULT 1
) ;

--
-- Đang đổ dữ liệu cho bảng `hanghoa`
--

INSERT INTO `hanghoa` (`maHang`, `tenHang`, `maLoai`, `donViTinh`, `donGia`, `soLuong`, `mucTonToiThieu`, `trangThai`) VALUES
(1, 'Gạo ST25', 1, 'Kg', 25000.00, 100, 20, 1),
(2, 'Mì tôm Hảo Hảo', 1, 'Thùng', 95000.00, 40, 10, 1),
(3, 'Bánh quy Cosy', 1, 'Hộp', 35000.00, 30, 8, 1),
(4, 'Nồi cơm điện', 2, 'Chiếc', 650000.00, 15, 5, 1),
(5, 'Chảo chống dính', 2, 'Chiếc', 180000.00, 20, 5, 1),
(6, 'Ấm đun siêu tốc', 2, 'Chiếc', 250000.00, 12, 4, 1),
(7, 'Áo thun nam', 3, 'Chiếc', 120000.00, 35, 10, 1),
(8, 'Quần jean', 3, 'Chiếc', 280000.00, 18, 5, 1),
(9, 'Áo khoác nữ', 3, 'Chiếc', 350000.00, 10, 3, 1),
(10, 'Bóng đèn LED', 4, 'Chiếc', 45000.00, 50, 15, 1),
(11, 'Ổ cắm điện', 4, 'Chiếc', 85000.00, 25, 8, 1),
(12, 'Dây điện', 4, 'Mét', 12000.00, 200, 50, 1),
(13, 'Chuột máy tính', 5, 'Chiếc', 120000.00, 25, 8, 1),
(14, 'Bàn phím máy tính', 5, 'Chiếc', 180000.00, 20, 5, 1),
(15, 'Tai nghe có dây', 5, 'Chiếc', 95000.00, 3, 5, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaihang`
--

CREATE TABLE `loaihang` (
  `maLoai` int(11) NOT NULL,
  `tenLoai` varchar(100) NOT NULL,
  `moTa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loaihang`
--

INSERT INTO `loaihang` (`maLoai`, `tenLoai`, `moTa`) VALUES
(1, 'Thực phẩm', 'Các mặt hàng thực phẩm và đồ ăn'),
(2, 'Đồ gia dụng', 'Các vật dụng sử dụng trong gia đình'),
(3, 'Quần áo', 'Các mặt hàng quần áo và trang phục'),
(4, 'Thiết bị điện', 'Các thiết bị và vật tư sử dụng điện'),
(5, 'Thiết bị điện tử', 'Các thiết bị điện tử và phụ kiện công nghệ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhacungcap`
--

CREATE TABLE `nhacungcap` (
  `maNCC` int(11) NOT NULL,
  `tenNCC` varchar(150) NOT NULL,
  `sdt` varchar(15) DEFAULT NULL,
  `diaChi` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhacungcap`
--

INSERT INTO `nhacungcap` (`maNCC`, `tenNCC`, `sdt`, `diaChi`, `email`) VALUES
(1, 'Công ty Thực phẩm Minh Phát', '0912345678', 'Sơn La', 'minhphat@example.com'),
(2, 'Cửa hàng Gia dụng Thành Công', '0987654321', 'Sơn La', 'giadung@example.com'),
(3, 'Công ty May mặc Việt Tiến', '0905123456', 'Hà Nội', 'viettien@example.com'),
(4, 'Cửa hàng Thiết bị điện Tây Bắc', '0978123456', 'Sơn La', 'thietbidien@example.com'),
(5, 'Công ty Điện tử Sao Việt', '0967123456', 'Hà Nội', 'saoviet@example.com');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieunhap`
--

CREATE TABLE `phieunhap` (
  `maPN` int(11) NOT NULL,
  `maNCC` int(11) NOT NULL,
  `maTK` int(11) NOT NULL,
  `ngayNhap` datetime NOT NULL DEFAULT current_timestamp(),
  `ghiChu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieunhap`
--

INSERT INTO `phieunhap` (`maPN`, `maNCC`, `maTK`, `ngayNhap`, `ghiChu`) VALUES
(1, 1, 1, '2026-11-20 08:00:00', 'Nhập hàng thực phẩm mẫu'),
(2, 5, 1, '2026-11-20 09:00:00', 'Nhập hàng điện tử mẫu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieuxuat`
--

CREATE TABLE `phieuxuat` (
  `maPX` int(11) NOT NULL,
  `maTK` int(11) NOT NULL,
  `ngayXuat` datetime NOT NULL DEFAULT current_timestamp(),
  `nguoiNhan` varchar(100) NOT NULL,
  `ghiChu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieuxuat`
--

INSERT INTO `phieuxuat` (`maPX`, `maTK`, `ngayXuat`, `nguoiNhan`, `ghiChu`) VALUES
(1, 2, '2026-11-21 10:00:00', 'Bộ phận hành chính', 'Phiếu xuất hàng mẫu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
--

CREATE TABLE `taikhoan` (
  `maTK` int(11) NOT NULL,
  `tenDangNhap` varchar(50) NOT NULL,
  `matKhau` varchar(255) NOT NULL,
  `hoTen` varchar(100) NOT NULL,
  `vaiTro` varchar(20) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`maTK`, `tenDangNhap`, `matKhau`, `hoTen`, `vaiTro`) VALUES
(1, 'admin', '123456', 'Quản trị viên', 'admin'),
(2, 'nhanvien', '123456', 'Nhân viên kho', 'nhanvien');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD PRIMARY KEY (`maPN`,`maHang`),
  ADD KEY `fk_ctpn_hanghoa` (`maHang`);

--
-- Chỉ mục cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  ADD PRIMARY KEY (`maPX`,`maHang`),
  ADD KEY `fk_ctpx_hanghoa` (`maHang`);

--
-- Chỉ mục cho bảng `hanghoa`
--
ALTER TABLE `hanghoa`
  ADD PRIMARY KEY (`maHang`),
  ADD KEY `idx_hanghoa_maLoai` (`maLoai`),
  ADD KEY `idx_hanghoa_tenHang` (`tenHang`);

--
-- Chỉ mục cho bảng `loaihang`
--
ALTER TABLE `loaihang`
  ADD PRIMARY KEY (`maLoai`),
  ADD UNIQUE KEY `uq_loaihang_tenLoai` (`tenLoai`);

--
-- Chỉ mục cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  ADD PRIMARY KEY (`maNCC`);

--
-- Chỉ mục cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD PRIMARY KEY (`maPN`),
  ADD KEY `fk_phieunhap_nhacungcap` (`maNCC`),
  ADD KEY `fk_phieunhap_taikhoan` (`maTK`);

--
-- Chỉ mục cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  ADD PRIMARY KEY (`maPX`),
  ADD KEY `fk_phieuxuat_taikhoan` (`maTK`);

--
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`maTK`),
  ADD UNIQUE KEY `tenDangNhap` (`tenDangNhap`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `hanghoa`
--
ALTER TABLE `hanghoa`
  MODIFY `maHang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `loaihang`
--
ALTER TABLE `loaihang`
  MODIFY `maLoai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `maNCC` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `maPN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  MODIFY `maPX` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `maTK` int(11) NOT NULL AUTO_INCREMENT;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietphieunhap`
--
ALTER TABLE `chitietphieunhap`
  ADD CONSTRAINT `fk_ctpn_hanghoa` FOREIGN KEY (`maHang`) REFERENCES `hanghoa` (`maHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctpn_phieunhap` FOREIGN KEY (`maPN`) REFERENCES `phieunhap` (`maPN`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `chitietphieuxuat`
--
ALTER TABLE `chitietphieuxuat`
  ADD CONSTRAINT `fk_ctpx_hanghoa` FOREIGN KEY (`maHang`) REFERENCES `hanghoa` (`maHang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctpx_phieuxuat` FOREIGN KEY (`maPX`) REFERENCES `phieuxuat` (`maPX`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `hanghoa`
--
ALTER TABLE `hanghoa`
  ADD CONSTRAINT `fk_hanghoa_loaihang` FOREIGN KEY (`maLoai`) REFERENCES `loaihang` (`maLoai`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD CONSTRAINT `fk_phieunhap_nhacungcap` FOREIGN KEY (`maNCC`) REFERENCES `nhacungcap` (`maNCC`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_phieunhap_taikhoan` FOREIGN KEY (`maTK`) REFERENCES `taikhoan` (`maTK`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `phieuxuat`
--
ALTER TABLE `phieuxuat`
  ADD CONSTRAINT `fk_phieuxuat_taikhoan` FOREIGN KEY (`maTK`) REFERENCES `taikhoan` (`maTK`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
