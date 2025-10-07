<?php
include 'proses/connect.php';
$query = mysqli_query($conn, "SELECT * FROM tb_daftar_menu WHERE kategori = 'fried'");
$result = $conn->query($sql);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="card-body my-3 ">
    <div class="row">
        <div class="col d-flex justify-content-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cart">
                <i class="fas fa-shopping-cart total-count"></i>
            </button>
        </div>
        <h3 class="text-center mb-5">FRIED CHICKEN</h3>
    </div>
</div>
<div class="row g-3 d-flex justify-content-center">
    <?php if (mysqli_num_rows($query) > 0): ?>
        <?php foreach ($query as $row) { ?>
            <div class="col-md-5">
                <div class="card mb-3" style="max-width: 540px;">
                    <div class="row g-0 text-center justify-content-center align-items-center">
                        <div class="col-md-4 d-flex justify-content-center align-items-center">
                            <img src="assets/img/<?php echo $row['foto']; ?>" class="img-fluid rounded-start" alt="<?php echo $row['nama_menu']; ?>">
                        </div>
                        <div class="col-md-8 d-flex justify-content-center align-items-center flex-column">
                            <div class="card-body text-center">
                                <h5 class="card-title"><?php echo $row['nama_menu']; ?></h5>
                                <p class="card-text"><strong>Price:</strong> Rp <?php echo $row['harga']; ?></p>
                                <form action="proses_add_to_cart.php" method="POST">
                                    <button type="submit"
                                        data-name="<?php echo $row['nama_menu']; ?>"
                                        data-price="<?php echo $row['harga']; ?>"
                                        class="btn btn-primary">Add to Cart</button>
                                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php else: ?>
        <p class="text-center">Menu tidak ditemukan.</p>
    <?php endif; ?>
</div>