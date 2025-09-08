<?php include_once('header.php'); ?>
<?php include_once('validation.php'); ?>

<?php
// Check user role and include appropriate navigation
if($user_role == 'admin') {
    include_once('nav-admin.php'); 
} else {
    header('location: logout.php');
}
?>

<div class="container mt-5">
    <div class="row">
        <!-- Title Section -->
        <figure class="text-center mb-5">
            <blockquote class="blockquote">
                <h1 class="display-6 fw-bold text-muted">Chart of Accounts</h1>
            </blockquote>
            <figcaption class="blockquote-footer">
                Manage your financial accounts structure
            </figcaption>
        </figure>

        <!-- Form Section for Adding/Editing Accounts -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <?php
                    // Logic for editing existing account
                    if(isset($_GET['edit'])) {
                        $edit_id = $_GET['edit'];
                        $query = $db->query("SELECT * FROM chartofaccounts WHERE id = '$edit_id'");
                        $row = $query->fetch_assoc();

                        $account_name = $row['account_name'];
                        $account_type = $row['account_type'];
                        $parent_id = $row['parent_id'];
                        ?>
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <input type="text" name="account_name" class="form-control" id="account_name" value="<?php echo $account_name; ?>" required>
                                <label for="account_name">Account Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="account_type" class="form-select" id="account_type" required>
                                    <option value="parent" <?php echo ($account_type == 'parent') ? 'selected' : ''; ?>>Parent</option>
                                    <option value="control" <?php echo ($account_type == 'control') ? 'selected' : ''; ?>>Control</option>
                                    <option value="ledger" <?php echo ($account_type == 'ledger') ? 'selected' : ''; ?>>Ledger</option>
                                </select>
                                <label for="account_type">Account Type</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="parent_id" class="form-select" id="parent_id">
                                    <option value="">No Parent</option>
                                    <?php
                                    // Fetch parent accounts
                                    $parent_query = $db->query("SELECT * FROM chartofaccounts WHERE account_type != 'ledger'");
                                    while($parent_row = $parent_query->fetch_assoc()) {
                                        $selected = ($parent_row['id'] == $parent_id) ? 'selected' : '';
                                        echo '<option value="'.$parent_row['id'].'" '.$selected.'>'.$parent_row['account_name'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="parent_id">Parent Account</label>
                            </div>
                            <div class="mb-3">
                                <input type="submit" value="Update Account" name="update_account" class="btn btn-primary">
                                <a href="admin-chart-of-accounts.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                        <?php
                        // Handle form submission for updating account
                        if(isset($_POST['update_account'])) {
                            $account_name = $_POST['account_name'];
                            $account_type = $_POST['account_type'];
                            $parent_id = $_POST['parent_id'] ? $_POST['parent_id'] : null;

                            $sql = $db->query("UPDATE chartofaccounts SET account_name = '$account_name', account_type = '$account_type', parent_id = " . ($parent_id ? $parent_id : "NULL") . " WHERE id = '$edit_id'");

                            if($sql) {
                                echo '<div class="alert alert-success">Account Updated Successfully</div>';
                            } else {
                                echo '<div class="alert alert-danger">Failed to Update Account</div>';
                            }
                        }
                    } else {
                        ?>
                        <!-- Form for adding new account -->
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <input type="text" name="account_name" class="form-control" id="account_name" required>
                                <label for="account_name">Account Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="account_type" class="form-select" id="account_type" required>
                                    <option value="parent">Parent</option>
                                    <option value="control">Control</option>
                                    <option value="ledger">Ledger</option>
                                </select>
                                <label for="account_type">Account Type</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="parent_id" class="form-select" id="parent_id">
                                    <option value="">No Parent</option>
                                    <?php
                                    // Fetch parent accounts
                                    $parent_query = $db->query("SELECT * FROM chartofaccounts WHERE account_type != 'ledger'");
                                    while($parent_row = $parent_query->fetch_assoc()) {
                                        echo '<option value="'.$parent_row['id'].'">'.$parent_row['account_name'].'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="parent_id">Parent Account</label>
                            </div>
                            <div class="mb-3">
                                <input type="submit" value="Add Account" name="add_account" class="btn btn-primary">
                            </div>
                        </form>
                        <?php
                        // Handle form submission for adding new account
                        if(isset($_POST['add_account'])) {
                            $account_name = $_POST['account_name'];
                            $account_type = $_POST['account_type'];
                            $parent_id = $_POST['parent_id'] ? $_POST['parent_id'] : null;

                            $sql = $db->query("INSERT INTO chartofaccounts (account_name, account_type, parent_id) VALUES ('$account_name', '$account_type', " . ($parent_id ? $parent_id : "NULL") . ")");

                            if($sql) {
                                echo '<div class="alert alert-success">Account Added Successfully</div>';
                            } else {
                                echo '<div class="alert alert-danger">Failed to Add Account</div>';
                            }
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Table Section for Listing Accounts -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Account Name</th>
                                <th>Account Type</th>
                                <th>Parent Account</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch and display accounts
                            $query = $db->query("SELECT c1.id, c1.account_name, c1.account_type, c2.account_name AS parent_name 
                                                 FROM chartofaccounts c1 
                                                 LEFT JOIN chartofaccounts c2 ON c1.parent_id = c2.id
                                                 ORDER BY c1.id");
                            if($query->num_rows > 0) {
                                while($row = $query->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo $row['account_name']; ?></td>
                                        <td><?php echo ucfirst($row['account_type']); ?></td>
                                        <td><?php echo $row['parent_name'] ? $row['parent_name'] : 'N/A'; ?></td>
                                        <td>
                                            <a href="admin-chart-of-accounts.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="admin-chart-of-accounts.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this account?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">No accounts found</td>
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

<?php
// Handle account deletion
if(isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    // Check if the account has child accounts
    $check_children = $db->query("SELECT COUNT(*) as count FROM chartofaccounts WHERE parent_id = '$delete_id'");
    $children_count = $check_children->fetch_assoc()['count'];
    
    if($children_count > 0) {
        echo "<script>alert('Cannot delete this account. It has child accounts.');</script>";
    } else {
        $delete_query = $db->query("DELETE FROM chartofaccounts WHERE id = '$delete_id'");
        if($delete_query) {
            echo "<script>alert('Account deleted successfully.'); window.location.href='admin-chart-of-accounts.php';</script>";
        } else {
            echo "<script>alert('Failed to delete account.');</script>";
        }
    }
}
?>

<?php include_once('footer.php'); ?>