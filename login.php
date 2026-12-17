<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Wordgaze</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>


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
            
            <div class="auth-panel active" data-auth="login">
                <h2>Chào mừng trở lại</h2>
                <p class="sub">Đăng nhập để tiếp tục ôn luyện</p>
                <form action="php/xuly_login.php" method="POST">
                    <div class="field has-icon">
                        <span class="icon">✉️</span>
                        <input name="TenDangNhap" placeholder="Tên đăng nhập" value="" required>
                    </div>
                    
                    <div class="field has-icon">
                        <span class="icon">🔒</span>
                        <input type="password" name="MatKhau" id="mk_dn" placeholder="Mật khẩu" required>
                        <button type="button" class="eye-btn" >👁️</button>
                    </div>
                    
                    <label class="cb-container">
                        <input type="checkbox" > Ghi nhớ tài khoản
                    </label>

                    <button type="submit" class="btn btn-primary">Đăng nhập →</button>
                </form>
                <div class="divider"><span>hoặc</span></div>
                <p class="switch">Chưa có tài khoản? <a href="./Register.php">Đăng ký</a></p>
            </div>
            
        </div>
    </div>
</div>
</body>
</html>



