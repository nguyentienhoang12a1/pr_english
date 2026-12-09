<?php
    include "./partials/header.php";

?>

<main class="container" style="padding-top:3rem; min-height: 70vh;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 class="section-title">⚙ Quản lý Đề thi TOEIC</h1>
        <a href="admin_them_de.php" class="btn btn-primary">➕ Thêm Đề Mới</a>
    </div>

    <div class="glass" style="border:1px solid hsl(var(--border)); border-radius: 1rem; overflow: hidden;">

        <table style="width: 100%; border-collapse: collapse; text-align: left;">

            <thead>
                <tr style="background: hsl(var(--secondary)); border-bottom: 2px solid hsl(var(--border));">
                    <th style="padding: 1rem;">ID</th>
                    <th style="padding: 1rem;">Tên Đề Thi</th>
                    <th style="padding: 1rem;">Thời gian</th>
                    <th style="padding: 1rem;">Trạng thái</th>
                    <th style="padding: 1rem; text-align: right;">Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <tr style="border-bottom: 1px solid hsl(var(--border));">
                    <td style="padding: 1rem;">#1</td>

                    <td style="padding: 1rem; font-weight: 600; color: hsl(var(--primary));">
                        Đề thi TOEIC mẫu
                    </td>

                    <td style="padding: 1rem;">120 phút</td>

                    <td style="padding: 1rem;">
                        <span style="background: #dcfce7; color: #16a34a; padding: 0.25rem 0.5rem; border-radius: 0.5rem; font-size: 0.8rem;">
                            Đã xuất bản
                        </span>
                    </td>

                    <td style="padding: 1rem; text-align: right; display: flex; gap: 0.5rem; justify-content: flex-end;">

                        <a href="admin_sua_de.php?id=1" class="btn btn-ghost" style="padding: 0.4rem 0.8rem;">
                            Sửa
                        </a>

                        <form method="POST" action="php/duyet_de.php"
                            onsubmit="return confirm('Bạn có chắc chắn muốn duyệt đề thi này không?');"
                            style="display:inline;">

                            <input type="hidden" name="id_de" value="1">

                            <button type="submit" class="btn btn-ghost"
                                style="padding:0.4rem 0.8rem; color:#16a34a;">
                                Duyệt
                            </button>

                        </form>

                        <form method="POST" action="php/xoa_de.php"
                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa đề thi này không? Toàn bộ câu hỏi bên trong sẽ bị xóa theo!');"
                            style="display:inline;">

                            <input type="hidden" name="id_de" value="1">

                            <button type="submit" class="btn btn-ghost"
                                style="padding: 0.4rem 0.8rem; color: #dc2626;">
                                Xóa
                            </button>

                        </form>

                    </td>
                </tr>
            </tbody>

        </table>

    </div>

</main>

<?php
    include "./partials/footer.php";

?>