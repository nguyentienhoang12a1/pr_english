<?php
    include "./php/config.php";

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Wordgaze</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Nút thay đổi giao diện -->
<button type="button" class="theme-toggle-btn theme-toggle" data-toggle-dark title="Đổi giao diện">🌙</button>

<div class="auth">
    <div class="auth-brand gradient-mesh">
        <div class="auth-content">
            <img src="assets/uploads/logo.jpg" alt="Logo" class="logo-img">
            <h1><span class="text-gradient">Wordgaze</span></h1>
            <p>Hệ thống ôn luyện và thi thử TOEIC chuyên nghiệp</p>
            <div class="auth-feats">
                <div class="f glass"><div style="font-size:1.5rem">📚</div><p>Đề thi</p></div>
                <div class="f glass"><div style="font-size:1.5rem">⏱️</div><p>Bấm giờ</p></div>
                <div class="f glass"><div style="font-size:1.5rem">🏆</div><p>Điểm số</p></div>
            </div>
        </div>
    </div>
    
    <div class="auth-form gradient-mesh">
        <div class="auth-card glass">

            <!-- Biểu mẫu đăng ký -->
            <div class="auth-panel" data-auth="register">
                <h2>Tạo tài khoản</h2>
                <p class="sub">Bắt đầu hành trình chinh phục TOEIC</p>
                <form action="php/xuly_register.php" method="POST">
                    <div class="field has-icon"><span class="icon">👤</span><input type="text" name="Ten" placeholder="Tên" required></div>
                    <div class="field has-icon"><span class="icon">👤</span><input type="text" name="Ho" placeholder="Họ" required></div>
        
                    <div class="field has-icon"><span class="icon">✉️</span><input type="text" name="TenDangNhap" placeholder="Tên đăng nhập" required></div>
                    
                    <div class="field has-icon">
                        <span class="icon">🔒</span>
                        <input type="password" name="MatKhau"  placeholder="Mật khẩu" required>
                        <button type="button" class="eye-btn" >👁️</button>
                    </div>

                    <button type="submit" class="btn btn-primary">Đăng ký →</button>
                </form>
                <div class="divider"><span>hoặc</span></div>
                <p class="switch">Đã có tài khoản? <a href="./login.php">Đăng nhập</a></p>
            </div>
            
        </div>
    </div>
</div>
</body>
</html>


