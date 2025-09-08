<?php include_once('header.php'); ?>
<?php include_once('validation.php'); ?>
<?php 

if($user_role == 'admin'){

    include_once('nav-admin.php'); 

}elseif($user_role == 'user'){

    include_once('nav-user.php'); 

}else{
    header('location: logout.php');
}

?>


<div class="container mt-5">
    <div class="row">


        <figure class="text-center mb-5">
        <blockquote class="blockquote">
            <h1 class="display-6 fw-bold text-muted">Manage warehouses</h1>
        </blockquote>
        <figcaption class="blockquote-footer">
            Welcome to Warehouse Management System
        </figcaption>
        </figure>



        <div class="col-md-4">
            <div class="card">
                <div class="card-body">

                <?php 
                
                if(isset($_GET['edit'])){

                    $edit_id = $_GET['edit'];

                    $query = $db->query("SELECT * FROM warehouses WHERE id = '$edit_id'");
                    $row = $query->fetch_assoc();

                    $warehouse_id    = $row['id'];
                    $warehouse_name  = $row['name'];
                    $warehouse_location  = $row['location'];
                    $warehouse_city = $row['city'];

                    ?>
                    <form action="" method="post">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control" id="warehouse-name" value="<?php echo $warehouse_name; ?>">
                            <label for="warehouse-name">warehouse Name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="location" class="form-control" id="warehouse-location" value="<?php echo $warehouse_location; ?>">
                            <label for="warehouse-location">warehouse location</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="city" class="form-control" id="warehouse-city" value="<?php echo $warehouse_city; ?>">
                            <label for="warehouse-city">warehouse city</label>
                        </div>
                        <div class="mb-0">
                            <input type="submit" value="Update warehouse" name="update_warehouse" class="btn btn-dark px-5 p-3">
                        <a href="admin-warehouses.php" class="btn btn-secondary p-3">X</a>
                        </div>
                    </form>
                    <?php 
                    
                    if(isset($_POST['update_warehouse'])){

                        $name    = $_POST['name'];
                        $location    = $_POST['location'];
                        $city   = $_POST['city'];


                        $sql = $db->query("UPDATE warehouses SET name = '$name', location = '$location', city = '$city' WHERE id = '$edit_id'");

                        if($sql){
                            echo '<div class="alert alert-success mb-0 mt-3">warehouse Updated Successfully</div>';
                        }else{
                            echo '<div class="alert alert-danger mb-0 mt-3">Failed to Update warehouse</div>';
                        }
                    }

                }else{
                    ?>
                    
                
                <form action="" method="post">
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="warehouse-name" placeholder="Enter warehouse Name" required>
                        <label for="warehouse-name">warehouse Name</label>
                    </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="location" class="form-control" id="warehouse-location" placeholder="Enter warehouse location" required>
                            <label for="warehouse-location">warehouse location</label>
                        </div>
                    <div class="form-floating mb-3"> 
                        <input type="text" name="city" class="form-control" id="warehouse-city" placeholder="Enter warehouse city" required>
                        <label for="warehouse-city">warehouse city</label>
                    </div>
                    <div class="mb-0">
                        <input type="submit" value="Add warehouse" name="add_warehouse" class="btn btn-dark px-5 p-3">
                    </div>
                </form>
                <?php 
                
                if(isset($_POST['add_warehouse'])){

                    $name = $_POST['name'];
                    $location = $_POST['location'];
                    $city = $_POST['city'];

                    $sql = $db->query("INSERT INTO warehouses (name, location, city) VALUES ('$name', '$location', '$city')");

                    if($sql){
                        echo '<div class="alert alert-success mb-0 mt-3">warehouse Added Successfully</div>';
                    }else{
                        echo '<div class="alert alert-danger mb-0 mt-3">Failed to Add warehouse</div>';
                    }


                }
                

                
                ?>

<?php
                }
                
                ?>

                </div>
            </div>
        </div>


        <div class="col-md-8">
            <div class="card">
                <div class="card-body">


                <?php 
                
                if(isset($_GET['remove'])){

                    $remove_id = $_GET['remove'];

                    $sql = $db->query("DELETE FROM warehouses WHERE id = '$remove_id'");

                    if($sql){
                        header('location: admin-warehouses.php');
                    }else{
                        header('location: admin-warehouses.php');
                    }

                }
                
                ?>

                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>city</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        
                        $query = $db->query("SELECT * FROM warehouses");
                        if($query->num_rows){
                        
                            $no = 1;
                            while($row = $query->fetch_assoc()){
                        
                                $warehouse_id    = $row['id'];
                                $warehouse_name  = $row['name'];
                                $warehouse_location  = $row['location'];
                                $warehouse_city = $row['city'];
                        
                                ?>
                        
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $warehouse_name; ?></td>
                                    <td><?php echo $warehouse_location; ?></td>
                                    <td><?php echo $warehouse_city; ?></td>
                                    <td>
                                        <a href="admin-warehouses.php?edit=<?php echo $warehouse_id; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="admin-warehouses.php?remove=<?php echo $warehouse_id; ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                        
                                <?php
                        
                            }

                        }else{
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">No warehouse Found</td>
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