<?php
include "proses/connect.php";
$query = mysqli_query($conn, "SELECT * FROM tb_daftar_menu
    LEFT JOIN tb_kategori_menu ON tb_kategori_menu.id_kat_menu = tb_daftar_menu.kategori");
while ($row = mysqli_fetch_array($query)) {
    $result[] = $row;
}

$query_chart = mysqli_query($conn, "SELECT nama_menu, tb_daftar_menu.id, SUM(tb_list_order.jumlah) AS total_jumlah FROM tb_daftar_menu
LEFT JOIN tb_list_order ON tb_daftar_menu.id = tb_list_order.menu
GROUP BY tb_daftar_menu.id
ORDER BY tb_daftar_menu.id ASC");

// $result_chart = array();
while ($record_chart = mysqli_fetch_array($query_chart)) {
    $result_chart[] = $record_chart;
}
$array_menu = array_column($result_chart, 'nama_menu');
$array_menu_quote = array_map(function ($menu) {
    return "'" . $menu . "'";
}, $array_menu);
$string_menu = implode(',', $array_menu_quote);

$array_jumlah_pesanan = array_column($result_chart, 'total_jumlah');
$string_jumlah_pesanan = implode(',', $array_jumlah_pesanan);

?>

<section class="content col-lg-10 px-md-4">
    <!-- carousel -->
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php
            $slide = 0;
            $firstButton = true;
            foreach ($result as $tombol) {
                ($firstButton) ? $aktif = "active" : $aktif = "";
                $firstButton = false;
            ?>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?php echo $slide; ?>" class="<?php echo $aktif; ?>" aria-current="true" aria-label="<?php echo $slide + 1; ?>"></button>
            <?php
                $slide++;
            } ?>
        </div>
        <div class="carousel-inner rounded">
            <?php
            $firstSlide = true;
            foreach ($result as $data) {
                ($firstSlide) ? $aktif = "active" : $aktif = "";
                $firstSlide = false;
            ?>
                <div class="carousel-item <?php echo $aktif; ?>">
                    <img src="assets/img/<?php echo $data['foto'] ?>" class="img-fluid" style="height:300px; width: 100%; object-fit:cover;" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5><?php echo $data['nama_menu'] ?></h5>
                        <p><?php echo $data['kategori_menu'] ?></p>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- card -->
    <div class="card mt-4 border-0">
        <div class="card-body text-center">
            <h5 class="card-title">Tentang Kami</h5>
            <p class="card-text">dKrispy adalah brand fried chicken lokal yang menghadirkan cita rasa lezat, renyah, dan terjangkau untuk semua kalangan! Dengan tagline “Murah – Nikmat – Kenyang,” dKrispy berkomitmen memberikan pengalaman makan yang memuaskan dan tak terlupakan bagi setiap pelanggan. Dikenal dengan fried chicken yang gurih dan bumbu khas, dKrispy juga menawarkan peluang kemitraan yang mudah dan menguntungkan bagi para mitra yang ingin membuka usaha kuliner sendiri. Tak hanya menjual fried chicken, dKrispy hadir dengan inovasi menu yang bervariasi dan promosi menarik setiap bulannya, menjadikan brand ini favorit di kalangan pencinta kuliner..</p>
            <a href="orders" class="btn btn-primary mt-2">
                <h5>Buat Orderan</h5>
            </a>
        </div>
    </div>

    <!-- Chart -->
    <div class="card mt-4 border-0">
        <div class="card-body text-center">
            <div>
                <canvas id="myChart"></canvas>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [<?php echo $string_menu; ?>],
            datasets: [{
                label: 'Banyak Terjual',
                data: [<?php echo $string_jumlah_pesanan; ?>],
                borderWidth: 1,
                backgroundColor: [
                    'rgba(255, 189, 0, 0.8)',
                ],
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>