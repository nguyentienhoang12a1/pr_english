<?php
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "nhom4";
    $conn = mysqli_connect($hostname, $username, $password, $database) or
    die("Khong the ket noi");
    
    if ($conn){
        mysqli_query($conn, "set names 'utf8'");
    } else{
        echo "Ket noi that bai";
    }

    

?>