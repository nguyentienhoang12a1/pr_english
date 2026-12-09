<?php

    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "nhom4";
    $connect = mysqli_connect($hostname, $username, $password, $database) or
    die("Khong the ket noi");
    
    if ($connect){
        mysqli_query($connect, "set names 'utf8'");
    } else{
        echo "Ket noi that bai";
    }

    

?>