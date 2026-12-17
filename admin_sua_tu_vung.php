
<!-- Header -->
<?php
    include "./partials/header.php";

?>


<main class="container admin-container-sm">
    <div class="breadcrumb mb-2">
        <a href="admin_khoa_hoc.html">← Quản lý khóa học</a>
        <span style="color: hsl(var(--muted));">/</span>
        <span style="font-weight: 600; color: hsl(var(--fg));">Sửa từ vựng</span>
    </div>

    <div class="glass glass-panel">
        <h2 class="panel-title">Chỉnh sửa từ vựng #1</h2>

        <form action="" method="POST">
            <div class="form-row">
                <div class="form-col form-group">
                    <label class="form-label">Từ tiếng Anh</label>
                    <input type="text" name="tu_ta" value="Hello" required>
                </div>

                <div class="form-col form-group">
                    <label class="form-label">Phiên âm (IPA)</label>
                    <input type="text" name="phien_am" placeholder="VD: hɛˈloʊ" value="həˈləʊ">
                </div>

                <div class="form-col-sm form-group">
                    <label class="form-label">Loại từ</label>
                    <input type="text" name="loai_tu" placeholder="VD: (n), (v)..." value="(interj)" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nghĩa tiếng Việt</label>
                <input type="text" name="nghia_tv" value="Xin chào" required>
            </div>

            <div class="form-group">
                <label class="form-label">Câu ví dụ minh họa</label>
                <textarea name="vi_du" class="textarea-lg" placeholder="Nhập câu ví dụ để giúp học viên dễ nhớ hơn...">Hello, how are you?</textarea>
            </div>

            <div class="form-action">
                <button type="submit" name="luu_tu_vung" value="1" class="btn btn-primary btn-block">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</main>

<!-- Footer -->
<?php
    include "./partials/footer.php";

?>
