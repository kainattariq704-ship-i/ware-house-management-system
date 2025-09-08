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
            <h1 class="display-6 fw-bold text-muted">Manage Products</h1>
        </blockquote>
        <figcaption class="blockquote-footer">
            Welcome to Warehouse Management System
        </figcaption>
        </figure>



        <div class="col-md-4">
            <div class="card">
                <div class="card-body">

                <?php
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];

    // Fetch product details from the database
    $query = $db->query("SELECT * FROM products WHERE id = '$edit_id'");
    $row = $query->fetch_assoc();

    $product_id = $row['id'];
    $product_name = $row['name'];
    $product_brand = $row['brand'];
    $product_description = $row['description'];
    $currentImage = $row['productImage'];

    if (isset($_POST['update_product'])) {
        $name = $_POST['name'];
        $brand = $_POST['brand'];
        $description = $_POST['description'];
        $productImage = $_FILES['productImage']['name'];
        $tempImage = $_FILES['productImage']['tmp_name'];

        // Determine the image destination
        $destination = __DIR__ . "/images/" . $productImage;

        // Handle image upload if a new image is provided
        if (!empty($productImage)) {
            if (move_uploaded_file($tempImage, $destination)) {
                // Update product with new image
                $sql = $db->query("UPDATE products SET name = '$name', brand = '$brand', description = '$description', productImage = '$productImage' WHERE id = '$edit_id'");

                if ($sql) {
                    echo '<div class="alert alert-success mb-0 mt-3">Product Updated Successfully</div>';
                } else {
                    echo '<div class="alert alert-danger mb-0 mt-3">Failed to Update Product</div>';
                }
            } else {
                echo '<div class="alert alert-danger mb-0 mt-3">Failed to Upload Product Image</div>';
            }
        } else {
            // Update product without changing the image
            $sql = $db->query("UPDATE products SET name = '$name', brand = '$brand', description = '$description' WHERE id = '$edit_id'");

            if ($sql) {
                echo '<div class="alert alert-success mb-0 mt-3">Product Updated Successfully</div>';
            } else {
                echo '<div class="alert alert-danger mb-0 mt-3">Failed to Update Product</div>';
            }
        }
    }
?>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-floating mb-3">
            <input type="text" name="name" class="form-control" id="product-name" value="<?php echo $product_name; ?>" required>
            <label for="product-name">Product Name</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" name="brand" class="form-control" id="product-brand" value="<?php echo $product_brand; ?>" required>
            <label for="product-brand">Product Brand</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" name="description" class="form-control" id="product-description" value="<?php echo $product_description; ?>" required>
            <label for="product-description">Product Description</label>
        </div>
        <div class="form-floating mb-3">
            <label for="productImage">Current Image:</label>
            <br>
            <img src="images/<?php echo $currentImage; ?>" height="100" alt="Product Image">
            <br><br>
            <label for="productImage">Upload New Image (Optional):</label>
            <input type="file" id="productImage" name="productImage" class="form-control">
        </div>
        <div class="mb-0">
            <input type="submit" value="Update Product" name="update_product" class="btn btn-dark px-5 p-3">
            <a href="admin-products.php" class="btn btn-secondary p-3">Cancel</a>
        </div>
    </form>
                    <?php 
                    
                    if (isset($_POST['update_product'])) {
                        $name = $_POST['name'];
                        $brand = $_POST['brand'];
                        $description = $_POST['description'];
                        $productImage = $_FILES['productImage']['name'];
                        $tempImage = $_FILES['productImage']['tmp_name'];
                        $destination = __DIR__ . "/images/" . $productImage;
                    
                        // Attempt to move the uploaded file to the images folder
                        if (move_uploaded_file($tempImage, $destination)) {
                            $sql = $db->query("UPDATE products SET name = '$name', brand = '$brand', description = '$description', productImage = '$productImage' WHERE id = '$edit_id'");
                    
                            if ($sql) {
                                echo '<div class="alert alert-success mb-0 mt-3">Product Updated Successfully</div>';
                            } else {
                                echo '<div class="alert alert-danger mb-0 mt-3">Failed to Update Product</div>';
                            }
                        } else {
                            echo '<div class="alert alert-danger mb-0 mt-3">Failed to Upload Product Image</div>';
                        }
                    }
                    

                }else{
                    ?>
                    
                
                <form action="admin-products.php" method="post" enctype="multipart/form-data" >
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="product-name" placeholder="Enter product Name" required>
                        <label for="product-name">product Name</label>
                    </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="brand" class="form-control" id="product-brand" placeholder="Enter Product Brand" required>
                            <label for="product-brand">product Brand</label>
                        </div>
                    <div class="form-floating mb-3"> 
                        <input type="text" name="description" class="form-control" id="product-description" placeholder="Enter product description" required>
                        <label for="product-description">product description</label>
                    </div>
                    <div class="form-floating mb-3"> 
                    <input type="file" name="productImage" accept="image/*" class="form-control" id="productImage" placeholder="Upload Product Image" required>
                        <label for="productImage">Product Image</label>
                    </div>
                    <div class="mb-0">
                        <input type="submit" value="Add product" name="add_product" class="btn btn-dark px-5 p-3">
                    </div>
                </form>
                <?php 
                if (isset($_POST['add_product'])) {
                    $name = $_POST['name'];
                    $brand = $_POST['brand'];
                    $description = $_POST['description'];
                    $productImage = $_FILES['productImage']['name'];
                    $tempImage = $_FILES['productImage']['tmp_name'];
                    $destination = __DIR__ . "/images/" . $productImage;
                
                    // Attempt to move the uploaded file to the images folder
                    if (move_uploaded_file($tempImage,$destination)) {
                        // Insert product details into the database
                        $sql = $db->query("INSERT INTO products (name, brand, description, productImage) VALUES ('$name', '$brand', '$description', '$productImage')");
                
                        if ($sql) {
                            echo '<div class="alert alert-success mb-0 mt-3">Product Added Successfully</div>';
                        } else {
                            echo '<div class="alert alert-danger mb-0 mt-3">Failed to Add Product</div>';
                        }
                    } else {
                        echo '<div class="alert alert-danger mb-0 mt-3">Failed to Upload Product Image</div>';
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

                    $sql = $db->query("DELETE FROM products WHERE id = '$remove_id'");

                    if($sql){
                        header('location: admin-products.php');
                    }else{
                        header('location: admin-products.php');
                    }

                }
                
                ?>

                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>description</th>
                            <th>Product Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        
                        $query = $db->query("SELECT * FROM products");
                        if($query->num_rows){
                        
                            $no = 1;
                            while($row = $query->fetch_assoc()){
                        
                                $product_id    = $row['id'];
                                $product_name  = $row['name'];
                                $product_brand  = $row['brand'];
                                $product_description = $row['description'];
                                $productImage = $row['productImage'];
                                

                        
                                ?>
                        
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $product_name; ?></td>
                                    <td><?php echo $product_brand; ?></td>
                                    <td><?php echo $product_description; ?></td>
                                    <td><img src="images/<?php echo $productImage; ?>" height="100" width="100"></td>
                                    <td>
                                        <a href="admin-products.php?edit=<?php echo $product_id; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="admin-products.php?remove=<?php echo $product_id; ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                        
                                <?php
                        
                            }

                        }else{
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">No product Found</td>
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