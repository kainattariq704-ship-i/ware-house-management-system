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
                <h1 class="display-6 fw-bold text-muted">Dashboard</h1>
            </blockquote>
            <figcaption class="blockquote-footer">
                Welcome to Warehouse Management System
            </figcaption>
        </figure>



        <div class="col-md-8 mx-auto">


            <h5 class="mb-3 text-muted text-uppercase">Personal Information</h5>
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
            <div class="card">
                <div class="card-body">

                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" value="<?php echo $user_name; ?>" class="form-control"
                                id="floatingInputUsername" placeholder="Your Name" required>
                            <label for="floatingInputUsername">Your name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" name="email" value="<?php echo $user_email; ?>" class="form-control"
                                id="floatingInput" placeholder="name@example.com" required>
                            <label for="floatingInput">Email address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="password" value="<?php echo $user_password; ?>"
                                class="form-control" id="floatingPassword" placeholder="Password" required>
                            <label for="floatingPassword">Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" name="number" value="<?php echo $user_number; ?>" class="form-control"
                                id="floatingnumber" placeholder="Number" required>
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


                    $check_email = $db->query("SELECT * FROM users WHERE email = '$email' AND id != '$user_id'");
                    if($check_email->num_rows > 0){
                        echo "<div class='alert alert-warning mb-0 mt-3'>Email already exists</div>";
                    }else{

                        $update_info = $db->query("UPDATE users SET name = '$name', email = '$email', password = '$password', number = '$number' WHERE id = '$user_id'");
                        if($update_info){
                            header('location: backend-user.php');
                        }
                       
                    }

                    
                }
                

                
                ?>

                </div>
            </div>


        </div>



    </div>
</div>







<?php include_once('footer.php'); ?>