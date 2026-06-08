<?php
require_once('header.php');
require_once('nav.php');
require_once('../config.php'); // تأكد من تضمين الاتصال بقاعدة البيانات
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Add Hotel</h2>
    <hr>
    <div class="row">
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-12">
                    <form name="hotel" id="add_hotel" action="#" method="POST" enctype="multipart/form-data">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <td><label class="form-label">Hotel Name:</label></td>
                                    <td><input class="form-control" id="name" type="text" name="hotel_name" required></td>
                                </tr>
                                <tr>
                                    <td><label>Hotel Price:</label></td>
                                    <td><input class="form-control" id="price" type="number" step="10" name="reserv_price" required></td>
                                </tr>
                                <tr>
                                    <td><label>Hotel Location:</label></td>
                                    <td>
                                        <select class="form-control" name="hotel_location" id="location" required>
                                            <option value="">Choose the location of the hotel</option>
                                            <option value="osaka">Osaka</option>
                                            <option value="saitama">Saitama</option>
                                            <option value="tokyo">Tokyo</option>
                                            <option value="busan">Busan</option>
                                            <option value="seoul">Seoul</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Upload Hotel Image:</td>
                                    <td>
                                        <input class="form-control" type="file" name="hotel_uplode" required>
                                        <small class="text-muted">Allowed formats: jpg, png</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <input class="btn btn-success" type="submit" value="Add" name="add_hotel">
                                        <a href="./hotel.php" class="btn btn-danger">Cancel</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </form>

                    <?php
                    if (isset($_POST['add_hotel'])) {
                        $name = mysqli_real_escape_string($conn, $_POST['hotel_name']);
                        $price = mysqli_real_escape_string($conn, $_POST['reserv_price']);
                        $location = mysqli_real_escape_string($conn, $_POST['hotel_location']);

                        $folder = "./hotel_uplode/"; // تأكد أن هذا المجلد موجود ولديه أذونات الكتابة
                        $img = $_FILES['hotel_uplode']['name'];
                        $tmp = $_FILES['hotel_uplode']['tmp_name'];
                        $imgType = strtolower(pathinfo($img, PATHINFO_EXTENSION));
                        $allowedTypes = ['jpg', 'jpeg', 'png'];

                        // التحقق من نوع الملف
                        if (!in_array($imgType, $allowedTypes)) {
                            echo "<div class='alert alert-danger'>Invalid file format. Only JPG and PNG are allowed.</div>";
                        } else {
                            $newFileName = uniqid() . "." . $imgType; // اسم جديد فريد للصورة
                            if (move_uploaded_file($tmp, $folder . $newFileName)) {
                                $sql = "INSERT INTO hotel (hotel_name, reserv_price, hotel_location, hotel_img) 
                                        VALUES ('$name', '$price', '$location', '$newFileName')";
                                $exe = mysqli_query($conn, $sql);

                                if ($exe) {
                                    echo "<div class='alert alert-success'>Hotel added successfully!</div>";
                                } else {
                                    echo "<div class='alert alert-danger'>Insert Error: " . mysqli_error($conn) . "</div>";
                                }
                            } else {
                                echo "<div class='alert alert-danger'>Error uploading the file.</div>";
                            }
                        }
                        mysqli_close($conn);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
require_once('footer.php');
?>
