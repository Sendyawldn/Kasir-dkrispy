<?php
include 'proses/connect.php';

$query = mysqli_query($conn, "SELECT *, SUM(harga * jumlah) AS harganya, tb_order.waktu_order FROM tb_list_order
    LEFT JOIN tb_order ON tb_order.id_order = tb_list_order.kode_order
    LEFT JOIN tb_daftar_menu ON tb_daftar_menu.id = tb_list_order.menu
    LEFT JOIN tb_bayar ON tb_bayar.id_bayar = tb_order.id_order
    GROUP BY id_list_order
    HAVING tb_list_order.kode_order = $_GET[order]
");

$kode = $_GET['order'];
$pelanggan = $_GET['pelanggan'];

while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}

// ?x=orderitem&order=value
$select_menu = mysqli_query($conn, "SELECT id,nama_menu FROM tb_daftar_menu");

?>

<section class="content px-md-4">
    <div class="card">
        <div class="card-header">
            Halaman Order Item
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-floating mb-3">
                        <input disabled type="text" class="form-control" id="kodeorder" value="<?php echo $kode; ?>">
                        <label for="kodeorder">Kode Order</label>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-floating mb-3">
                        <input disabled type="text" class="form-control" id="pelanggan" value="<?php echo $pelanggan; ?>">
                        <label for="pelanggan">Nama Pelanggan</label>
                    </div>
                </div>
            </div>

            <!-- Tambah Item -->
            <div class="modal fade" id="tambahItem" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pesanan</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_orderitem.php" method="POST">
                                <input type="hidden" name="kode_order" value="<?php echo $kode; ?>">
                                <input type="hidden" name="pelanggan" value="<?php echo $pelanggan; ?>">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="menu" id="">
                                                <option selected hidden value="">Pilih Menu</option>
                                                <?php
                                                foreach ($select_menu as $value) {
                                                    echo "<option value='" . $value['id'] . "'>" . $value['nama_menu'] . "</option>";
                                                }
                                                ?>
                                            </select>
                                            <label for="menu">Menu Makanan</label>
                                            <div class="invalid-feedback">
                                                Pilih Menu
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control" id="floatingInput" placeholder="Jumlah Porsi" name="jumlah" required>
                                            <label for=" floatingInput">Jumlah Porsi</label>
                                            <div class="invalid-feedback">
                                                Masukkan Jumlah Porsi.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="catatan" placeholder="catatan" name="catatan">
                                            <label for="pelanggan">Catatan</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="input_orderitem_validate" value="12345">Save changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            if (empty($result)) {
                echo "Data Menu Makanan tidak ada";
            } else {
                foreach ($result as $row) {
            ?>

                    <!-- edit -->
                    <div class="modal fade" id="ModalEdit<?php echo $row['id_list_order']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Order Makanan</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form class="needs-validation" novalidate action="proses/proses_edit_orderitem.php" method="POST">
                                        <input type="hidden" name="id_list_order" value="<?php echo $row['id_list_order']; ?>">
                                        <input type="hidden" name="kode_order" value="<?php echo $kode; ?>">
                                        <input type="hidden" name="pelanggan" value="<?php echo $pelanggan; ?>">
                                        <div class="row">
                                            <div class="col-lg-8">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" name="menu" id="">
                                                        <option selected hidden value="">Pilih Menu</option>
                                                        <?php
                                                        foreach ($select_menu as $value) {
                                                            if ($row['menu'] == $value['id']) {
                                                                echo "<option selected value='" . $value['id'] . "'>" . $value['nama_menu'] . "</option>";
                                                            } else {
                                                                echo "<option value='" . $value['id'] . "'>" . $value['nama_menu'] . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    <label for="menu">Menu Makanan</label>
                                                    <div class="invalid-feedback">
                                                        Pilih Menu
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-floating mb-3">
                                                    <input type="number" class="form-control" id="floatingInput" placeholder="Jumlah Porsi" name="jumlah" required value="<?php echo $row['jumlah']; ?>">
                                                    <label for=" floatingInput">Jumlah Porsi</label>
                                                    <div class="invalid-feedback">
                                                        Masukkan Jumlah Porsi.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="catatan" placeholder="catatan" name="catatan" value="<?php echo $row['catatan']; ?>">
                                                    <label for="pelanggan">Catatan</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary" name="edit_orderitem_validate" value="12345">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- delete -->
                    <div class="modal fade" id="ModalDelete<?php echo $row['id_list_order']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Order Makanan</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form class="needs-validation" novalidate action="proses/proses_delete_orderitem.php" method="POST">
                                        <input type="hidden" value="<?php echo $row['id_list_order'] ?>" name="id_list_order">
                                        <input type="hidden" name="kode_order" value="<?php echo $kode; ?>">
                                        <input type="hidden" name="pelanggan" value="<?php echo $pelanggan; ?>">
                                        <div class="col-lg-12">
                                            Apakah anda ingin menghapus menu <b><?php echo $row['nama_menu'] ?></b> ?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-danger" name="delete_orderitem_validate" value="1234">Hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php
                }

                ?>

                <!-- Bayar -->
                <div class="modal fade" id="bayar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Pembayaran</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr class="text-nowrap">
                                                <th scope="col">Menu</th>
                                                <th scope="col">Harga</th>
                                                <th scope="col">Qty</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Catatan</th>
                                                <th scope="col">Total Harga</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total = 0;
                                            foreach ($result as $row) {
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $row['nama_menu'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo number_format((int)$row['harga'], 0, ',', '.')  ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $row['jumlah'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $row['status'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $row['catatan'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo number_format((int)$row['harganya'], 0, ',', '.')  ?>
                                                    </td>
                                                </tr>
                                            <?php
                                                $total += $row['harganya'];
                                            }
                                            ?>
                                            <tr>
                                                <td colspan="5" class="fw-bold">
                                                    Total Harga
                                                </td>
                                                <td class="fw-bold">
                                                    <?php echo number_format($total, 0, ',', '.')  ?>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <span class="text-danger fs-6 fw-semibold mb-2">Apakah Anda Ingin Melakukan Pembayaran?</span>
                                <form class="needs-validation" novalidate action="proses/proses_bayar.php" method="POST">
                                    <input type="hidden" name="kode_order" value="<?php echo $kode; ?>">
                                    <input type="hidden" name="pelanggan" value="<?php echo $pelanggan; ?>">
                                    <input type="hidden" name="total" value="<?php echo $total; ?>">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-floating mb-3">
                                                <select class="form-select" id="paymentMethod" name="metode_pembayaran" required onchange="togglePaymentFields()">
                                                    <option value="" disabled selected>Pilih Metode Pembayaran</option>
                                                    <option value="cash">Cash</option>
                                                    <option value="qris">QRIS</option>
                                                </select>
                                                <label for="paymentMethod">Metode Pembayaran</label>
                                                <div class="invalid-feedback">
                                                    Pilih metode pembayaran.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12" id="cashField" style="display: none;">
                                            <div class="form-floating mb-3">
                                                <input type="number" class="form-control" id="floatingInput" placeholder="Nominal Uang" name="uang">
                                                <label for="floatingInput">Nominal Uang</label>
                                                <div class="invalid-feedback">
                                                    Masukkan Nominal Uang.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12" id="qrisField" style="display: none; text-align: center;">
                                            <img src="assets/img/qris.jpg" alt="QRIS" class="img-fluid" style="max-width: 300px;">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="bayar_validate" value="12345">Bayar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class=" table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="text-nowrap">
                                <th scope="col">Menu</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Status</th>
                                <th scope="col">Catatan</th>
                                <th scope="col">Total</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total = 0;
                            foreach ($result as $row) {
                            ?>
                                <tr>
                                    <td>
                                        <?php echo $row['nama_menu'] ?>
                                    </td>
                                    <td>
                                        <?php echo number_format((int)$row['harga'], 0, ',', '.')  ?>
                                    </td>
                                    <td>
                                        <?php echo $row['jumlah'] ?>
                                    </td>
                                    <td>
                                        <?php echo (!empty($row['id_bayar'])) ? "<span class='badge text-bg-success'>Sudah dibayar</span>" : ""; ?>
                                    </td>
                                    <td>
                                        <?php echo $row['catatan'] ?>
                                    </td>
                                    <td>
                                        <?php echo number_format((int)$row['harganya'], 0, ',', '.')  ?>
                                    </td>
                                    <td>
                                        <div class="d-flex ">
                                            <button class="<?php echo (!empty($row['id_bayar'])) ? "btn btn-secondary btn-sm me-1 disabled" : "btn btn-warning btn-sm me-1";  ?>" data-bs-toggle="modal" data-bs-target="#ModalEdit<?php echo $row['id_list_order']; ?>">
                                                <i id="toggleIcon" class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="<?php echo (!empty($row['id_bayar'])) ? "btn btn-secondary btn-sm me-1 disabled" : "btn btn-danger btn-sm me-1";  ?>" data-bs-toggle="modal" data-bs-target="#ModalDelete<?php echo $row['id_list_order']; ?>">
                                                <i id="toggleIcon" class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $total += $row['harganya'];
                            }
                            ?>
                            <tr>
                                <td colspan="5" class="fw-bold">
                                    Total Harga
                                </td>
                                <td class="fw-bold">
                                    <?php echo number_format($total, 0, ',', '.')  ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php
            }
            ?>
            <div class="mt-2">
                <button class="<?php echo $retVal = (!empty($row['id_bayar'])) ? "btn btn-secondary disabled" : "btn btn-success";  ?> " data-bs-toggle="modal" data-bs-target="#tambahItem"> <i class="bi bi-plus-circle-fill"></i> Tambah Pesanan</button>
                <button class="<?php echo $retVal = (!empty($row['id_bayar'])) ? "btn btn-secondary disabled" : "btn btn-primary";  ?>" data-bs-toggle="modal" data-bs-target="#bayar"> <i class="bi bi-cash-coin"></i> Bayar</button>

                <button onclick="printStruk()" class="btn btn-info text-white"><i class="bi bi-printer-fill"></i> Cetak Struk</button>

                <a href="orders" class="btn btn-info text-white" style="margin-left: 75%;">Kembali</a>
            </div>
        </div>
    </div>


    <div id="strukContent" class="d-none">
        <style>
            #struk {
                font-family: Arial, Helvetica, sans-serif;
                font-size: 14px;
                max-width: 500px;
                border: 1px solid #ccc;
                padding: 10px;
                width: 80mm;
            }

            #struk h2 {
                text-align: center;
                color: #333;
            }

            #struk p {
                margin: 5px 0;
            }

            #struk table {
                font-size: 12px;
                border-collapse: collapse;
                margin-top: 10px;
                width: 100%;
            }

            #struk th,
            #struk td {
                border: 1px solid #ccc;
                padding: 8px;
                text-align: left;
            }

            #struk .ty {
                text-align: center;
                padding-top: 3px;
            }
        </style>
        <div id="struk">
            <h2>Struk Pembayaran dKrispy</h2>
            <p>Kode Order : <?php echo $kode ?></p>
            <p>Pelanggan : <?php echo $pelanggan ?></p>
            <p>Waktu Order : <?php echo date('d.m.Y/ H:i:s', strtotime($result[0]['waktu_order'])) ?></p>

            <table>
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    $kembalian = 0;
                    foreach ($result as $row) {
                    ?>
                        <tr>
                            <td>
                                <?php echo $row['nama_menu'] ?>
                            </td>
                            <td>
                                <?php echo number_format((int)$row['harga'], 0, ',', '.')  ?>
                            </td>
                            <td>
                                <?php echo $row['jumlah'] ?>
                            </td>
                            <td>
                                <?php echo number_format((int)$row['harganya'], 0, ',', '.')  ?>
                            </td>
                        </tr>
                    <?php
                        $total += $row['harganya'];
                        $uang = $row['nominal_uang'];
                        $kembalian = $uang - $total;
                    }
                    ?>
                    <tr>
                        <td colspan="3" class="fw-bold">
                            Total Harga
                        </td>
                        <td class="fw-bold">
                            <?php echo number_format($total, 0, ',', '.')  ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" class="fw-bold">
                            Pembayaran
                        </td>
                        <td class="fw-bold">
                            <?php echo number_format($uang, 0, ',', '.')  ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" class="fw-bold">
                            Kembalian
                        </td>
                        <td class="fw-bold">
                            <?php echo number_format($kembalian, 0, ',', '.')  ?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p class="ty">Terima Kasih</p>
            <p class="ty">Silahkan dinikmati</p>
        </div>
    </div>
</section>


<script>
    <?php include "assets/js/printStruk.js"; ?>

    function togglePaymentFields() {
        const method = document.getElementById('paymentMethod').value;
        const cashField = document.getElementById('cashField');
        const qrisField = document.getElementById('qrisField');

        if (method === 'cash') {
            cashField.style.display = 'block';
            qrisField.style.display = 'none';
        } else if (method === 'qris') {
            cashField.style.display = 'none';
            qrisField.style.display = 'block';
        } else {
            cashField.style.display = 'none';
            qrisField.style.display = 'none';
        }
    }
</script>