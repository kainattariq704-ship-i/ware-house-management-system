<?php include_once('header.php'); ?>
<?php include_once('validation.php'); ?>

<?php
// Check user role and include appropriate navigation
if($user_role == 'admin') {
    include_once('nav-admin.php'); 
} elseif($user_role == 'user') {
    include_once('nav-user.php'); 
} else {
    header('location: logout.php');
}
?>

<div class="container mt-5">
    <div class="row">
        <!-- Title Section -->
        <figure class="text-center mb-5">
            <blockquote class="blockquote">
                <h1 class="display-6 fw-bold text-muted">Manage Products in Warehouse</h1>
            </blockquote>
            <figcaption class="blockquote-footer">
                Welcome to Warehouse Management System
            </figcaption>
        </figure>

        <!-- Form Section for Adding/Editing Products -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <?php
                    // Logic for editing existing product in warehouse
                    if(isset($_GET['edit'])) {
                        $edit_id = $_GET['edit'];
                        $query = $db->query("SELECT * FROM products_in_warehouses WHERE id = '$edit_id'");
                        $row = $query->fetch_assoc();

                        $product_id = $row['product_id'];
                        $warehouse_id = $row['warehouse_id'];
                        $quantity = $row['quantity'];
                        ?>
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <select name="product_id" class="form-select" id="product_id" required>
                                    <option value="">Select Product</option>
                                    <?php
                                    // Fetch products from Products table
                                    $product_query = $db->query("SELECT * FROM Products");
                                    while($product_row = $product_query->fetch_assoc()) {
                                        $selected = ($product_row['id'] == $product_id) ? 'selected' : '';
                                        echo '<option value="'.$product_row['id'].'" '.$selected.'>'.$product_row['name'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="product_id">Select Product</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="warehouse_id" class="form-select" id="warehouse_id" required>
                                    <option value="">Select Warehouse</option>
                                    <?php
                                    // Fetch warehouses from Warehouses table
                                    $warehouse_query = $db->query("SELECT * FROM Warehouses");
                                    while($warehouse_row = $warehouse_query->fetch_assoc()) {
                                        $selected = ($warehouse_row['id'] == $warehouse_id) ? 'selected' : '';
                                        echo '<option value="'.$warehouse_row['id'].'" '.$selected.'>'.$warehouse_row['location'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="warehouse_id">Select Warehouse</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" name="quantity" class="form-control" id="quantity" value="<?php echo $quantity; ?>" required>
                                <label for="quantity">Quantity</label>
                            </div>
                            <div class="mb-0">
                                <input type="submit" value="Update Product in Warehouse" name="update_product" class="btn btn-dark px-5 p-3">
                                <a href="admin-products-in-warehouse.php" class="btn btn-secondary p-3">Cancel</a>
                            </div>
                        </form>
                        <?php
                        // Handle form submission for updating product in warehouse
                        if(isset($_POST['update_product'])) {
                            $product_id = $_POST['product_id'];
                            $warehouse_id = $_POST['warehouse_id'];
                            $quantity = $_POST['quantity'];

                            $sql = $db->query("UPDATE products_in_warehouses SET product_id = '$product_id', warehouse_id = '$warehouse_id', quantity = '$quantity' WHERE id = '$edit_id'");

                            if($sql) {
                                echo '<div class="alert alert-success mb-0 mt-3">Product in Warehouse Updated Successfully</div>';
                            } else {
                                echo '<div class="alert alert-danger mb-0 mt-3">Failed to Update Product in Warehouse</div>';
                            }
                        }
                    } else {
                        ?>
                        <!-- Form for adding new product to warehouse -->
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <select name="product_id" class="form-select" id="product_id" required>
                                    <option value="">Select Product</option>
                                    <?php
                                    // Fetch products from Products table
                                    $product_query = $db->query("SELECT * FROM Products");
                                    while($product_row = $product_query->fetch_assoc()) {
                                        echo '<option value="'.$product_row['id'].'">'.$product_row['name'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="product_id">Select Product</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="warehouse_id" class="form-select" id="warehouse_id" required>
                                    <option value="">Select Warehouse</option>
                                    <?php
                                    // Fetch warehouses from Warehouses table
                                    $warehouse_query = $db->query("SELECT * FROM Warehouses");
                                    while($warehouse_row = $warehouse_query->fetch_assoc()) {
                                        echo '<option value="'.$warehouse_row['id'].'">'.$warehouse_row['location'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="warehouse_id">Select Warehouse</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" name="quantity" class="form-control" id="quantity" placeholder="Enter Quantity" required>
                                <label for="quantity">Quantity</label>
                            </div>
                            <div class="mb-0">
                                <input type="submit" value="Add Product to Warehouse" name="add_product" class="btn btn-dark px-5 p-3">
                            </div>
                        </form>
                        <?php
                        // Handle form submission for adding new product to warehouse
                        if(isset($_POST['add_product'])) {
                            $product_id = $_POST['product_id'];
                            $warehouse_id = $_POST['warehouse_id'];
                            $quantity = $_POST['quantity'];

                            $sql = $db->query("INSERT INTO products_in_warehouses (product_id, warehouse_id, quantity) VALUES ('$product_id', '$warehouse_id', '$quantity')");

                            if($sql) {
                                echo '<div class="alert alert-success mb-0 mt-3">Product Added to Warehouse Successfully</div>';
                            } else {
                                echo '<div class="alert alert-danger mb-0 mt-3">Failed to Add Product to Warehouse</div>';
                            }
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Table Section for Listing Products in Warehouse -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Product Name</th>
                                <th>Warehouse</th>
                                <th>Quantity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch and display products in warehouses
                            $query = $db->query("SELECT piw.id, p.name AS product_name, w.location AS warehouse_location, piw.quantity FROM products_in_warehouses piw JOIN Products p ON piw.product_id = p.id JOIN Warehouses w ON piw.warehouse_id = w.id");
                            if($query->num_rows > 0) {
                                $no = 1;
                                while($row = $query->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['product_name']; ?></td>
                                        <td><?php echo $row['warehouse_location']; ?></td>
                                        <td><?php echo $row['quantity']; ?></td>
                                        <td>
                                            <a href="admin-products-in-warehouse.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="admin-products-in-warehouse.php?remove=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">No products in warehouse</td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('footer.php'); ?>
