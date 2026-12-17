<?php
    require_once __DIR__ . "/../php/config.php";

    session_start();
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
            <a href="../index.php" >Trang chủ</a>
            <a href="../courses.php" >Khóa học</a>
            <a href="../danh_sach_de.php" >Luyện thi TOEIC</a>

            <a href="../luyen_tap.php"  >Luyện Tập</a>

            
            <!-- Khu vực quản trị dành riêng cho Admin -->
            <?php
                if ($_SESSION['VaiTro'] == 1){
                    echo '<a href="../admin_de_thi.php" >QL Đề thi</a>';
                    echo '<a href="../admin_khoa_hoc.php" >QL Khóa học</a>';
                }
            ?>

            
        </div>
        
        <div class="nav-actions">
            
            <div class="user-dropdown">
                    <a href="ho_so.php" class="btn btn-ghost btn-sm">
                        👤 Chào, <strong><?php echo  $_SESSION['Ten']?> </strong>
                    </a>
                    
                    <!-- Menu xổ xuống khi hover -->
                    <div class="dropdown-menu glass">
                        <a href="../ho_so.php">Hồ sơ cá nhân</a>
                        
                        <?php
                            if (isset($_SESSION['TenDangNhap'])){
                                echo '<a href="../login.php" class="text-danger">Đăng xuất</a>';
                            }
                            else {
                                echo '<a href="login.php" class="btn btn-primary btn-sm"  >Đăng nhập</a>';
                            }
                        ?>
                        
                    </div>
                </div>
                
            
            <button class="icon-btn menu-toggle" data-menu-toggle>☰</button>
        </div>
    </div>
</nav>