<?php
    require_once __DIR__ . "/../php/config.php";

    $Loai = $_POST['loai'] ?? "";
    if (!in_array($Loai, ['nghe', 'doc'])){
        die("Loai luyen tap khong hop le");
    }

    if ($Loai === 'nghe') {
        $sql_nhom = "SELECT * FROM nhom_cau_hoi
                    WHERE part IN (1, 2, 3, 4)
                    AND audio_url IS NOT NULL
                    AND audio_url <> ''
                    ORDER BY RAND()
                    LIMIT 1";
    } else {
        $sql_nhom = "SELECT * FROM nhom_cau_hoi
                    WHERE part IN (5, 6, 7)
                    AND anh_url IS NOT NULL
                    AND anh_url <> ''
                    ORDER BY RAND()
                    LIMIT 1";
    }

    // Thực hiện truy vấn câu hỏi
    $Result = mysqli_query($conn, $sql_nhom);

    // Lấy thông tin nhóm câu hỏi
    $Nhom = mysqli_fetch_assoc($Result);
    $IdNhom = (int)$Nhom['id'];

    $sql_cau = 'SELECT * FROM cau_hoi
                WHERE id_nhom = "$IdNhom";
                ORDER BY id ASC';

    $ResultCau = mysqli_query($conn, $sql_cau);
    
    // lưu danh sách câu hỏi
    $DanhSachCau = [];
    while($Cau = mysqli_fetch_assoc($ResultCau)){
        $DanhSachCau[] = $Cau;
    }

    // Lưu thông tin luyện tập vào Session
    $_SESSION['luyen_tap_loai'] = $Loai;
    $_SESSION['luyen_tap_id_nhom'] = $IdNhom;

    mysqli_close($conn);

    header("Location: ../luyen_tap_cau.php");
    exit();

?>