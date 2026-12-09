<?php
    include "./partials/header.php";

?>

<main class="container admin-container admin-container-sm">

    <div class="breadcrumb" style="margin-bottom: 2rem;">
        <a href="admin_de_thi.php" class="course-desc">← Quay lại quản lý đề thi</a>
    </div>

    <h1 class="section-title" style="margin-bottom: 2rem;">
        ➕ Tạo khung đề thi mới
    </h1>

    <div class="glass" style="padding: 2.5rem; border-radius: 1rem; box-shadow: var(--shadow-soft);">

        <form action="php/xuly_them_de.php" method="POST">

            <div class="field">
                <label>Tên đề thi (VD: ETS TOEIC 2024 Test 1)</label>
                <input type="text" name="td" placeholder="Nhập tên đề thi..." required>
            </div>

            <div class="form-row">

                <div class="field form-col">
                    <label>Thời gian thi (Phút)</label>
                    <input type="number" name="tg" value="120" required>
                </div>

                <div class="field form-col">
                    <label>Năm xuất bản</label>
                    <input type="number" name="nxb" value="2026" required>
                </div>

            </div>

            <button type="submit" class="btn btn-primary form-action">
                Khởi tạo đề thi →
            </button>

        </form>

    </div>

</main>

<?php
    include "./partials/footer.php";

?>