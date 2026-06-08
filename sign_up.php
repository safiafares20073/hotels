<?php
require_once('header.php');

$E_user_name = "";
$E_password1 = "";
$E_email = "";

if (isset($_POST['ok'])) {
    require_once('config.php');
    $name = $_POST['user_name'];
    $password1 = $_POST['user_password1'];
    $email = $_POST['user_email'];
    $type = "user";
    
    // Password validation
    $uppercase = preg_match('@[A-Z]@', $password1);
    $lowercase = preg_match('@[a-z]@', $password1);
    $number = preg_match('@[0-9]@', $password1);
    $specialChars = preg_match('@[^\w]@', $password1);
    
    if (empty($name) || !ctype_alpha(str_replace(' ', '', $name))) {
        $E_user_name = "Enter a valid name using only alphabet characters.";
    } elseif (empty($password1) || !$uppercase || !$lowercase || !$number || !$specialChars || strlen($password1) < 6) {
        $E_password1 = "Password must be at least 6 characters long and include at least one uppercase letter, one number, and one special character.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $E_email = "Enter a valid email address.";
    } else {
        $password1 = md5($password1);
        
        if (!empty($_FILES['user_uplode']['tmp_name'])) {
            $folder = "./Upload/";
            $img = $_FILES['user_uplode']['name'];
            $tmp = $_FILES['user_uplode']['tmp_name'];
            move_uploaded_file($tmp, $folder . $img);
        } else {
            $img = "default.png";
        }
        
        $sql = "INSERT INTO user (user_name, user_pass, user_email, user_img, user_type) VALUES ('$name', '$password1', '$email', '$img', '$type')";
        $result = mysqli_query($conn, $sql);
        
        if (!$result) {
            echo "Insert Error: " . mysqli_error($conn);
        }
        mysqli_close($conn);
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-maroon text-white text-center">
                    <h3 style='background-color:purple'>Register</h3>
                </div>
                <div class="card-body">
                    <form action="sign_up.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">user_Name:</label>
                            <input type="text" name="user_name" class="form-control" placeholder="Enter your user name">
                            <small class="text-danger"><?php echo $E_user_name; ?></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password:</label>
                            <input type="password" name="user_password1" class="form-control" placeholder="Enter a strong password">
                            <small class="text-danger"><?php echo $E_password1; ?></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email:</label>
                            <input type="email" name="user_email" class="form-control" placeholder="Enter your email">
                            <small class="text-danger"><?php echo $E_email; ?></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">User Type:</label>
                            <select name="user_type" class="form-control">
                                <option value="User">User</option>
                                
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Image:</label>
                            <input type="file" name="user_uplode" class="form-control">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" required>
                            <label class="form-check-label">I agree to the terms and conditions</label>
                        </div>
                        <button style='background-color:purple' type="submit" name="ok" class="btn btn-maroon w-100">ok</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once('footer.php');
?>
