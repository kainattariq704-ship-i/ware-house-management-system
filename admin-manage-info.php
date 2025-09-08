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



$edit_id = $_GET['id'];
$profile_data_edit = $db->query("SELECT * FROM users WHERE id = '$edit_id'");
if(!$profile_data_edit->num_rows){
    header('location: admin-manage-users.php');
}

$row       = $profile_data_edit->fetch_assoc();
$name     = $row['name'];
$email    = $row['email'];
$number   = $row['number'];
$password = $row['password'];
$old_image = $row['image'];


?>


<div class="container mt-5">
    <div class="row">

        <figure class="text-center mb-5">
            <blockquote class="blockquote">
                <h1 class="display-6 fw-bold text-muted">Update Info</h1>
            </blockquote>
            <figcaption class="blockquote-footer">
                Welcome to Warehouse Management System
            </figcaption>
        </figure>




        <div class="col-md-8 mx-auto">


            <div class="card border-0 shadow">
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" value="<?php echo $name; ?>" class="form-control"
                                id="floatingInputUsername" placeholder="Your Name" required>
                            <label for="floatingInputUsername">Your name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" name="email" value="<?php echo $email; ?>" class="form-control"
                                id="floatingInput" placeholder="name@example.com" required>
                            <label for="floatingInput">Email address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="password" value="<?php echo $password; ?>" class="form-control"
                                id="floatingPassword" placeholder="Password" required>
                            <label for="floatingPassword">Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" name="number" value="<?php echo $number; ?>" class="form-control"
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


                    $check_email = $db->query("SELECT * FROM users WHERE email = '$email' AND id != '$edit_id'");
                    if($check_email->num_rows > 0){
                        echo "<div class='alert alert-warning mb-0 mt-3'>Email already exists</div>";
                    }else{

                        $update_info = $db->query("UPDATE users SET name = '$name', email = '$email', password = '$password', number = '$number' WHERE id = '$edit_id'");
                        if($update_info){
                            echo "<div class='alert alert-success mb-0 mt-3'>Account has been Updated</div>";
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