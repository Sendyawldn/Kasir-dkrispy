<?php
include 'proses/connect.php';

date_default_timezone_set('Asia/Jakarta');
$query = mysqli_query($conn, "SELECT tb_order.*,tb_bayar.*, name, SUM(harga * jumlah) AS harganya FROM tb_order
    LEFT JOIN tb_user ON tb_user.id = tb_order.pelayan
    LEFT JOIN tb_list_order ON tb_list_order.kode_order = tb_order.id_order
    LEFT JOIN tb_daftar_menu ON tb_daftar_menu.id = tb_list_order.menu
    LEFT JOIN tb_bayar ON tb_bayar.id_bayar = tb_order.id_order
    GROUP BY id_order ORDER BY waktu_order DESC");
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}

?>

<section class="content px-md-4">
    <div class="card">
        <div class="card-header">
            Halaman Customers
        </div>
        <div class=" table-responsive px-3">
            <table class="table table-hover display" id="example">
                <thead>
                    <tr class="text-nowrap">
                        <th scope="col">No</th>
                        <th scope="col">kode order</th>
                        <th scope="col">Pelanggan</th>
                        <th scope="col">Total harga</th>
                        <th scope="col">Pelayan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Waktu Order</th>
                        <th scope="col">Orderan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($result as $row) {
                    ?>
                        <tr>
                            <th scope="row" class="sorting_1">
                                <?php echo $no++ ?>
                            </th>
                            <td>
                                <?php echo $row['id_order'] ?>
                            </td>
                            <td>
                                <?php echo $row['pelanggan'] ?>
                            </td>
                            <td>
                                <?php echo number_format((int)$row['harganya'], 0, ',', '.')  ?>
                            </td>
                            <td>
                                <?php echo $row['name'] ?>
                            </td>
                            <td>
                                <?php echo (!empty($row['id_bayar'])) ? "<span class='badge text-bg-success'>Sudah dibayar</span>" : ""; ?>
                            </td>
                            <td>
                                <?php echo $row['waktu_order'] ?>
                            </td>
                            <td>
                                <div class="d-flex ">
                                    <a class="btn btn-info btn-sm me-1" href="./?x=orderan&order=<?php echo $row['id_order'] . "&pelanggan=" . $row['pelanggan'] ?>"><i id="toggleIcon" class="bi bi-eye"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>