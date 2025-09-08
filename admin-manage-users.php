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
            <h1 class="display-6 fw-bold text-muted">All Members</h1>
        </blockquote>
        <figcaption class="blockquote-footer">
            Welcome to Warehouse Management System
        </figcaption>
        </figure>



        <div class="col-md-12">
            <div class="card">
                <div class="card-body">


                <form action="" method="post">
                    <div class="mb-3">
                        <input type="search" name="search" class="form-control p-3" placeholder="Search by name or email" required>
                    </div>
                </form>

                <?php 
              

                if(isset($_GET['reject'])){

                    $reject_email = $_GET['reject'];
                    $reject_request = $db->query("DELETE FROM users WHERE id = '$reject_email'");
                    if($reject_request){
                        header('location: admin-manage-users.php');
                    }

                }

                
                ?>

                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Number</th>
                            <th>Permissions</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        
                        if(isset($_POST['search'])){

                            $search = $_POST['search'];
                            $get_requests = $db->query("SELECT * FROM users WHERE status = '1' AND (name LIKE '%$search%' OR email LIKE '%$search%') AND role != 'admin' ");

                        }else{
                            $get_requests = $db->query("SELECT * FROM users WHERE status = '1' AND role != 'admin'");
                        }
                        if($get_requests->num_rows){
                            $count = 0;
                            while($row = $get_requests->fetch_assoc()){

                                $name     = $row['name'];
                                $email    = $row['email'];
                                $password = $row['password'];
                                $number   = $row['number'];
                                $role     = $row['role'];
                                $image = $row['image'];
                                $permissions = $row['permissions'];
                                $count++;

                                ?>
                                <tr>
                                    <td><?php echo $count; ?></td>
                                    <td><?php echo $name; ?></td>
                                    <td><?php echo $email; ?></td>
                                    <td><?php echo $password; ?></td>
                                    <td><?php echo $number; ?></td>
                                    <td><?php echo $permissions == '' ? 'No Permission' : $permissions; ?></td>
                                    <td>
                                        <a href="admin-manage-info.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-dark">Edit</a>
                                        <a href="admin-manage-users.php?reject=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Delete</a>
                                    </td>
                                <?php

                            }
                        }else{
                            echo "<tr><td colspan='7' class='text-center'>No Requests</td></tr>";
                        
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