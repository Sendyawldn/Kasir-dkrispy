<?php
session_start();
include "connect.php";

$kode_order = (isset($_POST['id_order'])) ? htmlentities($_POST['id_order']) : '';
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : '';

$message = '';

if (!empty($_POST['edit_order_validate'])) {
    $query = mysqli_query($conn, "UPDATE tb_order SET pelanggan='$pelanggan' WHERE id_order = '$kode_order'");
    if (!$query) {
        $message = '<script>alert("Data gagal dimasukkan");window.location="../orders"</script>';
    } else {
        $message = '<script>alert("Data berhasil dimasukkan");window.location="../orders"</script>';
    }
}
echo $message;
