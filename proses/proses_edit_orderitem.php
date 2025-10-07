<?php
include "connect.php";

$id_list_order = (isset($_POST['id_list_order'])) ? htmlentities($_POST['id_list_order']) : '';
$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : '';
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : '';
$catatan = (isset($_POST['catatan'])) ? htmlentities($_POST['catatan']) : '';
$menu = (isset($_POST['menu'])) ? htmlentities($_POST['menu']) : '';
$jumlah = (isset($_POST['jumlah'])) ? htmlentities($_POST['jumlah']) : '';
// $stok = (isset($_POST['stok'])) ? htmlentities($_POST['stok']) : '';


$message = '';

if (!empty($_POST['edit_orderitem_validate'])) {
    $select = mysqli_query($conn, "SELECT * FROM tb_list_order WHERE menu = '$menu' && kode_order = '$kode_order' && id_list_order != '$id_list_order'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("Item yang dimasukan telah ada");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
    } else {
        $query = "UPDATE tb_list_order SET menu='$menu', jumlah='$jumlah', catatan='$catatan' WHERE id_list_order='$id_list_order'";
        if (mysqli_query($conn, $query)) {
            $message = '<script>alert("Data berhasil dimasukkan");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
        } else {
            $message = '<script>alert("Data gagal dimasukkan");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
        }
    }
}
echo $message;
