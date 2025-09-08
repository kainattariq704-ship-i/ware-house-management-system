<nav class="navbar navbar-expand-lg bg-info">
    <div class="container-fluid">
        <a class="navbar-brand text-uppercase text-white" href="#">
        <img src="uploads/<?php echo $user_image; ?>" alt="logo" class="img-fluid rounded-3" style="width: 70px; height: 70px; object-fit: cover;">
            <?php echo $user_name; ?> <sup><small><span class="badge bg-warning text-white">Admin
                        Panel</span></small></sup>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="backend.php">Home</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-add-users.php">Add User</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-manage-users.php">View User</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-products.php">Products</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-warehouses.php">Warehouses</a>
                </li>

                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-products-in-warehouse.php">Products in WH</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-inventory.php">Inventory</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-chart-of-accounts.php">ChartofAccoutns</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-transactions.php">Transactions</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="admin-report.php">Reports</a>
                </li>
                <li class="nav-item mb-0">
                    <a class="nav-link  rounded-2 mb-0 ms-1 text-white" aria-current="page"
                        href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>