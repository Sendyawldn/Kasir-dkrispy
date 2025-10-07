<?php
include "connect.php";

$nama_menu = (isset($_POST['nama_menu'])) ? htmlentities($_POST['nama_menu']) : '';
$kategori = (isset($_POST['kategori'])) ? htmlentities($_POST['kategori']) : '';
$harga = (isset($_POST['harga'])) ? htmlentities($_POST['harga']) : '';
$stok = (isset($_POST['stok'])) ? htmlentities($_POST['stok']) : '';

$kode_rand = rand(10000, 99999) . "-";
$target_dir = "../assets/img/" . $kode_rand;
$target_file = $target_dir . basename($_FILES['foto']['name']);
$imageType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));



$message = '';

if (!empty($_POST['input_menu_validate'])) {
    // cek apakah gambar atau bukan
    $cek = getimagesize($_FILES['foto']['tmp_name']);
    if ($cek === false) {
        $message = " ini bukan file gambar";
        $statusUpload = 0;
    } else {
        $statusUpload = 1;
        if (file_exists($target_file)) {
            $message = "maaf, File yang dimasukkan telah ada";
            $statusUpload = 0;
        } else {
            if ($_FILES['foto']['size'] > 500000) {
                $message = "File foto yang di upload terlalu besar";
                $statusUpload = 0;
            } else {
                if ($imageType != "jpg" && $imageType != "png" && $imageType != "jpeg" && $imageType != "gif") {
                    $message = "maaf, hanya diperbolehkan gambar yang memiliki format JPG, JPEG, PNG, GIF";
                    $statusUpload = 0;
                }
            }
        }
    }

    if ($statusUpload == 0) {
        $message = '<script>alert("' . $message . ', Gambar tidak dapat diupload");
                    window.location="../Menu"</script>';
    } else {
        $select = mysqli_query($conn, "SELECT * FROM tb_daftar_menu WHERE nama_menu = '$nama_menu'");
        if (mysqli_num_rows($select) > 0) {
            $message = '<script>alert("nama menu yang dimasukan telah ada");
                        window.location="../Menu"</script>';
        } else {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                $query = mysqli_query($conn, "INSERT INTO tb_daftar_menu (foto,nama_menu,kategori,harga,stok) VALUES ('" . $kode_rand . $_FILES['foto']['name'] . "','$nama_menu','$kategori','$harga','$stok')");
                if ($query) {
                    $message = '<script>alert("Data berhasil dimasukkan");window.location="../Menu"</script>';
                } else {
                    $message = '<script>alert("Data gagal dimasukkan");window.location="../Menu"</script>';
                }
            } else {
                $message = '<script>alert("maaf, terjadi kesalahan file tidak dapat diupload");window.location="../Menu"</script>';
            }
        }
    }
}
echo $message;
