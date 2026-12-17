<?php
    include "./partials/header.php";

?>

<main class="container profile-container">

    <h1 class="section-title">👤 Hồ sơ cá nhân</h1>
    <p class="section-sub">Quản lý tài khoản và xem lại tiến độ học tập của bạn</p>

    <div class="profile-grid">

        <div class="profile-col">

            <!-- Thông tin cá nhân -->
            <div class="glass glass-panel center">

                <div class="avatar-circle">
                    N
                </div>

                <h2 class="profile-name">Nguyễn Văn A</h2>

                <p class="profile-username">@nguyenvana</p>

                <div class="profile-email">
                    example@gmail.com
                </div>

            </div>

            <!-- Đổi mật khẩu -->
            <div class="glass glass-panel">

                <h3 class="panel-title">🔒 Đổi mật khẩu</h3>

                <form action="" method="POST">

                    <div class="field">
                        <label>Mật khẩu hiện tại</label>
                        <input type="password" name="mk_cu" placeholder="Nhập mật khẩu cũ..." required>
                    </div>

                    <div class="field">
                        <label>Mật khẩu mới</label>
                        <input type="password" name="mk_moi" placeholder="Từ 6 ký tự trở lên..." required minlength="6">
                    </div>

                    <div class="field mb-2">
                        <label>Xác nhận mật khẩu mới</label>
                        <input type="password" name="mk_xac_nhan" placeholder="Nhập lại mật khẩu mới..." required minlength="6">
                    </div>

                    <button type="submit" name="doi_mk" value="1" class="btn btn-primary btn-block">
                        Cập nhật mật khẩu
                    </button>

                </form>

            </div>

        </div>

        <div class="profile-col">

            <!-- Lịch sử luyện tập trắc nghiệm -->
            <div class="glass glass-panel">

                <h3 class="panel-title">📝 Lịch sử luyện tập</h3>

                <div class="history-list">

                    <div class="history-card">

                        <div class="history-header">
                            <h4 class="history-title">Khóa học TOEIC cơ bản</h4>
                            <span class="history-badge">8/10</span>
                        </div>

                        <div class="history-meta">
                            <span>🕒 03/12/2026 - 09:30</span>
                        </div>

                        <div class="history-footer">
                            <a href="xem_lai_tn.php?id=1" class="btn btn-ghost btn-sm">
                                Xem kết quả chi tiết →
                            </a>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Lịch sử thi TOEIC -->
            <div class="glass glass-panel">

                <h3 class="panel-title">📊 Lịch sử thi TOEIC</h3>

                <div class="history-list">

                    <div class="history-card">

                        <div class="history-header">
                            <h4 class="history-title">ETS TOEIC 2024 Test 1</h4>
                            <span class="history-badge">850 điểm</span>
                        </div>

                        <div class="history-meta">
                            <span>🎧 Nghe: <strong>430</strong></span>
                            <span>📖 Đọc: <strong>420</strong></span>
                            <span>🕒 02/12/2026 - 14:30</span>
                        </div>

                        <div class="history-footer">
                            <a href="ket_qua.php?id=1" class="btn btn-ghost btn-sm">
                                Xem kết quả chi tiết →
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>

<?php
    include "./partials/footer.php";

?>