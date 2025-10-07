<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="container rounded">
    <aside class=" col-lg-2 bg-warning">
        <nav class="navbar navbar-expand-lg bg-warning rounded">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-start bg-warning text-white" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="width: 250px;">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">dKrispy</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">
                            <li class="nav-item">
                                <a class="nav-link 
                                <?php echo ((isset($_GET['x']) && $_GET['x'] == 'Dashboard') || !isset($_GET['x'])) ? 'active link-light' : 'link-white'; ?> 
                                " aria-current="page" href="Dashboard">
                                    <i class="fas fa-home"></i> Dashboard
                                </a>
                            </li>
                            <?php
                            if ($hasil['level'] == 1) {
                            ?>
                                <li class="nav-item">
                                    <a class="nav-link mt-4 
                                <?php echo (isset($_GET['x']) && $_GET['x'] == 'Menu') ? 'active link-light' : 'link-white'; ?>"
                                        href="Menu">
                                        <i class="fas fa-receipt"></i> Daftar Menu
                                    </a>
                                </li>
                            <?php } ?>
                            <li class="nav-item">
                                <a class="nav-link mt-4 
                                <?php echo (isset($_GET['x']) && $_GET['x'] == 'orders') ? 'active link-light' : 'link-white'; ?>"
                                    href="orders">
                                    <i class="fas fa-receipt"></i> Order
                                </a>
                            </li>
                            <?php
                            if ($hasil['level'] == 1) {
                            ?>
                                <li class="nav-item">
                                    <a class="nav-link mt-4
                                <?php echo (isset($_GET['x']) && $_GET['x'] == 'Customer') ? 'active link-light' : 'link-white'; ?>"
                                        href="Customer">
                                        <i class="fas fa-users"></i> Customer
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mt-4
                                <?php echo (isset($_GET['x']) && $_GET['x'] == 'Report')  ? 'active link-light' : 'link-white'; ?> " aria-current="page" href="Report">
                                        <i class="bi-bar-chart-line"></i> Report
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </aside>