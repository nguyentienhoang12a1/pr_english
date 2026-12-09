<?php
    include "./partials/header.php";

?>

<main>
    <!-- Vùng hiển thị biểu ngữ chính -->
    <section class="hero-section">
        <h1 class="hero-title">Nền tảng học tiếng Anh thông minh</h1>
        <p class="hero-subtitle">Luyện thi TOEIC, mở rộng vốn từ vựng và làm trắc nghiệm mỗi ngày để đạt mục tiêu của bạn</p>
        <a href="danh_sach_de.php" class="btn btn-primary hero-btn">Bắt đầu thi thử TOEIC →</a>
    </section>

    <!-- Danh sách các khóa học -->
    <section class="container section-padding">
        <div class="section-header">
            <h2 class="section-title">Khám phá các khóa học</h2>
            <p class="section-sub">Từ vựng chuyên ngành và bài tập trắc nghiệm bám sát thực tế</p>
        </div>

        <div class="course-grid">
            
                <div class="glass course-card">
                    <div class="course-card-img-wrap">
                        <img class="course-card-img" onerror="this.src='https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=600&q=80'">
                    </div>
                    
                    <div class="course-card-body">
                        <?php if(!empty($kh['trinh_do'])): ?>
                            <span class="course-badge">Trình độ: </span>
                        <?php endif; ?>
                        
                        <h3 class="course-title"></h3>
                        <p class="course-desc">
                            
                        </p>
                    </div>

                    <div class="course-card-footer">
                        <a class="btn btn-ghost btn-block-sm">Từ vựng</a>
                        <a  class="btn btn-primary btn-block-sm"> TN</a>
                    </div>
                </div>
            
        </div>
    </section>
</main>

<?php
    include "./partials/footer.php";

?>