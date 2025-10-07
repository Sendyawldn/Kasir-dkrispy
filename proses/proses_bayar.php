<?php
include "connect.php";

$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : '';
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : '';
$total = (isset($_POST['total'])) ? htmlentities($_POST['total']) : '';
$uang = (isset($_POST['uang'])) ? htmlentities($_POST['uang']) : '';
$metode_pembayaran = (isset($_POST['metode_pembayaran'])) ? htmlentities($_POST['metode_pembayaran']) : '';
$status = 'Sudah dibayar';

$message = '';

if (!empty($_POST['bayar_validate'])) {
    if ($metode_pembayaran === 'cash') {
        // Proses pembayaran cash
        $kembalian = $uang - $total;
        if ($kembalian < 0) {
            $message = '<script>alert("Nominal Uang Tidak Mencukupi");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
        } else {
            $query = mysqli_query($conn, "INSERT INTO tb_bayar (id_bayar,nominal_uang,total_bayar) VALUES ('$kode_order', '$uang', '$total')");
            if (!$query) {
                $message = '<script>alert("Pembayaran gagal dimasukkan");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
            } else {
                $status_query = mysqli_query($conn, "UPDATE tb_order SET status = '$status' WHERE id_order = '$kode_order'");
                if (!$status_query) {
                    $message = '<script>alert("Pembayaran berhasil, tetapi gagal memperbarui database");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
                } else {
                    $message = '<script>alert("Pembayaran berhasil dimasukkan \nUANG KEMBALIAN Rp ' . $kembalian . '");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
                }
            }
        }
    } elseif ($metode_pembayaran === 'qris') {
        // Proses pembayaran QRIS
        $query = mysqli_query($conn, "INSERT INTO tb_bayar (id_bayar, nominal_uang, total_bayar) VALUES ('$kode_order', '$total', '$total')");
        if (!$query) {
            $message = '<script>alert("Pembayaran gagal dimasukkan");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
        } else {
            $status_query = mysqli_query($conn, "UPDATE tb_order SET status = '$status' WHERE id_order = '$kode_order'");
            if (!$status_query) {
                $message = '<script>alert("Pembayaran berhasil, tetapi gagal memperbarui database");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
            } else {
                $message = '<script>alert("Pembayaran berhasil melalui QRIS");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
            }
        }
    } else {
        $message = '<script>alert("Metode pembayaran tidak valid");window.location="../?x=orderitem&order=' . $kode_order . '&pelanggan=' . $pelanggan . '"</script>';
    }
}

echo $message;
