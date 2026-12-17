<?php
    // kết nối sql
    require_once __DIR__ . "/config.php";

    // bắt buộc nhập empty
    $Ho = trim($_POST['Ho'] ?? '');
    $Ten = trim($_POST['Ten'] ?? '');
    $TaiKhoan = trim($_POST['TenDangNhap'] ?? '');
    $MatKhau = trim($_POST['MatKhau'] ?? '');
    $Password = password_hash($MatKhau, PASSWORD_DEFAULT); // password_default thuật toán băm mặc định

    if (empty($Ho) || empty($Ten) || empty($TaiKhoan) || empty($MatKhau)){
        header('Location: ../login.php?loi=dn'); 
        exit;
    }


    // kiểm tra trùng lặp email và tài khoản
    $sql = "SELECT * FROM users Where username = '$TaiKhoan' limit 1";
    $result1 = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result1) > 0){
        header("Location: ../Register.php?loi=trung");
        exit();
    }

    // insert vào bảng
    
    $sql2 = "INSERT INTO `users`(`first_name`, `surnames`, `username`, `password`, `vai_tro`)
            VALUES ('$Ten','$Ho','$TaiKhoan','$Password','0')";

    $result2 = mysqli_query($conn, $sql2);
    if ($result2){
        header("Location: ../login.php");
    }

?>