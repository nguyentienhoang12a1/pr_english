<?php
    include "./partials/header.php";

?>

<main class="container" style="padding-top:3rem; min-height:70vh;">

    <!-- TIÊU ĐỀ -->
    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:2rem;
    ">
        <div>
            <h1 class="section-title">🎯 Luyện tập TOEIC</h1>

            <p class="section-sub" style="margin-top:0.5rem;">
                Luyện tập từng câu không giới hạn. Bạn có thể dừng phiên bất cứ lúc nào.
            </p>
        </div>
    </div>

    <!-- KHU VỰC LUYỆN TẬP -->
    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));
        gap:1.5rem;
    ">

        <!-- ==================== NGHE ==================== -->
        <div class="glass" style="border:1px solid hsl(var(--border)); border-radius:1rem;overflow:hidden;">

            <!-- HEADER -->
            <div style="
                padding:1.5rem;
                background:hsl(var(--secondary));
                border-bottom:2px solid hsl(var(--border));
            ">

                <div style="display:flex; align-items:center; gap:1rem;">

                    <div style="
                        width:3rem;
                        height:3rem;
                        border-radius:0.75rem;
                        background:#dbeafe;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size:1.5rem;
                    ">
                        🎧
                    </div>

                    <div>
                        <h2 style="margin:0; font-size:1.25rem;">
                            Nghe
                        </h2>

                        <div style="
                            color:hsl(var(--muted));
                            font-size:0.85rem;
                            margin-top:0.25rem;
                        ">
                            Listening Practice
                        </div>
                    </div>

                </div>
            </div>

            <!-- NỘI DUNG -->
            <div style="padding:1.5rem;">

                <!-- THỐNG KÊ -->
                <div style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:1rem;
                    margin-bottom:1.5rem;
                ">

                    <div style="
                        padding:1rem;
                        background:hsl(var(--bg));
                        border:1px solid hsl(var(--border));
                        border-radius:0.75rem;
                    ">
                        <div style="color:hsl(var(--muted)); font-size:0.8rem; margin-bottom:0.25rem;">
                            Câu hỏi đã xem
                        </div>

                        <strong style="font-size:1.4rem;">0</strong>
                    </div>

                    <div style="
                        padding:1rem;
                        background:hsl(var(--bg));
                        border:1px solid hsl(var(--border));
                        border-radius:0.75rem;
                    ">
                        <div style="color:hsl(var(--muted)); font-size:0.8rem; margin-bottom:0.25rem;">
                            TB thời gian TL
                        </div>

                        <strong style="font-size:1.4rem;">0s</strong>
                    </div>

                    <div style="
                        padding:1rem;
                        background:hsl(var(--bg));
                        border:1px solid hsl(var(--border));
                        border-radius:0.75rem;
                    ">
                        <div style="color:hsl(var(--muted)); font-size:0.8rem; margin-bottom:0.25rem;">
                            Tổng thời gian
                        </div>

                        <strong style="font-size:1.4rem;">0s</strong>
                    </div>

                    <div style="
                        padding:1rem;
                        background:hsl(var(--bg));
                        border:1px solid hsl(var(--border));
                        border-radius:0.75rem;
                    ">
                        <div style="color:hsl(var(--muted)); font-size:0.8rem; margin-bottom:0.25rem;">
                            Trạng thái
                        </div>

                        <strong style="font-size:1.1rem; color:#16a34a;">
                            Sẵn sàng
                        </strong>
                    </div>

                </div>

                <!-- NÚT BẮT ĐẦU -->
                <form action="./php/bat_dau_luyen_tap.php" method="POST">

                    <input type="hidden" name="loai" value="nghe">

                    <button
                        type="submit"
                        class="btn btn-primary"
                        style="width:100%; justify-content:center; height:3rem;"
                    >
                        🎧 Bắt đầu luyện nghe
                    </button>

                </form>

            </div>
        </div>

        <!-- ==================== ĐỌC ==================== -->
        <div class="glass" style="border:1px solid hsl(var(--border)); border-radius:1rem; overflow:hidden;">

            <!-- HEADER -->
            <div style="
                padding:1.5rem;
                background:hsl(var(--secondary));
                border-bottom:2px solid hsl(var(--border));
            ">

                <div style="display:flex; align-items:center; gap:1rem;">

                    <div style="
                        width:3rem;
                        height:3rem;
                        border-radius:0.75rem;
                        background:#fef3c7;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size:1.5rem;
                    ">
                        📖
                    </div>

                    <div>
                        <h2 style="margin:0; font-size:1.25rem;">
                            Đọc
                        </h2>

                        <div style="
                            color:hsl(var(--muted));
                            font-size:0.85rem;
                            margin-top:0.25rem;
                        ">
                            Reading Practice
                        </div>
                    </div>

                </div>
            </div>

            <!-- NỘI DUNG -->
            <div style="padding:1.5rem;">

                <!-- THỐNG KÊ -->
                <div style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:1rem;
                    margin-bottom:1.5rem;
                ">

                    <div style="
                        padding:1rem;
                        background:hsl(var(--bg));
                        border:1px solid hsl(var(--border));
                        border-radius:0.75rem;
                    ">
                        <div style="color:hsl(var(--muted)); font-size:0.8rem; margin-bottom:0.25rem;">
                            Câu hỏi đã xem
                        </div>

                        <strong style="font-size:1.4rem;">0</strong>
                    </div>

                    <div style="
                        padding:1rem;
                        background:hsl(var(--bg));
                        border:1px solid hsl(var(--border));
                        border-radius:0.75rem;
                    ">
                        <div style="color:hsl(var(--muted)); font-size:0.8rem; margin-bottom:0.25rem;">
                            TB thời gian TL
                        </div>

                        <strong style="font-size:1.4rem;">0s</strong>
                    </div>

                    <div style="
                        padding:1rem;
                        background:hsl(var(--bg));
                        border:1px solid hsl(var(--border));
                        border-radius:0.75rem;
                    ">
                        <div style="color:hsl(var(--muted)); font-size:0.8rem; margin-bottom:0.25rem;">
                            Tổng thời gian
                        </div>

                        <strong style="font-size:1.4rem;">0s</strong>
                    </div>

                    <div style="
                        padding:1rem;
                        background:hsl(var(--bg));
                        border:1px solid hsl(var(--border));
                        border-radius:0.75rem;
                    ">
                        <div style="color:hsl(var(--muted)); font-size:0.8rem; margin-bottom:0.25rem;">
                            Trạng thái
                        </div>

                        <strong style="font-size:1.1rem; color:#16a34a;">
                            Sẵn sàng
                        </strong>
                    </div>

                </div>

                <!-- NÚT BẮT ĐẦU -->
                <form action="./php/bat_dau_luyen_tap.php" method="POST">

                    <input type="hidden" name="loai" value="doc">

                    <button
                        type="submit"
                        class="btn btn-primary"
                        style="width:100%; justify-content:center; height:3rem;"
                    >
                        📖 Bắt đầu luyện đọc
                    </button>

                </form>

            </div>
        </div>

    </div>

    <!-- ==================== LỊCH SỬ LUYỆN TẬP ==================== -->

    <div style="margin-top:3rem;">

        <h2 style="margin-bottom:0.5rem; font-size:1.5rem;">
            📋 Lịch sử luyện tập
        </h2>

        <p style="color:hsl(var(--muted)); margin-bottom:1.5rem;">
            Các phiên luyện tập trước đây của bạn.
        </p>

        <!-- DANH SÁCH LỊCH SỬ -->
        <div style="
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
            gap:1.5rem;
        ">

            <div class="card glass" style="
                border:1px solid hsl(var(--border));
                border-radius:1rem;
                padding:1.5rem;
            ">

                <h3 style="margin-bottom:0.75rem;">
                    🎧 Luyện nghe
                </h3>

                <p style="color:hsl(var(--muted)); margin-bottom:0.5rem;">
                    📌 Part 1
                </p>

                <p style="color:hsl(var(--muted)); margin-bottom:1rem;">
                    📅 Ngày luyện tập
                </p>

                <div style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:0.75rem;
                ">

                    <div style="padding:0.8rem; background:hsl(var(--bg)); border-radius:0.6rem;">
                        <small>Số câu</small>
                        <strong style="display:block; font-size:1.2rem;">0</strong>
                    </div>

                    <div style="padding:0.8rem; background:#dcfce7; border-radius:0.6rem;">
                        <small style="color:#15803d;">Đúng</small>
                        <strong style="display:block; color:#15803d; font-size:1.2rem;">0</strong>
                    </div>

                    <div style="padding:0.8rem; background:#fee2e2; border-radius:0.6rem;">
                        <small style="color:#b91c1c;">Sai</small>
                        <strong style="display:block; color:#b91c1c; font-size:1.2rem;">0</strong>
                    </div>

                    <div style="padding:0.8rem; background:#f3f4f6; border-radius:0.6rem;">
                        <small style="color:#6b7280;">Bỏ qua</small>
                        <strong style="display:block; color:#6b7280; font-size:1.2rem;">0</strong>
                    </div>

                </div>

            </div>

        </div>

    </div>

</main>

<?php
    include "./partials/footer.php";

?>