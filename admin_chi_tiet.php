
<!-- Header -->
<?php
    include "./partials/header.php";

?>

<main class="container admin-container">
    <div class="breadcrumb mb-2">
        <a href="admin_khoa_hoc.html">← Danh sách khóa học</a>
        <span class="vocab-meta">/</span>
        <span class="form-label mb-0">Tên khóa học</span>
    </div>

    <div class="admin-header">
        <h1 class="section-title">Chi tiết: Tên khóa học</h1>
    </div>

    <h2 class="panel-title">1. Kho từ vựng (2 từ)</h2>
    <div class="admin-table-wrap mb-2">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Từ tiếng Anh</th>
                    <th>Phiên âm</th>
                    <th>Nghĩa tiếng Việt</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Hello</strong>
                        <span class="vocab-type">Danh từ</span>
                    </td>
                    <td class="vocab-pronounce">/həˈləʊ/</td>
                    <td>Xin chào</td>
                    <td>
                        <div class="nav-actions">
                            <a href="#" class="btn btn-sm btn-ghost">Sửa</a>
                            <a href="#" class="btn btn-sm btn-ghost">Xóa</a>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Goodbye</strong>
                        <span class="vocab-type">Danh từ</span>
                    </td>
                    <td class="vocab-pronounce">/ˌɡʊdˈbaɪ/</td>
                    <td>Tạm biệt</td>
                    <td>
                        <div class="nav-actions">
                            <a href="#" class="btn btn-sm btn-ghost">Sửa</a>
                            <a href="#" class="btn btn-sm btn-ghost">Xóa</a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <h2 class="panel-title mt-3">2. Kho trắc nghiệm (2 câu)</h2>
    <div class="admin-table-wrap mb-2">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nội dung câu hỏi</th>
                    <th>Đáp án đúng</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>What does "Hello" mean?</strong>
                    </td>
                    <td>
                        <span class="admin-badge-success">Xin chào</span>
                    </td>
                    <td>
                        <div class="nav-actions">
                            <a href="#" class="btn btn-sm btn-ghost">Sửa</a>
                            <a href="#" class="btn btn-sm btn-ghost">Xóa</a>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>What does "Goodbye" mean?</strong>
                    </td>
                    <td>
                        <span class="admin-badge-success">Tạm biệt</span>
                    </td>
                    <td>
                        <div class="nav-actions">
                            <a href="#" class="btn btn-sm btn-ghost">Sửa</a>
                            <a href="#" class="btn btn-sm btn-ghost">Xóa</a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>

<!-- Footer -->
<?php
    include "./partials/footer.php";

?>
