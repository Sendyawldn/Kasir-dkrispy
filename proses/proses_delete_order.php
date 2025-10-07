<?php
include "connect.php";

$kode_order = (isset($_POST['id_order'])) ? htmlentities($_POST['id_order']) : '';

$message = '';

if (!empty($_POST['delete_order_validate'])) {
    $select = mysqli_query($conn, "SELECT kode_order FROM tb_list_order WHERE kode_order = '$kode_order'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("item order telah ada, data order ini tidak bisa dihapus!");window.location="../orders"</script>';
    } else {
        $query = mysqli_query($conn, "DELETE FROM tb_order WHERE id_order ='$kode_order' ");
        if ($query) {
            $message = '<script>alert("Data berhasil dihapus");window.location="../orders"</script>';
        } else {
            $message = '<script>alert("Data gagal dihapus: ' . mysqli_error($conn) . '");window.location="../orders"</script>';
        }
    }
}
echo $message;
