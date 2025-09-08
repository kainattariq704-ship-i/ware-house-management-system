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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<div class="container mt-5">
    <div class="row">
        <!-- Title Section -->
        <figure class="text-center mb-5">
            <blockquote class="blockquote">
                <h1 class="display-6 fw-bold text-muted">Manage Inventory Transactions</h1>
            </blockquote>
            <figcaption class="blockquote-footer">
                Welcome to Warehouse Management System
            </figcaption>
        </figure>

        <!-- Form Section for Adding/Editing Inventory Transactions -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <?php
                    // Logic for editing existing inventory transaction
                    if(isset($_GET['edit'])) {
                        $edit_id = $_GET['edit'];
                        $query = $db->query("SELECT * FROM Inventory WHERE id = '$edit_id'");
                        $row = $query->fetch_assoc();

                        $product_id = $row['product_id'];
                        $source_warehouse_id = $row['source_warehouse_id'];
                        $destination_warehouse_id = $row['destination_warehouse_id'];
                        $type = $row['type'];
                        $quantity = $row['quantity'];
                        $remarks = $row['remarks'];
                        $date = $row['date'];
                        ?>
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <select name="source_warehouse_id" class="form-select" id="source_warehouse_id" required>
                                    <option value="">Select Source Warehouse</option>
                                    <?php
                                    // Fetch warehouses from Warehouses table
                                    $warehouse_query = $db->query("SELECT * FROM Warehouses");
                                    while($warehouse_row = $warehouse_query->fetch_assoc()) {
                                        $selected = ($warehouse_row['id'] == $source_warehouse_id) ? 'selected' : '';
                                        echo '<option value="'.$warehouse_row['id'].'" '.$selected.'>'.$warehouse_row['location'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="source_warehouse_id">Select Source Warehouse</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="product_id" class="form-select" id="product_id" required>
                                    <option value="">Select Source Warehouse First</option>
                                </select>
                                <label for="product_id">Select Product</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="destination_warehouse_id" class="form-select" id="destination_warehouse_id" required>
                                    <option value="">Select Destination Warehouse</option>
                                    <?php
                                    // Fetch warehouses from Warehouses table
                                    $warehouse_query = $db->query("SELECT * FROM Warehouses");
                                    while($warehouse_row = $warehouse_query->fetch_assoc()) {
                                        $selected = ($warehouse_row['id'] == $destination_warehouse_id) ? 'selected' : '';
                                        echo '<option value="'.$warehouse_row['id'].'" '.$selected.'>'.$warehouse_row['location'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="destination_warehouse_id">Select Destination Warehouse</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="type" class="form-select" id="type" required>
                                    <option value="">Select Transaction Type</option>
                                    <option value="in" <?php echo ($type == 'in') ? 'selected' : ''; ?>>In</option>
                                    <option value="out" <?php echo ($type == 'out') ? 'selected' : ''; ?>>Out</option>
                                </select>
                                <label for="type">Transaction Type</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" name="quantity" class="form-control" id="quantity" value="<?php echo $quantity; ?>" required>
                                <label for="quantity">Quantity</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="remarks" class="form-control" id="remarks" value="<?php echo $remarks; ?>">
                                <label for="remarks">Remarks</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="datetime-local" name="date" class="form-control" id="date" value="<?php echo date('Y-m-d\TH:i', strtotime($date)); ?>" required>
                                <label for="date">Date</label>
                            </div>
                            <div class="mb-0">
                                <input type="submit" value="Update Inventory Transaction" name="update_inventory" class="btn btn-dark px-5 p-3">
                                <a href="admin-inventory.php" class="btn btn-secondary p-3">Cancel</a>
                            </div>
                        </form>
                        <?php
                        // Handle form submission for updating inventory transaction
                        if(isset($_POST['update_inventory'])) {
                            $product_id = $_POST['product_id'];
                            $source_warehouse_id = $_POST['source_warehouse_id'];
                            $destination_warehouse_id = $_POST['destination_warehouse_id'];
                            $type = $_POST['type'];
                            $quantity = $_POST['quantity'];
                            $remarks = $_POST['remarks'];
                            $date = $_POST['date'];

                            $sql = $db->query("UPDATE Inventory SET product_id = '$product_id', source_warehouse_id = '$source_warehouse_id', destination_warehouse_id = '$destination_warehouse_id', type = '$type', quantity = '$quantity', remarks = '$remarks', date = '$date' WHERE id = '$edit_id'");

                            if($sql) {
                                echo '<div class="alert alert-success mb-0 mt-3">Inventory Transaction Updated Successfully</div>';
                            } else {
                                echo '<div class="alert alert-danger mb-0 mt-3">Failed to Update Inventory Transaction</div>';
                            }
                        }
                    } else {
                        ?>
                        <!-- Form for adding new inventory transaction -->
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <select name="source_warehouse_id" class="form-select" id="source_warehouse_id" required>
                                    <option value="">Select Source Warehouse</option>
                                    <?php
                                    // Fetch warehouses from Warehouses table
                                    $warehouse_query = $db->query("SELECT * FROM Warehouses");
                                    while($warehouse_row = $warehouse_query->fetch_assoc()) {
                                        echo '<option value="'.$warehouse_row['id'].'">'.$warehouse_row['location'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="source_warehouse_id">Select Source Warehouse</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="product_id" class="form-select" id="product_id" required>
                                    <option value="">Select Source Warehouse First</option>
                                </select>
                                <label for="product_id">Select Product</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="destination_warehouse_id" class="form-select" id="destination_warehouse_id" required>
                                    <option value="">Select Destination Warehouse</option>
                                    <?php
                                    // Fetch warehouses from Warehouses table
                                    $warehouse_query = $db->query("SELECT * FROM Warehouses");
                                    while($warehouse_row = $warehouse_query->fetch_assoc()) {
                                        echo '<option value="'.$warehouse_row['id'].'">'.$warehouse_row['location'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="destination_warehouse_id">Select Destination Warehouse</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="type" class="form-select" id="type" required>
                                    <option value="">Select Transaction Type</option>
                                    <option value="in">In</option>
                                    <option value="out">Out</option>
                                </select>
                                <label for="type">Transaction Type</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" name="quantity" class="form-control" id="quantity" placeholder="Enter Quantity" required>
                                <label for="quantity">Quantity</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="remarks" class="form-control" id="remarks" placeholder="Enter Remarks">
                                <label for="remarks">Remarks</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="datetime-local" name="date" class="form-control" id="date" required>
                                <label for="date">Date</label>
                            </div>
                            <div class="mb-0">
                                <input type="submit" value="Add Inventory Transaction" name="add_inventory" class="btn btn-dark px-5 p-3">
                            </div>
                        </form>
                        <?php
                        // Handle form submission for adding new inventory transaction
                        if(isset($_POST['add_inventory'])) {
                            $product_id = $_POST['product_id'];
                            $source_warehouse_id = $_POST['source_warehouse_id'];
                            $destination_warehouse_id = $_POST['destination_warehouse_id'];
                            $type = $_POST['type'];
                            $quantity = $_POST['quantity'];
                            $remarks = $_POST['remarks'];
                            $date = $_POST['date'];

                            $sql = $db->query("INSERT INTO Inventory (product_id, source_warehouse_id, destination_warehouse_id, type, quantity, date, remarks) VALUES ('$product_id', '$source_warehouse_id', '$destination_warehouse_id', '$type', '$quantity', '$date', '$remarks')");

                            if($sql) {
                                echo '<div class="alert alert-success mb-0 mt-3">Inventory Transaction Added Successfully</div>';
                            } else {
                                echo '<div class="alert alert-danger mb-0 mt-3">Failed to Add Inventory Transaction</div>';
                            }
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Table Section for Listing Inventory Transactions -->
        <div class="col-md-12 mt-3 ">
            <div class="card">
                <div class="card-body">
                    <?php 
                    
                    if(isset($_GET['remove'])){

                        $remove_id = $_GET['remove'];

                        $remove_inventory = $db->query("DELETE FROM Inventory WHERE id = '$remove_id'");

                        if($remove_inventory){
                            header('location: admin-inventory.php');
                        }else{
                            echo '<div class="alert alert-danger mb-0 mt-3">Failed to Delete Inventory Transaction</div>';
                        }

                    }
                    
                    ?>
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Product</th>
                                <th>Source Warehouse</th>
                                <th>Destination Warehouse</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Date</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch and display inventory transactions
                            $query = $db->query("SELECT i.id, p.name AS product_name, sw.location AS source_warehouse, dw.location AS destination_warehouse, i.type, i.quantity, i.date, i.remarks FROM Inventory i JOIN Products p ON i.product_id = p.id LEFT JOIN Warehouses sw ON i.source_warehouse_id = sw.id LEFT JOIN Warehouses dw ON i.destination_warehouse_id = dw.id");
                            if($query->num_rows > 0) {
                                $no = 1;
                                while($row = $query->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['product_name']; ?></td>
                                        <td><?php echo $row['source_warehouse']; ?></td>
                                        <td><?php echo $row['destination_warehouse']; ?></td>
                                        <td><?php echo ucfirst($row['type']); ?></td>
                                        <td><?php echo $row['quantity']; ?></td>
                                        <td><?php echo date('M d, Y H:i:s', strtotime($row['date'])); ?></td>
                                        <td><?php echo $row['remarks']; ?></td>
                                        <td>
                                            <?php 
                                            $permissions = explode(',', $user_permissions);
                                            if(in_array('edit', $permissions)) {
                                                echo '<a href="admin-inventory.php?edit='.$row['id'].'" class="btn btn-warning btn-sm">Edit</a>';
                                            }
                                            if(in_array('delete', $permissions)) {
                                                echo '<a href="admin-inventory.php?remove='.$row['id'].'" class="btn btn-danger btn-sm">Delete</a>';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="9" class="text-center">No inventory transactions found</td>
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

<script>
    // jQuery script to handle dynamic dropdowns
    $(document).ready(function() {
        // Fetch products based on selected source warehouse
        $('#source_warehouse_id').change(function() {
            var warehouse_id = $(this).val();
            if(warehouse_id != '') {
                $.ajax({
                    url: 'get_products.php', // PHP script to fetch products based on warehouse ID
                    type: 'post',
                    data: {warehouse_id: warehouse_id},
                    dataType: 'json',
                    success:function(response) {
                        var len = response.length;
                        $('#product_id').empty();
                        $('#product_id').append("<option value=''>Select Product</option>");
                        for( var i = 0; i<len; i++) {
                            var id = response[i]['id'];
                            var name = response[i]['name'];
                            $('#product_id').append("<option value='"+id+"'>"+name+"</option>");
                        }
                    }
                });
            } else {
                $('#product_id').empty();
                $('#product_id').append("<option value=''>Select Source Warehouse First</option>");
            }
        });
    });
</script>

<?php include_once('footer.php'); ?>
