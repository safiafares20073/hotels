<?php
require_once('header.php');
?>
<!-- main change -->
<main class="col-md-9 ms-sm-auto col-lg-11 px-md-4">
    <h2>Edit User</h2>
    <hr>
    <?php
    if (isset($_GET['id'])) {
    $id = $_GET['id'];
    require_once('../config.php');
    $sql = "select * from user where user_id = '$id'";
    $exe = mysqli_query($conn,$sql);
    if (!$exe) {
        echo("Selected Erorr" . mysqli_close($conn));
    }
    $row = mysqli_fetch_assoc($exe);
        $id = $row['user_id'];
        $name = $row['user_name'];
        $pass = $row['user_password1'];
        $email = $row['user_email'];
        $per = $row['user_type'];
        $img = $row['user_img'];
        if(isset($_POST['save_edit'])){
                if (isset($_FILES['user_uplode']) && !empty($_FILES['user_uplode']['tmp_name'])) {
                    $folder ="../Uplode/";
                    $img = $_FILES['user_uplode']['name'];
                    $tmp = $_FILES['user_uplode']['tmp_name'];
                    $id = $_POST['myid'];
                    $name = $_POST['user_name'];
                    $password = md5($_POST['user_password1']);
                    $email = $_POST['user_email'];
                
                    $type = $_POST['user_per'];
                    $sql = "update user set user_name = '$name', user_password = '$password', user_email = '$email',
                     user_type = '$type' , 
                    user_img = '$img'  WHERE user_id = $id";
                    $exe = mysqli_query($conn,$sql);
                    if(!$exe){
                        echo "Update Error" . mysqli_error($conn);
                    }
                    else{
                        move_uploaded_file($tmp,$folder.$img);
                        header('location:users.php');
                    }     
                }
                else {
                    $id = $_POST['myid'];
                    $name = $_POST['user_name'];
                    $password = md5($_POST['user_password1']);
                    $email = $_POST['user_email'];
                    $type = $_POST['user_per'];
                    $sql = "update user set user_name = '$name', user_password = '$password', user_email = '$email',
                     user_type = '$type' , 
                    user_img = '$img'  WHERE user_id = $id";
                    $exe = mysqli_query($conn,$sql);
                    if(!$exe){
                        echo "Update Error" . mysqli_error($conn);
                    }
                    else {
                        header('location:users.php');
                    }
                }      
            }
    }
    mysqli_close($conn);
    ?>
    <form name="User" id="edit_user" action="" method="POST" enctype="multipart/form-data">
        <div class="table-responsive">
            <table class="table">
                <tr>
                    <td><label class="form-label">Name:</label></td>
                    <td><input class="form-control" id="name" type="text" value="<?php echo $name; ?>" name="user_name" placeholder="FristName MiddlelName LastName"></td>
                </tr>
                <tr>
                    <td><label>Password:</label></td>
                    <td><input class="form-control" id="pass" type="text" value=" <?php echo $pass; ?>" name="user_password1" placeholder="Must be at least 4 characters in uppercase, lowercase, number, symbol">
                    </td>
                </tr>
                <tr>
                    <td><label>Confirm Password:</label></td>
                    <td><input class="form-control" id="pass1" type="password" value="<?php echo $pass; ?>" name="user_password1"></td>
                </tr>
                <tr>
                    <td><label>Email:</label></td>
                    <td><input class="form-control" id="email" type="email" value="<?php echo $email; ?>" name="user_email"></td>
                </tr>
                
                <tr>
                    <td><label>Permission:</label></td>
                    <td><select name="user_per" id="per">
                            <option value="<?php echo $per; ?>"><?php echo $per; ?></option>
                            <option value="Admin">Admin</option>
                            <option value="User">User</option>
                        </select></td>
                </tr>
                <tr>
                    <td>Uplode Image:</td>
                    <td><img class="w-30 h-30 my-2" src="../Uplode/<?php echo $img; ?>"  height="230px">
                        <label id="format"><input class="form-control" type="file" name="user_uplode">
                            The allowed formats here are (jpg,png,jpeg)</label></td>
                </tr>
                <tr>
                    <td><input type="text" hidden name="myid" value = "<?php echo $id; ?>"></td>
                    <td>
                        <input class="btn btn-success" type="submit" value="Update User" name="save_edit">
                        <a href="./users.php" class="btn btn-danger">Cancel</a>
                    </td>
                </tr>
            </table>
        </div>
    </form>
</main>
<!-- end main  -->
<?php
require_once('footer.php');
?>