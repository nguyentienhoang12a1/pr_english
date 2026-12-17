<?php
    include "config.php";
    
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
            

            <!-- Biểu mẫu đăng nhập -->
            <div class="auth-panel active" data-auth="login">
                <h2>Chào mừng trở lại</h2>
                <p class="sub">Đăng nhập để tiếp tục ôn luyện</p>
                <form action="php/login_user.php" method="POST">
                    <div class="field has-icon">
                        <span class="icon">✉️</span>
                        <input type="email" name="em" placeholder="Email" value="" required>
                    </div>
                    
                    <div class="field has-icon">
                        <span class="icon">🔒</span>
                        <input type="password" name="mk" id="mk_dn" placeholder="Mật khẩu" required>
                        <button type="button" class="eye-btn" onclick="ht_mk('mk_dn', this)">👁️</button>
                    </div>
                    
                    <label class="cb-container">
                        <input type="checkbox" name="nho_tk" value="1" <?= !empty($em_luu) ? 'checked' : '' ?>> Ghi nhớ tài khoản
                    </label>

                    <button type="submit" class="btn btn-primary">Đăng nhập →</button>
                </form>
                <div class="divider"><span>hoặc</span></div>
                <p class="switch">Chưa có tài khoản? <a href="#" data-switch-auth="register">Đăng ký</a></p>
            </div>

            <!-- Biểu mẫu đăng ký -->
            <div class="auth-panel" data-auth="register">
                <h2>Tạo tài khoản</h2>
                <p class="sub">Bắt đầu hành trình chinh phục TOEIC</p>
                <form action="php/register_user.php" method="POST">
                    <div class="field has-icon"><span class="icon">👤</span><input type="text" name="t" placeholder="Tên" required></div>
                    <div class="field has-icon"><span class="icon">👤</span><input type="text" name="h" placeholder="Họ" required></div>
                    <div class="field has-icon"><span class="icon">✉️</span><input type="email" name="em" placeholder="Email" required></div>
                    <div class="field has-icon"><span class="icon">🆔</span><input type="text" name="tdn" placeholder="Tên đăng nhập" required></div>
                    
                    <div class="field has-icon">
                        <span class="icon">🔒</span>
                        <input type="password" name="mk" id="mk_dk" placeholder="Mật khẩu" required>
                        <button type="button" class="eye-btn" onclick="ht_mk('mk_dk', this)">👁️</button>
                    </div>

                    <button type="submit" class="btn btn-primary">Đăng ký →</button>
                </form>
                <div class="divider"><span>hoặc</span></div>
                <p class="switch">Đã có tài khoản? <a href="#" data-switch-auth="login">Đăng nhập</a></p>
            </div>
            
        </div>
    </div>
</div>
</body>
</html>


