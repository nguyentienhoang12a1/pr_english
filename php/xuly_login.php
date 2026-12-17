
<?php
    // kết nối sql
    require_once __DIR__ . "/config.php";

    session_start();

    // Lấy dữ liệu từ form
    $TaiKhoan = trim($_POST['TenDangNhap'] ?? '');
    $MatKhau = trim($_POST['MatKhau'] ?? '');

    // Kiểm tra dữ liệu rỗng
    if (empty($TaiKhoan) || empty($MatKhau)) {
        header("Location: ../login.php");
        exit();
    }

    // Truy vấn tài khoản trong MySQL
    $sql = "SELECT * FROM users WHERE username = '$TaiKhoan' LIMIT 1";
    $Result = mysqli_query($conn, $sql);
        
    // Kiểm tra tài khoản
    if (mysqli_num_rows($Result) == 0) {
        mysqli_close($conn); 
        header("Location: ../login.php?loi=dn");
        exit();
    }

    // Lấy thông tin người dùng
    $ThongTin = mysqli_fetch_assoc($Result);

    // Kiểm tra mật khẩu
    if (!password_verify($MatKhau, $ThongTin['password'])) {
        mysqli_close($conn);
        header("Location: ../login.php?loi=mk");
        exit();
    }

    // Lưu thông tin vào Session
    $_SESSION['Ten'] = $ThongTin['first_name'];
    $_SESSION['Ho'] = $ThongTin['surnames'];
    $_SESSION['TenDangNhap'] = $ThongTin['username'];
    $_SESSION['VaiTro'] = $ThongTin['vai_tro'];

    // Đóng kết nối
    $conn->close();

    // chuyển sang trang index
    header("Location: ../index.php")

?>
