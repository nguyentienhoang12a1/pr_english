<?php

    session_start();
    $conn = mysqli_connect("localhost:3307", "root", "", "nhom4");
    mysqli_set_charset($conn, "utf8");


    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        if(isset($_SESSION['id_user'])){
            $id_user = $_SESSION['id_user'];   
        } else{
            $id_user = 2;
        }



        $ten_de = $_POST['ten_de'];

        $sql_dethi = "INSERT INTO dethi (ten_de, id_user) VALUES ('$ten_de', '$id_user')";
        mysqli_query($conn, $sql_dethi);
        $id_de = mysqli_insert_id($conn);


        $cauhoi = $_POST['cauhoi'];
        $file_cauhoi = $_FILES['file_cauhoi'];
        $uploads = "assets/uploads/";


        foreach($cauhoi as $i => $i_cauhoi){
            $noi_dung_cau = $i_cauhoi['noi_dung_cau'];
            $noi_dung_da = $i_cauhoi['noi_dung_da'];
            $la_da_dung_ABCD = $i_cauhoi['la_da_dung_ABCD'];

            $duong_dan_file = "";

            if($file_cauhoi['error'][$i] == 0){
                $uploads_file_cauhoi = time() . "_" . $file_cauhoi['name'][$i];
                $duong_dan_file = $uploads . $uploads_file_cauhoi;
                move_uploaded_file($file_cauhoi['tmp_name'][$i], $duong_dan_file);

            }
        

           $sql_nhomcauhoi = "INSERT INTO nhomcauhoi (id_de, audio_url, part) VALUES ('$id_de', '$duong_dan_file', 1)";
           mysqli_query($conn, $sql_nhomcauhoi);
           $id_nhom = mysqli_insert_id($conn);

           $sql_cauhoi = "INSERT INTO cauhoi (noi_dung_cau, id_nhom) VALUES ('$noi_dung_cau', '$id_nhom')";
           mysqli_query($conn, $sql_cauhoi);
           $id_cau = mysqli_insert_id($conn);



           foreach ($noi_dung_da as $u => $u_noi_dung_da){

               if ($u == $la_da_dung_ABCD){

                   $la_da_dung = 1;
               }                
               else {

                   $la_da_dung = 0;
               }

               $sql_dapan = "INSERT INTO dapan (noi_dung_da, la_da_dung, id_cau) VALUES ('$u_noi_dung_da', '$la_da_dung', '$id_cau')";
               mysqli_query($conn, $sql_dapan);

           }

        }

        

        
        echo "Đã tạo đề thi";
        exit;


    }

include "./partials/header.php"; 

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main class="container admin-container admin-container-sm">

    <div class="breadcrumb" style="margin-bottom: 2rem;">
        <a href="admin_de_thi.php" class="course-desc">← Quay lại quản lý đề thi</a>
    </div>

    

    <div class="glass" style="padding: 2.5rem; border-radius: 1rem; box-shadow: var(--shadow-soft);">

        <form action="admin_them_de.php" method="POST" enctype="multipart/form-data">

            <div class="field">
                <label> Tên đề: </label>
                <input type="text" name="ten_de" placeholder="Nhập tên đề thi..." required>
            </div>


            <div class="form-row">


                <div>
                    <label> Phần I. LISTENING </label>
                </div>



                <div>
                    <label>Câu 0</label>
                    <input type="text" name="cauhoi[0][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[0][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[0][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[0][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[0][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[0][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[0][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[0][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[0][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 1</label>
                    <input type="text" name="cauhoi[1][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[1][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[1][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[1][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[1][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[1][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[1][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[1][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[1][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 2</label>
                    <input type="text" name="cauhoi[2][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[2][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[2][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[2][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[2][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[2][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[2][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[2][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[2][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 3</label>
                    <input type="text" name="cauhoi[3][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[3][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[3][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[3][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[3][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[3][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[3][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[3][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[3][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 4</label>
                    <input type="text" name="cauhoi[4][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[4][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[4][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[4][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[4][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[4][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[4][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[4][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[4][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 5</label>
                    <input type="text" name="cauhoi[5][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[5][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[5][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[5][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[5][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[5][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[5][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[5][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[5][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 6</label>
                    <input type="text" name="cauhoi[6][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[6][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[6][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[6][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[6][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[6][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[6][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[6][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[6][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 7</label>
                    <input type="text" name="cauhoi[7][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[7][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[7][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[7][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[7][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[7][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[7][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[7][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[7][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 8</label>
                    <input type="text" name="cauhoi[8][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[8][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[8][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[8][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[8][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[8][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[8][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[8][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[8][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 9</label>
                    <input type="text" name="cauhoi[9][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[9][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[9][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[9][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[9][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[9][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[9][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[9][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[9][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 10</label>
                    <input type="text" name="cauhoi[10][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[10][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[10][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[10][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[10][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[10][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[10][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[10][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[10][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 11</label>
                    <input type="text" name="cauhoi[11][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[11][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[11][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[11][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[11][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[11][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[11][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[11][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[11][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 12</label>
                    <input type="text" name="cauhoi[12][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[12][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[12][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[12][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[12][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[12][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[12][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[12][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[12][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 13</label>
                    <input type="text" name="cauhoi[13][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[13][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[13][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[13][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[13][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[13][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[13][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[13][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[13][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 14</label>
                    <input type="text" name="cauhoi[14][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[14][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[14][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[14][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[14][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[14][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[14][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[14][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[14][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 15</label>
                    <input type="text" name="cauhoi[15][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[15][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[15][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[15][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[15][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[15][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[15][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[15][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[15][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 16</label>
                    <input type="text" name="cauhoi[16][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[16][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[16][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[16][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[16][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[16][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[16][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[16][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[16][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 17</label>
                    <input type="text" name="cauhoi[17][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[17][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[17][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[17][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[17][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[17][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[17][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[17][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[17][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 18</label>
                    <input type="text" name="cauhoi[18][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[18][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[18][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[18][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[18][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[18][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[18][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[18][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[18][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 19</label>
                    <input type="text" name="cauhoi[19][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[19][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[19][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[19][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[19][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[19][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[19][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[19][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[19][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 20</label>
                    <input type="text" name="cauhoi[20][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[20][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[20][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[20][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[20][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[20][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[20][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[20][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[20][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 21</label>
                    <input type="text" name="cauhoi[21][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[21][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[21][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[21][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[21][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[21][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[21][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[21][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[21][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 22</label>
                    <input type="text" name="cauhoi[22][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[22][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[22][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[22][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[22][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[22][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[22][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[22][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[22][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 23</label>
                    <input type="text" name="cauhoi[23][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[23][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[23][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[23][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[23][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[23][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[23][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[23][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[23][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 24</label>
                    <input type="text" name="cauhoi[24][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[24][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[24][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[24][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[24][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[24][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[24][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[24][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[24][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 25</label>
                    <input type="text" name="cauhoi[25][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[25][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[25][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[25][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[25][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[25][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[25][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[25][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[25][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 26</label>
                    <input type="text" name="cauhoi[26][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[26][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[26][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[26][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[26][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[26][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[26][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[26][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[26][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 27</label>
                    <input type="text" name="cauhoi[27][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[27][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[27][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[27][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[27][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[27][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[27][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[27][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[27][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 28</label>
                    <input type="text" name="cauhoi[28][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[28][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[28][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[28][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[28][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[28][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[28][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[28][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[28][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 29</label>
                    <input type="text" name="cauhoi[29][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[29][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[29][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[29][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[29][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[29][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[29][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[29][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[29][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 30</label>
                    <input type="text" name="cauhoi[30][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[30][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[30][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[30][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[30][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[30][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[30][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[30][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[30][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 31</label>
                    <input type="text" name="cauhoi[31][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[31][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[31][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[31][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[31][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[31][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[31][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[31][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[31][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 32</label>
                    <input type="text" name="cauhoi[32][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[32][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[32][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[32][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[32][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[32][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[32][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[32][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[32][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 33</label>
                    <input type="text" name="cauhoi[33][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[33][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[33][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[33][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[33][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[33][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[33][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[33][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[33][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 34</label>
                    <input type="text" name="cauhoi[34][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[34][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[34][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[34][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[34][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[34][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[34][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[34][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[34][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 35</label>
                    <input type="text" name="cauhoi[35][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[35][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[35][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[35][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[35][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[35][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[35][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[35][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[35][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 36</label>
                    <input type="text" name="cauhoi[36][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[36][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[36][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[36][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[36][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[36][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[36][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[36][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[36][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 37</label>
                    <input type="text" name="cauhoi[37][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[37][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[37][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[37][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[37][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[37][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[37][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[37][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[37][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 38</label>
                    <input type="text" name="cauhoi[38][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[38][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[38][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[38][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[38][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[38][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[38][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[38][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[38][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 39</label>
                    <input type="text" name="cauhoi[39][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[39][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[39][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[39][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[39][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[39][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[39][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[39][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[39][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 40</label>
                    <input type="text" name="cauhoi[40][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[40][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[40][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[40][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[40][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[40][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[40][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[40][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[40][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 41</label>
                    <input type="text" name="cauhoi[41][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[41][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[41][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[41][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[41][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[41][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[41][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[41][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[41][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 42</label>
                    <input type="text" name="cauhoi[42][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[42][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[42][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[42][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[42][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[42][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[42][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[42][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[42][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 43</label>
                    <input type="text" name="cauhoi[43][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[43][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[43][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[43][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[43][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[43][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[43][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[43][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[43][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 44</label>
                    <input type="text" name="cauhoi[44][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[44][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[44][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[44][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[44][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[44][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[44][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[44][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[44][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 45</label>
                    <input type="text" name="cauhoi[45][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[45][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[45][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[45][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[45][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[45][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[45][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[45][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[45][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 46</label>
                    <input type="text" name="cauhoi[46][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[46][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[46][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[46][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[46][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[46][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[46][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[46][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[46][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 47</label>
                    <input type="text" name="cauhoi[47][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[47][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[47][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[47][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[47][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[47][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[47][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[47][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[47][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 48</label>
                    <input type="text" name="cauhoi[48][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[48][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[48][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[48][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[48][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[48][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[48][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[48][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[48][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 49</label>
                    <input type="text" name="cauhoi[49][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[49][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[49][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[49][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[49][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[49][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[49][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[49][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[49][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 50</label>
                    <input type="text" name="cauhoi[50][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[50][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[50][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[50][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[50][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[50][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[50][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[50][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[50][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 51</label>
                    <input type="text" name="cauhoi[51][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[51][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[51][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[51][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[51][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[51][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[51][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[51][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[51][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 52</label>
                    <input type="text" name="cauhoi[52][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[52][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[52][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[52][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[52][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[52][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[52][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[52][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[52][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 53</label>
                    <input type="text" name="cauhoi[53][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[53][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[53][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[53][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[53][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[53][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[53][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[53][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[53][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 54</label>
                    <input type="text" name="cauhoi[54][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[54][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[54][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[54][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[54][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[54][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[54][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[54][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[54][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 55</label>
                    <input type="text" name="cauhoi[55][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[55][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[55][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[55][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[55][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[55][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[55][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[55][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[55][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 56</label>
                    <input type="text" name="cauhoi[56][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[56][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[56][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[56][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[56][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[56][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[56][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[56][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[56][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 57</label>
                    <input type="text" name="cauhoi[57][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[57][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[57][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[57][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[57][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[57][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[57][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[57][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[57][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 58</label>
                    <input type="text" name="cauhoi[58][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[58][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[58][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[58][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[58][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[58][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[58][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[58][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[58][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 59</label>
                    <input type="text" name="cauhoi[59][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[59][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[59][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[59][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[59][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[59][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[59][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[59][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[59][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 60</label>
                    <input type="text" name="cauhoi[60][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[60][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[60][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[60][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[60][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[60][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[60][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[60][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[60][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 61</label>
                    <input type="text" name="cauhoi[61][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[61][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[61][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[61][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[61][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[61][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[61][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[61][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[61][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 62</label>
                    <input type="text" name="cauhoi[62][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[62][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[62][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[62][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[62][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[62][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[62][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[62][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[62][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 63</label>
                    <input type="text" name="cauhoi[63][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[63][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[63][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[63][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[63][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[63][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[63][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[63][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[63][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 64</label>
                    <input type="text" name="cauhoi[64][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[64][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[64][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[64][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[64][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[64][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[64][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[64][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[64][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 65</label>
                    <input type="text" name="cauhoi[65][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[65][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[65][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[65][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[65][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[65][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[65][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[65][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[65][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 66</label>
                    <input type="text" name="cauhoi[66][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[66][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[66][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[66][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[66][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[66][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[66][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[66][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[66][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 67</label>
                    <input type="text" name="cauhoi[67][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[67][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[67][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[67][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[67][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[67][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[67][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[67][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[67][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 68</label>
                    <input type="text" name="cauhoi[68][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[68][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[68][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[68][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[68][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[68][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[68][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[68][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[68][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 69</label>
                    <input type="text" name="cauhoi[69][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[69][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[69][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[69][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[69][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[69][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[69][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[69][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[69][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 70</label>
                    <input type="text" name="cauhoi[70][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[70][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[70][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[70][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[70][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[70][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[70][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[70][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[70][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 71</label>
                    <input type="text" name="cauhoi[71][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[71][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[71][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[71][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[71][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[71][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[71][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[71][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[71][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 72</label>
                    <input type="text" name="cauhoi[72][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[72][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[72][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[72][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[72][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[72][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[72][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[72][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[72][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 73</label>
                    <input type="text" name="cauhoi[73][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[73][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[73][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[73][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[73][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[73][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[73][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[73][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[73][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 74</label>
                    <input type="text" name="cauhoi[74][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[74][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[74][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[74][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[74][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[74][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[74][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[74][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[74][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 75</label>
                    <input type="text" name="cauhoi[75][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[75][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[75][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[75][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[75][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[75][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[75][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[75][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[75][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 76</label>
                    <input type="text" name="cauhoi[76][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[76][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[76][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[76][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[76][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[76][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[76][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[76][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[76][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 77</label>
                    <input type="text" name="cauhoi[77][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[77][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[77][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[77][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[77][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[77][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[77][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[77][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[77][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 78</label>
                    <input type="text" name="cauhoi[78][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[78][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[78][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[78][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[78][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[78][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[78][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[78][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[78][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 79</label>
                    <input type="text" name="cauhoi[79][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[79][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[79][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[79][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[79][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[79][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[79][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[79][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[79][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 80</label>
                    <input type="text" name="cauhoi[80][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[80][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[80][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[80][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[80][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[80][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[80][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[80][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[80][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 81</label>
                    <input type="text" name="cauhoi[81][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[81][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[81][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[81][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[81][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[81][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[81][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[81][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[81][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 82</label>
                    <input type="text" name="cauhoi[82][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[82][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[82][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[82][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[82][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[82][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[82][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[82][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[82][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 83</label>
                    <input type="text" name="cauhoi[83][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[83][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[83][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[83][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[83][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[83][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[83][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[83][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[83][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 84</label>
                    <input type="text" name="cauhoi[84][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[84][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[84][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[84][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[84][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[84][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[84][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[84][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[84][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 85</label>
                    <input type="text" name="cauhoi[85][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[85][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[85][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[85][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[85][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[85][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[85][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[85][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[85][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 86</label>
                    <input type="text" name="cauhoi[86][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[86][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[86][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[86][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[86][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[86][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[86][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[86][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[86][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 87</label>
                    <input type="text" name="cauhoi[87][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[87][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[87][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[87][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[87][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[87][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[87][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[87][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[87][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 88</label>
                    <input type="text" name="cauhoi[88][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[88][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[88][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[88][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[88][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[88][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[88][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[88][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[88][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 89</label>
                    <input type="text" name="cauhoi[89][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[89][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[89][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[89][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[89][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[89][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[89][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[89][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[89][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 90</label>
                    <input type="text" name="cauhoi[90][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[90][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[90][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[90][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[90][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[90][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[90][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[90][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[90][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 91</label>
                    <input type="text" name="cauhoi[91][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[91][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[91][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[91][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[91][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[91][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[91][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[91][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[91][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 92</label>
                    <input type="text" name="cauhoi[92][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[92][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[92][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[92][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[92][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[92][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[92][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[92][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[92][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 93</label>
                    <input type="text" name="cauhoi[93][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[93][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[93][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[93][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[93][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[93][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[93][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[93][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[93][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 94</label>
                    <input type="text" name="cauhoi[94][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[94][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[94][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[94][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[94][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[94][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[94][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[94][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[94][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 95</label>
                    <input type="text" name="cauhoi[95][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[95][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[95][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[95][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[95][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[95][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[95][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[95][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[95][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 96</label>
                    <input type="text" name="cauhoi[96][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[96][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[96][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[96][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[96][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[96][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[96][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[96][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[96][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 97</label>
                    <input type="text" name="cauhoi[97][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[97][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[97][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[97][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[97][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[97][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[97][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[97][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[97][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 98</label>
                    <input type="text" name="cauhoi[98][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[98][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[98][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[98][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[98][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[98][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[98][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[98][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[98][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 99</label>
                    <input type="text" name="cauhoi[99][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]" required>
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[99][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[99][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[99][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[99][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[99][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[99][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[99][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[99][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label> Phần II. READING </label>
                </div>

                <div>
                    <label>Câu 100</label>
                    <input type="text" name="cauhoi[100][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[100][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[100][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[100][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[100][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[100][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[100][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[100][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[100][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 101</label>
                    <input type="text" name="cauhoi[101][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[101][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[101][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[101][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[101][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[101][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[101][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[101][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[101][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 102</label>
                    <input type="text" name="cauhoi[102][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[102][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[102][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[102][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[102][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[102][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[102][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[102][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[102][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 103</label>
                    <input type="text" name="cauhoi[103][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[103][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[103][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[103][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[103][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[103][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[103][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[103][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[103][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 104</label>
                    <input type="text" name="cauhoi[104][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[104][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[104][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[104][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[104][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[104][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[104][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[104][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[104][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 105</label>
                    <input type="text" name="cauhoi[105][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[105][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[105][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[105][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[105][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[105][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[105][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[105][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[105][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 106</label>
                    <input type="text" name="cauhoi[106][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[106][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[106][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[106][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[106][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[106][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[106][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[106][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[106][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 107</label>
                    <input type="text" name="cauhoi[107][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[107][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[107][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[107][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[107][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[107][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[107][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[107][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[107][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 108</label>
                    <input type="text" name="cauhoi[108][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[108][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[108][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[108][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[108][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[108][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[108][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[108][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[108][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 109</label>
                    <input type="text" name="cauhoi[109][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[109][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[109][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[109][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[109][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[109][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[109][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[109][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[109][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 110</label>
                    <input type="text" name="cauhoi[110][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[110][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[110][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[110][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[110][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[110][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[110][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[110][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[110][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 111</label>
                    <input type="text" name="cauhoi[111][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[111][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[111][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[111][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[111][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[111][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[111][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[111][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[111][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 112</label>
                    <input type="text" name="cauhoi[112][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[112][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[112][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[112][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[112][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[112][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[112][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[112][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[112][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 113</label>
                    <input type="text" name="cauhoi[113][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[113][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[113][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[113][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[113][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[113][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[113][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[113][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[113][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 114</label>
                    <input type="text" name="cauhoi[114][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[114][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[114][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[114][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[114][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[114][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[114][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[114][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[114][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 115</label>
                    <input type="text" name="cauhoi[115][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[115][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[115][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[115][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[115][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[115][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[115][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[115][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[115][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 116</label>
                    <input type="text" name="cauhoi[116][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[116][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[116][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[116][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[116][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[116][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[116][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[116][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[116][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 117</label>
                    <input type="text" name="cauhoi[117][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[117][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[117][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[117][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[117][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[117][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[117][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[117][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[117][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 118</label>
                    <input type="text" name="cauhoi[118][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[118][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[118][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[118][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[118][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[118][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[118][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[118][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[118][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 119</label>
                    <input type="text" name="cauhoi[119][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[119][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[119][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[119][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[119][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[119][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[119][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[119][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[119][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 120</label>
                    <input type="text" name="cauhoi[120][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[120][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[120][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[120][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[120][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[120][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[120][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[120][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[120][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 121</label>
                    <input type="text" name="cauhoi[121][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[121][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[121][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[121][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[121][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[121][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[121][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[121][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[121][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 122</label>
                    <input type="text" name="cauhoi[122][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[122][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[122][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[122][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[122][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[122][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[122][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[122][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[122][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 123</label>
                    <input type="text" name="cauhoi[123][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[123][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[123][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[123][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[123][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[123][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[123][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[123][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[123][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 124</label>
                    <input type="text" name="cauhoi[124][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[124][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[124][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[124][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[124][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[124][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[124][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[124][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[124][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 125</label>
                    <input type="text" name="cauhoi[125][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[125][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[125][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[125][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[125][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[125][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[125][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[125][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[125][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 126</label>
                    <input type="text" name="cauhoi[126][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[126][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[126][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[126][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[126][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[126][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[126][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[126][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[126][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 127</label>
                    <input type="text" name="cauhoi[127][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[127][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[127][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[127][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[127][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[127][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[127][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[127][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[127][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 128</label>
                    <input type="text" name="cauhoi[128][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[128][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[128][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[128][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[128][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[128][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[128][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[128][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[128][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 129</label>
                    <input type="text" name="cauhoi[129][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[129][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[129][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[129][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[129][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[129][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[129][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[129][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[129][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 130</label>
                    <input type="text" name="cauhoi[130][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[130][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[130][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[130][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[130][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[130][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[130][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[130][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[130][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 131</label>
                    <input type="text" name="cauhoi[131][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[131][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[131][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[131][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[131][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[131][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[131][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[131][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[131][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 132</label>
                    <input type="text" name="cauhoi[132][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[132][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[132][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[132][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[132][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[132][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[132][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[132][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[132][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 133</label>
                    <input type="text" name="cauhoi[133][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[133][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[133][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[133][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[133][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[133][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[133][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[133][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[133][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 134</label>
                    <input type="text" name="cauhoi[134][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[134][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[134][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[134][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[134][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[134][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[134][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[134][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[134][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 135</label>
                    <input type="text" name="cauhoi[135][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[135][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[135][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[135][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[135][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[135][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[135][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[135][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[135][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 136</label>
                    <input type="text" name="cauhoi[136][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[136][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[136][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[136][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[136][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[136][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[136][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[136][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[136][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 137</label>
                    <input type="text" name="cauhoi[137][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[137][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[137][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[137][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[137][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[137][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[137][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[137][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[137][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 138</label>
                    <input type="text" name="cauhoi[138][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[138][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[138][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[138][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[138][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[138][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[138][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[138][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[138][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 139</label>
                    <input type="text" name="cauhoi[139][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[139][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[139][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[139][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[139][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[139][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[139][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[139][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[139][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 140</label>
                    <input type="text" name="cauhoi[140][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[140][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[140][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[140][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[140][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[140][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[140][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[140][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[140][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 141</label>
                    <input type="text" name="cauhoi[141][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[141][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[141][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[141][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[141][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[141][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[141][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[141][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[141][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 142</label>
                    <input type="text" name="cauhoi[142][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[142][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[142][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[142][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[142][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[142][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[142][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[142][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[142][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 143</label>
                    <input type="text" name="cauhoi[143][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[143][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[143][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[143][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[143][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[143][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[143][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[143][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[143][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 144</label>
                    <input type="text" name="cauhoi[144][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[144][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[144][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[144][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[144][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[144][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[144][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[144][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[144][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 145</label>
                    <input type="text" name="cauhoi[145][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[145][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[145][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[145][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[145][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[145][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[145][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[145][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[145][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 146</label>
                    <input type="text" name="cauhoi[146][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[146][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[146][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[146][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[146][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[146][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[146][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[146][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[146][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 147</label>
                    <input type="text" name="cauhoi[147][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[147][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[147][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[147][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[147][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[147][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[147][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[147][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[147][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 148</label>
                    <input type="text" name="cauhoi[148][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[148][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[148][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[148][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[148][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[148][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[148][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[148][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[148][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 149</label>
                    <input type="text" name="cauhoi[149][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[149][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[149][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[149][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[149][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[149][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[149][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[149][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[149][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 150</label>
                    <input type="text" name="cauhoi[150][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[150][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[150][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[150][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[150][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[150][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[150][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[150][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[150][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 151</label>
                    <input type="text" name="cauhoi[151][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[151][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[151][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[151][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[151][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[151][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[151][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[151][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[151][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 152</label>
                    <input type="text" name="cauhoi[152][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[152][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[152][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[152][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[152][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[152][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[152][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[152][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[152][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 153</label>
                    <input type="text" name="cauhoi[153][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[153][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[153][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[153][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[153][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[153][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[153][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[153][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[153][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 154</label>
                    <input type="text" name="cauhoi[154][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[154][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[154][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[154][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[154][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[154][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[154][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[154][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[154][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 155</label>
                    <input type="text" name="cauhoi[155][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[155][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[155][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[155][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[155][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[155][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[155][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[155][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[155][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 156</label>
                    <input type="text" name="cauhoi[156][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[156][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[156][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[156][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[156][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[156][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[156][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[156][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[156][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 157</label>
                    <input type="text" name="cauhoi[157][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[157][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[157][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[157][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[157][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[157][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[157][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[157][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[157][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 158</label>
                    <input type="text" name="cauhoi[158][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[158][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[158][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[158][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[158][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[158][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[158][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[158][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[158][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 159</label>
                    <input type="text" name="cauhoi[159][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[159][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[159][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[159][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[159][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[159][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[159][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[159][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[159][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 160</label>
                    <input type="text" name="cauhoi[160][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[160][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[160][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[160][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[160][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[160][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[160][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[160][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[160][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 161</label>
                    <input type="text" name="cauhoi[161][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[161][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[161][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[161][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[161][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[161][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[161][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[161][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[161][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 162</label>
                    <input type="text" name="cauhoi[162][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[162][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[162][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[162][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[162][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[162][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[162][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[162][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[162][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 163</label>
                    <input type="text" name="cauhoi[163][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[163][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[163][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[163][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[163][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[163][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[163][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[163][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[163][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 164</label>
                    <input type="text" name="cauhoi[164][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[164][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[164][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[164][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[164][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[164][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[164][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[164][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[164][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 165</label>
                    <input type="text" name="cauhoi[165][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[165][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[165][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[165][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[165][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[165][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[165][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[165][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[165][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 166</label>
                    <input type="text" name="cauhoi[166][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[166][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[166][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[166][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[166][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[166][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[166][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[166][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[166][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 167</label>
                    <input type="text" name="cauhoi[167][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[167][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[167][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[167][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[167][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[167][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[167][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[167][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[167][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 168</label>
                    <input type="text" name="cauhoi[168][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[168][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[168][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[168][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[168][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[168][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[168][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[168][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[168][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 169</label>
                    <input type="text" name="cauhoi[169][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[169][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[169][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[169][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[169][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[169][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[169][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[169][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[169][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 170</label>
                    <input type="text" name="cauhoi[170][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[170][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[170][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[170][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[170][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[170][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[170][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[170][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[170][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 171</label>
                    <input type="text" name="cauhoi[171][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[171][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[171][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[171][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[171][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[171][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[171][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[171][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[171][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 172</label>
                    <input type="text" name="cauhoi[172][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[172][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[172][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[172][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[172][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[172][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[172][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[172][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[172][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 173</label>
                    <input type="text" name="cauhoi[173][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[173][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[173][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[173][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[173][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[173][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[173][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[173][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[173][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 174</label>
                    <input type="text" name="cauhoi[174][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[174][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[174][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[174][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[174][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[174][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[174][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[174][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[174][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 175</label>
                    <input type="text" name="cauhoi[175][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[175][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[175][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[175][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[175][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[175][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[175][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[175][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[175][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 176</label>
                    <input type="text" name="cauhoi[176][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[176][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[176][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[176][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[176][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[176][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[176][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[176][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[176][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 177</label>
                    <input type="text" name="cauhoi[177][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[177][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[177][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[177][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[177][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[177][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[177][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[177][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[177][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 178</label>
                    <input type="text" name="cauhoi[178][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[178][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[178][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[178][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[178][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[178][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[178][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[178][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[178][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 179</label>
                    <input type="text" name="cauhoi[179][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[179][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[179][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[179][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[179][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[179][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[179][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[179][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[179][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 180</label>
                    <input type="text" name="cauhoi[180][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[180][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[180][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[180][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[180][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[180][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[180][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[180][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[180][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 181</label>
                    <input type="text" name="cauhoi[181][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[181][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[181][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[181][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[181][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[181][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[181][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[181][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[181][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 182</label>
                    <input type="text" name="cauhoi[182][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[182][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[182][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[182][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[182][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[182][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[182][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[182][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[182][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 183</label>
                    <input type="text" name="cauhoi[183][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[183][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[183][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[183][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[183][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[183][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[183][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[183][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[183][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 184</label>
                    <input type="text" name="cauhoi[184][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[184][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[184][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[184][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[184][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[184][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[184][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[184][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[184][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 185</label>
                    <input type="text" name="cauhoi[185][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[185][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[185][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[185][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[185][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[185][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[185][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[185][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[185][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 186</label>
                    <input type="text" name="cauhoi[186][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[186][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[186][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[186][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[186][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[186][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[186][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[186][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[186][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 187</label>
                    <input type="text" name="cauhoi[187][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[187][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[187][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[187][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[187][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[187][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[187][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[187][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[187][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 188</label>
                    <input type="text" name="cauhoi[188][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[188][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[188][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[188][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[188][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[188][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[188][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[188][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[188][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 189</label>
                    <input type="text" name="cauhoi[189][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[189][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[189][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[189][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[189][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[189][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[189][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[189][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[189][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 190</label>
                    <input type="text" name="cauhoi[190][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[190][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[190][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[190][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[190][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[190][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[190][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[190][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[190][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 191</label>
                    <input type="text" name="cauhoi[191][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[191][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[191][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[191][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[191][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[191][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[191][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[191][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[191][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 192</label>
                    <input type="text" name="cauhoi[192][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[192][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[192][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[192][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[192][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[192][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[192][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[192][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[192][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 193</label>
                    <input type="text" name="cauhoi[193][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[193][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[193][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[193][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[193][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[193][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[193][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[193][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[193][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 194</label>
                    <input type="text" name="cauhoi[194][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[194][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[194][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[194][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[194][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[194][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[194][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[194][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[194][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 195</label>
                    <input type="text" name="cauhoi[195][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[195][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[195][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[195][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[195][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[195][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[195][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[195][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[195][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 196</label>
                    <input type="text" name="cauhoi[196][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[196][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[196][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[196][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[196][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[196][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[196][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[196][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[196][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 197</label>
                    <input type="text" name="cauhoi[197][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[197][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[197][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[197][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[197][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[197][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[197][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[197][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[197][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 198</label>
                    <input type="text" name="cauhoi[198][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[198][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[198][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[198][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[198][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[198][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[198][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[198][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[198][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 199</label>
                    <input type="text" name="cauhoi[199][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[199][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[199][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[199][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[199][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[199][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[199][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[199][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[199][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>

                <div>
                    <label>Câu 200</label>
                    <input type="text" name="cauhoi[200][noi_dung_cau]" placeholder="Nhập đề bài..." required>
                    <br><br>
                    <input type="file" name="file_cauhoi[]">
                    <br><br>
                    <div style="display: flex">
                        <input type="radio" name="cauhoi[200][la_da_dung_ABCD]" value="A" required> A
                        <input type="text" name="cauhoi[200][noi_dung_da][A]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[200][la_da_dung_ABCD]" value="B" required> B
                        <input type="text" name="cauhoi[200][noi_dung_da][B]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[200][la_da_dung_ABCD]" value="C" required> C
                        <input type="text" name="cauhoi[200][noi_dung_da][C]" placeholder="Nhập..." required>
                        <input type="radio" name="cauhoi[200][la_da_dung_ABCD]" value="D" required> D
                        <input type="text" name="cauhoi[200][noi_dung_da][D]" placeholder="Nhập..." required>
                    </div>
                </div>



            </div>

            

            <button type="submit" class="btn btn-primary form-action">
                Tạo đề thi →
            </button>

        </form>

    </div>

</main>
    
</body>
</html>


<?php
    include "./partials/footer.php";

?>











