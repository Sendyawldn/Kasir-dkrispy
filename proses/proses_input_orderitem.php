<?php
include "connect.php";

$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : '';
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : '';
$catatan = (isset($_POST['catatan'])) ? htmlentities($_POST['catatan']) : '';
$menu = (isset($_POST['menu'])) ? htmlentities($_POST['menu']) : '';
$jumlah = (isset($_POST['jumlah'])) ? htmlentities($_POST['jumlah']) : '';
// $stok = (isset($_POST['stok'])) ? htmlentities($_POST['stok']) : '';


$message = '';

if (!empty($_POST['input_orderitem_validate'])) {
    // $cek = mysqli_query($conn, "SELECT stok FROM tb_daftar_menu WHERE stok = '$stok'");

    $select = mysqli_query($conn, "SELECT * FROM tb_list_order WHERE menu = '$menu' && kode_order = '$kode_order' ");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("Item yang dimasukan telah ada");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
    } else {
        $query = mysqli_query($conn, "INSERT INTO tb_list_order (menu,kode_order,jumlah,catatan) VALUES ('$menu', '$kode_order', '$jumlah','$catatan')");
        if (!$query) {
            $message = '<script>alert("Data gagal dimasukkan");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
        } else {
            $message = '<script>alert("Data berhasil dimasukkan");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
        }
    }
}
echo $message;
