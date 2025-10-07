<header>
    <nav class="navbar navbar-expand bg-danger navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand link-warning" href="Dashboard"><i class="bi bi-shop-window"></i> <b>dKrispy</b></a>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php
                            echo $hasil['username'];
                            ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end mt-2 bg-danger">
                            <?php
                            if ($hasil['level'] == 1) {
                            ?>
                                <li class="nav-item">
                                    <a class="nav-link dropdown-item
                                <?php echo (isset($_GET['x']) && $_GET['x'] == 'user') ? 'active link-light' : 'link-white'; ?>"
                                        href="user"><i class="bi bi-person-fill"></i> User
                                    </a>
                                </li>
                            <?php } ?>

                            <li>
                                <a class="dropdown-item" href="logout"><i class="bi bi-box-arrow-left"></i> Log out</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>