<?php
session_start();
include "connect.php";

$kode_order = (isset($_POST['id_order'])) ? htmlentities($_POST['id_order']) : '';
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : '';

$message = '';

if (!empty($_POST['input_order_validate'])) {
    $select = mysqli_query($conn, "SELECT * FROM tb_order WHERE id_order = '$kode_order'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("Order yang dimasukan telah ada");window.location="../orders"</script>';
    } else {
        $query = mysqli_query($conn, "INSERT INTO tb_order (id_order, pelanggan, pelayan) VALUES ('$kode_order', '$pelanggan','$_SESSION[id_dkriuk]')");
        if (!$query) {
            $message = '<script>alert("Data gagal dimasukkan: ' . mysqli_error($conn) . '")</script>';
        } else {
            $message = '<script>alert("Data berhasil dimasukkan");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
        }
    }
}
echo $message;
