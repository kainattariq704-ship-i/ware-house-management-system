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
            <h1 class="display-6 fw-bold text-muted">
                <span>Dashboard</span>
            </h1>
        </blockquote>
        <figcaption class="blockquote-footer">
            Welcome to Warehouse Management System
        </figcaption>
        </figure>



        <div class="col-md-8">


        <h5 class="mb-3 text-muted text-uppercase">
            <span>Personal Information</span>
        </h5>
        <div class="card">
            <div class="card-body">

                <table class="table table-bordered table-striped mb-0">
                    <tr>
                        <th>Username</th>
                        <td><?php echo $user_name; ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo $user_email; ?></td>
                    </tr>
                    <tr>
                        <th>Number</th>
                        <td><?php echo $user_number; ?></td>
                    </tr>
                    <tr>
                        <th>Password</th>
                        <td><?php echo $user_password; ?></td>
                    </tr>
                </table>

            </div>
        </div>


        
        <h5 class="my-3 text-muted text-uppercase">Edit Information</h5>
        <div class="card mb-5">
            <div class="card-body">

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="row d-flex align-items-center mb-3">
                        <div class="col-md-8">
                    <div class="form-floating">
                        <input type="file" name="image" class="form-control" id="image" placeholder="Your image" style="height: 40% !important; padding-top: 32%;">
                        <label for="image">Your Image</label>
                    </div>
                        </div>
                    <div class="col-md-4">
                    <img src="uploads/<?php echo $user_image; ?>" alt="" class="img-fluid" style="width: 100%; height: 200px !important; object-fit: cover;">
                    </div>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="name" value="<?php echo $user_name; ?>" class="form-control" id="floatingInputUsername" placeholder="Your Name" required>
                        <label for="floatingInputUsername">Your name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" name="email" value="<?php echo $user_email; ?>" class="form-control" id="floatingInput" placeholder="name@example.com" required>
                        <label for="floatingInput">Email address</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" name="password" value="<?php echo $user_password; ?>" class="form-control" id="floatingPassword" placeholder="Password" required>
                        <label for="floatingPassword">Password</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" name="number" value="<?php echo $user_number; ?>" class="form-control" id="floatingnumber" placeholder="Number" required>
                        <label for="floatingnumber">Number</label>
                    </div>
                    <div class="mb-0">
                        <button type="submit" name="update-btn" class="btn btn-dark p-3 px-5">Update</button>
                    </div>
                </form>
                <?php 
                

                if(isset($_POST['update-btn'])){


                    $name     = $_POST['name'];
                    $email    = $_POST['email'];
                    $password = $_POST['password'];
                    $number   = $_POST['number'];

                    $image = $_FILES['image']['name'];

                    if(empty($image)){
                        $image = $user_image;
                    }else{
                        $image_tmp = $_FILES['image']['tmp_name'];
                        move_uploaded_file($image_tmp, "uploads/$image");
                    }


                    $check_email = $db->query("SELECT * FROM users WHERE email = '$email' AND id != '$user_id'");
                    if($check_email->num_rows > 0){
                        echo "<div class='alert alert-warning mb-0 mt-3'>Email already exists</div>";
                    }else{

                        $update_info = $db->query("UPDATE users SET name = '$name', email = '$email', password = '$password', number = '$number', image = '$image' WHERE id = '$user_id'");
                        if($update_info){
                            header('location: backend.php');
                        }
                       
                    }

                    
                }
                

                
                ?>

            </div>
        </div>

        

        </div>
        <div class="col-md-4">

        <h5 class="mb-3 text-muted text-uppercase">Total Users</h5>
        <div class="card mb-3">
            <div class="card-body">

            <h1 class="mb-0 pb-0">
                <?php 
                
                $total_users = $db->query("SELECT * FROM users WHERE role = 'user'");
                echo $total_users->num_rows;
                
                ?>
            </h1> <span class="mb-0">Total Users</span>
                
            </div>
        </div>

        <h5 class="mb-3 text-muted text-uppercase">Total Products</h5>
        <div class="card mb-3">
            <div class="card-body">

            <h1 class="mb-0 pb-0">
                <?php 
                
                $productscount = $db->query("SELECT * FROM products");
                echo $productscount->num_rows;
                
                ?>
            </h1> <span class="mb-0">Total Products</span>
                
            </div>
        </div>
        
        

        </div>



    </div>
</div>







<?php include_once('footer.php'); ?>