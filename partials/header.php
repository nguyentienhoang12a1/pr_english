<?php
    include "config.php";

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wordgaze - Học Tiếng Anh</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="gradient-mesh">
<nav class="nav glass">
    <div class="container nav-inner">
        <a href="index.php" class="logo">
            <img src="assets/uploads/logo.jpg" alt="Logo" class="logo-img"> WORDGAZE
        </a>
        
        <div class="nav-links" data-nav-links>
            <a href="index.php" >Trang chủ</a>
            <a href="courses.php" >Khóa học</a>
            <a href="danh_sach_de.php" >Luyện thi TOEIC</a>

            <a href="luyen_tap.php"  >Luyện Tập</a>

            
            <!-- Khu vực quản trị dành riêng cho Admin -->
            
                <a href="admin_de_thi.php" >QL Đề thi</a>
                <a href="admin_khoa_hoc.php" >QL Khóa học</a>
            
        </div>
        
        <div class="nav-actions">
            <!-- Nút chuyển đổi giao diện sáng/tối -->
            <button type="button" class="icon-btn" data-toggle-dark title="Giao diện tối/sáng">🌙</button>
            
            <div class="user-dropdown">
                    <a href="ho_so.php" class="btn btn-ghost btn-sm">
                        👤 Chào, <strong>Hoang</strong>
                    </a>
                    
                    <!-- Menu xổ xuống khi hover -->
                    <div class="dropdown-menu glass">
                        <a href="ho_so.php">Hồ sơ cá nhân</a>
                        <a href="php/close_session.php" class="text-danger">Đăng xuất</a>
                    </div>
                </div>

                <a href="login.php" class="btn btn-primary btn-sm">Đăng nhập</a>
            
            <button class="icon-btn menu-toggle" data-menu-toggle>☰</button>
        </div>
    </div>
</nav>