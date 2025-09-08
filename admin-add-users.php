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
            <h1 class="display-6 fw-bold text-muted">Add User</h1>
        </blockquote>
        <figcaption class="blockquote-footer">
            Welcome to Warehouse Management System
        </figcaption>
        </figure>



        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    
                <form action="" method="post">
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="floatingInputUsername" placeholder="Your Name" required>
                        <label for="floatingInputUsername">Your name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" required>
                        <label for="floatingInput">Email address</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                        <label for="floatingPassword">Password</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" name="number" class="form-control" id="floatingnumber" placeholder="Number" required>
                        <label for="floatingnumber">Number</label>
                    </div>
                    <div class="mb-3">
                        <h5>Editing Rights </h5>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="edit" id="flexCheckEdit">
                            <label class="form-check-label" for="flexCheckEdit">
                                Edit
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="delete" id="flexCheckDelete">
                            <label class="form-check-label" for="flexCheckDelete">
                                Delete
                            </label>
                        </div>
                    </div>
                    <div class="mb-0">
                        <button type="submit" name="add-btn" class="btn btn-dark p-3 px-5">Add</button>
                    </div>
                </form>
                <?php
                    if(isset($_POST['add-btn'])){
                        $name     = $_POST['name'];
                        $email    = $_POST['email'];
                        $password = $_POST['password'];
                        $number   = $_POST['number'];
                        $role     = 'user';
                        
                        // Validate and sanitize inputs (not shown here for brevity, use validation.php)
                        
                        $permissions = isset($_POST['permissions']) ? $_POST['permissions'] : [];
                        $permissions_str = implode(',', $permissions); // Convert array to comma-separated string
                        
                        $check_email = $db->query("SELECT * FROM users WHERE email = '$email'");
                        if($check_email->num_rows > 0){
                            echo "<div class='alert alert-warning mb-0 mt-3'>Email already exists</div>";
                        }else{
                            $insert = $db->query("INSERT INTO users (name,email,password,number,role,permissions,status) VALUES ('$name','$email','$password','$number','$role','$permissions_str',1)");
                            if($insert){
                                echo "<div class='alert alert-success mb-0 mt-3'>New account has been Created</div>";
                            }else{
                                echo "<div class='alert alert-danger mb-0 mt-3'>Something went wrong</div>";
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