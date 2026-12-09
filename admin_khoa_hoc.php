<?php
    include "./partials/header.php";

?>

<main class="container admin-container">

    <div class="admin-header">
        <h1 class="section-title">Quản lý Khóa học</h1>
        <p class="section-sub">Quản lý danh sách từ vựng và câu hỏi trắc nghiệm của từng khóa</p>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên khóa học</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>#1</td>
                    <td><strong>Khóa học TOEIC cơ bản</strong></td>
                    <td><span class="admin-badge-success">Đang hoạt động</span></td>
                    <td>
                        <a href="admin_chi_tiet_kh.php?id=1" class="btn btn-sm btn-primary">
                            Quản lý nội dung →
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</main>

<?php
    include "./partials/footer.php";

?>