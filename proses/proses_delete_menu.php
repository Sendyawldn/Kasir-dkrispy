<?php
include "connect.php";

$id = (isset($_POST['id'])) ? htmlentities($_POST['id']) : '';
$foto = (isset($_POST['foto'])) ? htmlentities($_POST['foto']) : '';

$message = '';

if (!empty($_POST['input_user_validate'])) {
    $query = mysqli_query($conn, "DELETE FROM tb_daftar_menu WHERE id =' $id' ");
    if ($query) {
        unlink("../assets/img/$foto");
        $message = '<script>alert("Data berhasil dihapus");window.location="../Menu"</script>';
    } else {
        $message = '<script>alert("Data gagal dihapus: ' . mysqli_error($conn) . '");window.location="../Menu"</script>';
    }
}
echo $message;
