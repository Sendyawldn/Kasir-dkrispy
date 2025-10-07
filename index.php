            <?php
            session_start();
            if (isset($_GET['x']) && $_GET['x'] == 'Dashboard') {
                $page = "home.php";
                include "main.php";
            } elseif (isset($_GET['x']) && $_GET['x'] == 'Menu') {
                if ($_SESSION['level_dkriuk'] == 1) {
                    $page = "menu.php";
                    include "main.php";
                } else {
                    $page = "home.php";
                    include "main.php";
                }
            } elseif (isset($_GET['x']) && $_GET['x'] == 'orders') {
                $page = "orders.php";
                include "main.php";
            } elseif (isset($_GET['x']) && $_GET['x'] == 'Customer') {
                if ($_SESSION['level_dkriuk'] == 1) {
                    $page = "customers.php";
                    include "main.php";
                } else {
                    $page = "home.php";
                    include "main.php";
                }
            } elseif (isset($_GET['x']) && $_GET['x'] == 'user') {
                if ($_SESSION['level_dkriuk'] == 1) {
                    $page = "user.php";
                    include "main.php";
                } else {
                    $page = "home.php";
                    include "main.php";
                }
            } elseif (isset($_GET['x']) && $_GET['x'] == 'Report') {
                if ($_SESSION['level_dkriuk'] == 1) {
                    $page = "report.php";
                    include "main.php";
                } else {
                    $page = "home.php";
                    include "main.php";
                }
            } elseif (isset($_GET['x']) && $_GET['x'] == 'Login') {
                include "login.php";
            } elseif (isset($_GET['x']) && $_GET['x'] == 'logout') {
                include "proses/proses_logout.php";
            } elseif (isset($_GET['x']) && $_GET['x'] == 'orderitem') {
                $page = "order_item.php";
                include "main.php";
            } elseif (isset($_GET['x']) && $_GET['x'] == 'orderan') {
                $page = "cs_order.php";
                include "main.php";
            } elseif (isset($_GET['x']) && $_GET['x'] == 'viewitem') {
                $page = "view_item.php";
                include "main.php";
            } else {
                $page = "home.php";
                include "main.php";
            }
            ?>