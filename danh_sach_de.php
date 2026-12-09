<?php
    include "./partials/header.php";

?>

<main class="container admin-container">
    <div class="section-header">
        <h1 class="section-title">Kho đề thi TOEIC</h1>
        <p class="section-sub">Chọn một đề thi bên dưới để bắt đầu tính giờ làm bài</p>
    </div>

    <div class="exam-grid">
        <div class="glass exam-card">
            <div class="exam-body-content">
                <div class="exam-meta">
                    <span class="exam-tag">TOEIC Test</span>
                    <span class="exam-year">Năm 2025</span>
                </div>

                <h3 class="exam-title">Tên đề thi TOEIC</h3>

                <p class="exam-info">
                    <span>⏱</span> Thời gian: <strong>120 phút</strong>
                </p>

                <p class="exam-info">
                    <span>📝</span> Số câu hỏi: <strong>200 câu</strong>
                </p>

                <div class="part-practice-section">
                    <div class="part-practice-title">Tùy chọn luyện tập:</div>

                    <form action="luyen_tap_part.php" method="GET" class="custom-practice-form">
                        <input type="hidden" name="id_de" value="">

                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="p[]" value="1" checked> Part 1
                            </label>

                            <label class="checkbox-label">
                                <input type="checkbox" name="p[]" value="2"> Part 2
                            </label>

                            <label class="checkbox-label">
                                <input type="checkbox" name="p[]" value="3"> Part 3
                            </label>

                            <label class="checkbox-label">
                                <input type="checkbox" name="p[]" value="4"> Part 4
                            </label>

                            <label class="checkbox-label">
                                <input type="checkbox" name="p[]" value="5"> Part 5
                            </label>

                            <label class="checkbox-label">
                                <input type="checkbox" name="p[]" value="6"> Part 6
                            </label>

                            <label class="checkbox-label">
                                <input type="checkbox" name="p[]" value="7"> Part 7
                            </label>
                        </div>

                        <div class="time-input-group">
                            <label class="form-label mb-0">Thời gian:</label>
                            <input type="number" name="t" min="0" max="180" value="15" placeholder="Phút">
                            <span class="time-input-hint">phút (Nhập 0 để không đếm ngược)</span>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-ghost btn-block btn-outline-primary">
                                Bắt đầu luyện tập
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="exam-footer">
                <a href="lam_bai_thi.php" class="btn btn-primary btn-block">
                    Làm bài Full Test (120 Phút) →
                </a>
            </div>
        </div>
    </div>
</main>
<?php
    include "./partials/footer.php";

?>