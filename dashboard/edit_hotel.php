<?php
require_once('header.php');
require_once('nav.php');
?>
<!-- main change -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Edit hotel</h2>
    <hr>
    <?php
        if(isset($_GET['val'])){
        $hotel_id = $_GET['val'];
        require_once('../config.php');
        $sql = "select * from hotel where hotel_id = $hotel_id";
        $exe = mysqli_query($conn, $sql);
        if (!$exe) {
        die("Selected Erorr" . mysqli_error($conn));
        }
        $row = mysqli_fetch_assoc($exe);
    if(isset($_POST['edit_hotel']))
    {
        if (isset($_FILES['hotel_uplode']) && !empty($_FILES['hotel_uplode']['tmp_name'])) {
            $folder ="./hotel_uplode/";
            $img = $_FILES['hotel_uplode']['name'];
            $tmp = $_FILES['hotel_uplode']['tmp_name'];
            $name = $_POST['hotel_name'];
            $price = $_POST['reserv_price'];
            $location = $_POST['hotel_location'];
            $sql = "UPDATE `hotel` SET `hotel_name` = '$name', `reserv_price` = '$price', 
                 `hotel_location` = '$location' , `hotel_img` = '$img' WHERE `hotel`.`hotel_id` = $hotel_id";
            $exe = mysqli_query($conn,$sql);
            if(!$exe){
                echo "U Error" . mysqli_error($conn);
            }
            else{
                move_uploaded_file($tmp,$folder.$img);
                header('location:hotel.php');
            }    
        }
            else {
                $name = $_POST['hotel_name'];
                $price = $_POST['reserv_price'];
                $location = $_POST['hotel_location'];
                $sql = "UPDATE `hotel` SET `hotel_name` = '$name', `reserv_price` = '$price', 
                 `hotel_location` = '$location' WHERE `hotel`.`hotel_id` = $hotel_id";
                $exe = mysqli_query($conn,$sql);
                if(!$exe){
                    echo "Update Error" . mysqli_error($conn);
                }
                else {
                    header('location:hotel.php');
                }
            }
    }}
    mysqli_close($conn);
    ?>
    <form name="hotel" id="add_hotel" action="" method="POST" enctype="multipart/form-data">
        <div class="table-responsive">
            <table class="table">
                <tr>
                    <td><label class="form-label">hotel name:</label></td>
                    <td><input class="form-control" id="name" type="text" 
                    name="hotel_name" value="<?php echo $row['hotel_name']; ?>"></td>
                </tr>
                <tr>
                    <td><label>hotel price:</label></td>
                    <td><input class="form-control" id="date" type="number"
                    name="reserv_price" value="<?php echo $row['reserv_price']; ?>"></td>
                </tr>
                
                <tr>
                    <td><label>hotel location:</label></td>
                    <td id="ff">
                        <input type="text" class="form-control" value="<?php echo $row['hotel_location'];  ?>" onclick="noned();">
                    </td>
                    <td id="f">
                        <select name="hotel_location" id="type">
                        <option value="<?php echo $row['hotel_location'];  ?>"></option>
                        <option value="osaka">osaka</option>
                                            <option value="saitama">saitama</option>
                                            <option value="tokyo">tokyo</option>
                                            <option value="busan">busan</option>
                                            <option value="seoul">seoul</option>
                        </select></td>
                </tr>
                <tr>
                    <td>Uplode hotel Image:</td>
                    <td><img class="w-50 h-50 my-2" src="./hotel_uplode/<?php echo $row['hotel_img']; ?>"  height="230px">
                        <label id="format"><input class="form-control" type="file" name="hotel_uplode">
                        The allowed formats here are (jpg,png,svg)</label></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                    <input class="btn btn-success" type="submit" value="Update" name="edit_news">
                    <a href="./hotel.php" class="btn btn-danger">Cancel</a>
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