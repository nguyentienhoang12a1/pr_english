<?php require __DIR__ . '/partials/header.php'; ?>

<main class="container" style="padding-top:2rem; min-height: 70vh;">

    <div class="breadcrumb">
        <a href="admin_de_thi.php">← Quay lại danh sách đề</a>
    </div>

    <div style="margin-bottom: 2rem;">
        <h1 class="section-title">Chỉnh sửa: ETS TOEIC 2024 Test 1</h1>
        <p class="section-sub">
            Tổng số câu hỏi hiện tại: <strong>0/200</strong>
        </p>
    </div>

    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">

        <!-- THÊM TỪNG CÂU THỦ CÔNG -->
        <div class="glass" style="flex: 1; min-width: 300px; padding: 2rem; border-radius: 1rem; border: 1px solid hsl(var(--border));">

            <h3 style="margin-bottom: 1.5rem; color: hsl(var(--primary));">
                ✍️ Thêm từng câu (Thủ công)
            </h3>

            <form action="php/xuly_them_cau_thu_cong.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id_de" value="1">

                <div class="field" style="margin-bottom: 1rem;">
                    <label style="display:block; font-weight: 600; margin-bottom: 0.5rem;">
                        Part (Phần thi)
                    </label>

                    <select name="p" id="part_select" required style="width:100%; padding: 0.75rem; border-radius:0.5rem; border: 1px solid hsl(var(--border)); background: #fff;">

                        <optgroup label="Phần Nghe (Listening) - 100 câu">
                            <option value="1">Part 1: 6 câu (Mô tả tranh)</option>
                            <option value="2">Part 2: 25 câu (Hỏi - Đáp)</option>
                            <option value="3">Part 3: 39 câu (Đoạn hội thoại)</option>
                            <option value="4">Part 4: 30 câu (Bài độc thoại)</option>
                        </optgroup>

                        <optgroup label="Phần Đọc (Reading) - 100 câu">
                            <option value="5">Part 5: 30 câu (Điền vào câu)</option>
                            <option value="6">Part 6: 16 câu (Điền vào đoạn văn)</option>
                            <option value="7">Part 7: 54 câu (Đọc hiểu đoạn văn)</option>
                        </optgroup>

                    </select>
                </div>

                <!-- CHỌN SỐ CÂU -->
                <div id="chon_so_cau" style="display:none; margin-bottom:1rem;">

                    <label style="display:block; font-weight:600; margin-bottom:0.5rem;">
                        Số câu của bài đọc
                    </label>

                    <select id="so_cau" name="so_cau" style="width:100%; padding:0.75rem; border-radius:0.5rem;">
                        <option value="2">2 câu</option>
                        <option value="3">3 câu</option>
                        <option value="4">4 câu</option>
                        <option value="5">5 câu</option>
                    </select>

                </div>

                <div class="field" style="margin-bottom: 1rem;">

                    <label style="display:block; font-weight: 600; margin-bottom: 0.5rem;">
                        Đoạn văn dài (Dành cho Part 6, 7)
                    </label>

                    <textarea name="dv" rows="4" style="width:100%; padding: 0.75rem; border-radius:0.5rem; border: 1px solid hsl(var(--border));"></textarea>

                </div>

                <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">

                    <div class="field" style="flex: 1;">

                        <label style="display:block; font-weight: 600; margin-bottom: 0.5rem;">
                            File Âm thanh (mp3)
                        </label>

                        <input type="file" name="f_audio" accept="audio/*" style="width:100%; padding: 0.5rem; background: #fff; border-radius: 0.5rem; border: 1px solid hsl(var(--border));">

                    </div>

                    <div class="field" style="flex: 1;">

                        <label style="display:block; font-weight: 600; margin-bottom: 0.5rem;">
                            Hình ảnh (jpg/png)
                        </label>

                        <input type="file" name="f_anh" accept="image/*" style="width:100%; padding: 0.5rem; background: #fff; border-radius: 0.5rem; border: 1px solid hsl(var(--border));">

                    </div>

                </div>

                <!-- DANH SÁCH CÂU HỎI -->
                <div id="danh_sach_cau_hoi"></div>

                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; height: 3rem; font-size: 1.1rem;">
                    Lưu câu hỏi
                </button>

            </form>

        </div>

        <!-- UPLOAD CSV -->
        <div class="glass" style="flex: 1; min-width: 300px; padding: 2rem; border-radius: 1rem; border: 1px solid hsl(var(--border)); align-self: flex-start;">

            <h3 style="margin-bottom: 1.5rem; color: hsl(var(--primary));">
                📁 Upload CSV (Hàng loạt)
            </h3>

            <p style="font-size: 0.9rem; color: hsl(var(--muted)); margin-bottom: 1rem;">
                Chuẩn bị file Excel với 9 cột:
                <strong>Part, Nhóm, Đoạn văn, Nội dung, A, B, C, D, Đáp án</strong>.
            </p>

            <form action="php/xuly_up_csv.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id_de" value="1">

                <div class="field" style="margin-bottom: 1.5rem;">
                    <input type="file" name="f_csv" accept=".csv" required style="width:100%; padding: 0.75rem; border-radius:0.5rem; background: #fff;">
                </div>

                <button type="submit" class="btn btn-ghost" style="width:100%; justify-content:center; border: 1px solid hsl(var(--primary)); color: hsl(var(--primary));">
                    Tiến hành Import
                </button>

            </form>

        </div>

    </div>

    <!-- DANH SÁCH CÂU HỎI -->
    <div class="glass" style="width: 100%; margin-top: 2rem; padding: 2rem; border-radius: 1rem; border: 1px solid hsl(var(--border));">

        <h3 style="margin-bottom:1rem; color:hsl(var(--primary));">
            📋 Danh sách câu hỏi trong đề
        </h3>

        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:1.5rem;">

            <div style="padding:8px 14px; border:1px solid #f59e0b; border-radius:999px; background:#fff; color:#f59e0b; font-weight:600; font-size:0.9rem;">
                Part 1 0/6
            </div>

            <div style="padding:8px 14px; border:1px solid #f59e0b; border-radius:999px; background:#fff; color:#f59e0b; font-weight:600; font-size:0.9rem;">
                Part 2 0/25
            </div>

            <div style="padding:8px 14px; border:1px solid #f59e0b; border-radius:999px; background:#fff; color:#f59e0b; font-weight:600; font-size:0.9rem;">
                Part 3 0/39
            </div>

            <div style="padding:8px 14px; border:1px solid #f59e0b; border-radius:999px; background:#fff; color:#f59e0b; font-weight:600; font-size:0.9rem;">
                Part 4 0/30
            </div>

            <div style="padding:8px 14px; border:1px solid #f59e0b; border-radius:999px; background:#fff; color:#f59e0b; font-weight:600; font-size:0.9rem;">
                Part 5 0/30
            </div>

            <div style="padding:8px 14px; border:1px solid #f59e0b; border-radius:999px; background:#fff; color:#f59e0b; font-weight:600; font-size:0.9rem;">
                Part 6 0/16
            </div>

            <div style="padding:8px 14px; border:1px solid #f59e0b; border-radius:999px; background:#fff; color:#f59e0b; font-weight:600; font-size:0.9rem;">
                Part 7 0/54
            </div>

            <div style="padding:8px 14px; border:1px solid hsl(var(--primary)); border-radius:999px; background:hsl(var(--primary)); color:white; font-weight:bold; margin-left:auto;">
                Tổng 0/200
            </div>

        </div>

        <div style="overflow-x: auto;">

            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem;">

                <thead>
                    <tr style="background: hsl(var(--secondary)); border-bottom: 2px solid hsl(var(--border));">
                        <th style="padding: 1rem; width: 80px;">Part</th>
                        <th style="padding: 1rem;">Nội dung / Trích đoạn</th>
                        <th style="padding: 1rem; width:120px;">Đính kèm</th>
                        <th style="padding: 1rem; text-align: right; width:150px;">Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td colspan="4" style="padding: 2rem; text-align: center; color: hsl(var(--muted));">
                            Chưa có câu hỏi nào.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</main>

<script>
const part = document.getElementById("part_select");
const soCau = document.getElementById("chon_so_cau");
const danhSach = document.getElementById("danh_sach_cau_hoi");
const sl = document.getElementById("so_cau");

/*
|--------------------------------------------------------------------------
| SỐ CÂU HIỆN TẠI / GIỚI HẠN
|--------------------------------------------------------------------------
*/

const demPart = {
    1: 0,
    2: 0,
    3: 0,
    4: 0,
    5: 0,
    6: 0,
    7: 0
};

const gioiHan = {
    1: 6,
    2: 25,
    3: 39,
    4: 30,
    5: 30,
    6: 16,
    7: 54
};

/*
|--------------------------------------------------------------------------
| ẨN PART ĐÃ ĐỦ SỐ CÂU
|--------------------------------------------------------------------------
*/

function capNhatPartDaDay() {

    const options = part.querySelectorAll("option");

    options.forEach(option => {

        const partSo = parseInt(option.value);

        if (!partSo || !gioiHan[partSo]) {
            return;
        }

        if (parseInt(demPart[partSo]) >= parseInt(gioiHan[partSo])) {
            option.disabled = true;
        } else {
            option.disabled = false;
        }

    });

    const optionDangChon = part.options[part.selectedIndex];

    if (optionDangChon && optionDangChon.disabled) {

        let timThay = false;

        for (let i = 0; i < part.options.length; i++) {

            const option = part.options[i];

            if (
                !option.disabled &&
                !option.hidden &&
                option.value !== ""
            ) {

                part.selectedIndex = i;
                timThay = true;
                break;

            }

        }

        if (!timThay) {

            part.selectedIndex = -1;

            danhSach.innerHTML = `
                <div style="
                    margin-top:20px;
                    padding:20px;
                    border-radius:10px;
                    background:#fef2f2;
                    border:1px solid #ef4444;
                    color:#b91c1c;
                    text-align:center;
                    font-weight:600;
                ">
                    ✅ Tất cả Part đã đủ số câu.
                </div>
            `;

            soCau.style.display = "none";

            return;
        }

    }

}

/*
|--------------------------------------------------------------------------
| HIỂN THỊ / ẨN SỐ CÂU CHO PART 7
|--------------------------------------------------------------------------
*/

function capNhatGiaoDien() {

    if (part.value == "7") {
        soCau.style.display = "block";
    } else {
        soCau.style.display = "none";
    }

    taoCauHoi();

}

/*
|--------------------------------------------------------------------------
| TẠO CÁC Ô NHẬP CÂU HỎI
|--------------------------------------------------------------------------
*/

function taoCauHoi() {

    let soLuong = 1;

    switch (part.value) {

        case "3":
        case "4":
            soLuong = 3;
            break;

        case "6":
            soLuong = 4;
            break;

        case "7":
            soLuong = parseInt(sl.value);
            break;

        default:
            soLuong = 1;

    }

    danhSach.innerHTML = "";

    for (let i = 1; i <= soLuong; i++) {

        danhSach.innerHTML += `

        <div style="
            margin-top:20px;
            padding:20px;
            border:1px solid hsl(var(--border));
            border-radius:10px;
        ">

            <h3 style="margin-bottom:1rem;">
                Câu hỏi ${i}
            </h3>

            <div class="field" style="margin-bottom:1rem;">

                <label>Nội dung câu hỏi</label>

                <textarea
                    name="nd[]"
                    rows="2"
                    style="width:100%; padding:0.75rem;"
                ></textarea>

            </div>

            <div style="
                display:grid;
                grid-template-columns:1fr 1fr;
                gap:1rem;
            ">

                <input type="text" name="a[]" placeholder="Đáp án A">
                <input type="text" name="b[]" placeholder="Đáp án B">
                <input type="text" name="c[]" placeholder="Đáp án C">
                <input type="text" name="d[]" placeholder="Đáp án D">

            </div>

            <div style="margin-top:1rem;">

                <label>Đáp án đúng</label>

                <select name="da_dung[]">
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>

            </div>

        </div>

        `;

    }

}

/*
|--------------------------------------------------------------------------
| EVENT
|--------------------------------------------------------------------------
*/

part.addEventListener("change", capNhatGiaoDien);

sl.addEventListener("change", taoCauHoi);

/*
|--------------------------------------------------------------------------
| CHẠY KHI MỞ TRANG
|--------------------------------------------------------------------------
*/

capNhatPartDaDay();

capNhatGiaoDien();

</script>

<?php
    include "./partials/footer.php";

?>