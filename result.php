
<?php
require_once('header.php');
require_once('config.php');
?>

<link rel="stylesheet" href="indexcss.css">

<div class="container">
    <div class="welcome-section text-center">
        <h1>Welcome to Our Hotel Booking Website!</h1>
        <p>Discover the best hotel deals and book with ease. Enjoy a comfortable stay at the best prices!</p>
    </div>

    <!-- قائمة أفقية تحت الترحيب -->
    <div class="row justify-content-center mt-3">
        <div class="col-md-12">
            <div class="d-flex flex-wrap justify-content-center">
                <?php require_once('list.php'); ?>
            </div>
        </div>
    </div>

    <!-- مربع البحث -->
    <div class="row justify-content-center mt-3">
        <div class="col-md-6">
            <?php require_once('search.php'); ?>
        </div>
    </div>

    <h2 class="text-center" style="color: hsl(309, 71%, 37%); font-family: 'Georgia', serif;">🏨 Available Hotels</h2>
    <p class="text-center text-muted" style="font-family: 'Arial', sans-serif;">Choose from a variety of hotels that suit your needs and budget.</p>
    
    <div class="row">
        <?php
        require_once('config.php');
        $v = $_GET['find'];
        $sql = "select * from hotel where hotel_name like '%$v%' order by hotel_id desc";
        $exe = mysqli_query($conn, $sql);
        
        if (!$exe) {
            echo "<p class='text-danger'>Error loading data: " . mysqli_error($conn) . "</p>";
        }

        while ($row = mysqli_fetch_assoc($exe)) {
            $id = $row['hotel_id'];
            $name = $row['hotel_name'];
            $location = $row['hotel_location'];
            $price = $row['reserv_price'];
            $img = $row['hotel_img'];
            echo "
            <div class='col-md-6'>
                <div class='hotel-card shadow-sm p-3 mb-4 bg-white rounded'>
                    <div class='row'>
                        <div class='col-md-6'>
                            <img src='./dashboard/hotel_upload/$img' alt='$name' class='img-fluid rounded' style='height: 200px; width: 100%; object-fit: cover;'>
                        </div>
                        <div class='col-md-6'>
                            <h3>$name</h3>
                            <p><strong>Location:</strong> $location</p>
                            <p><strong>Price:</strong> \$$price per night</p>
                            <a href='reserve.php?hotel_id=$id' class='btn btn-primary'>Book Now</a>
                        </div>
                    </div>
                </div>
            </div>";
        }
        mysqli_close($conn);
        ?>
    </div>
</div>

<!-- إضافة CSS لتغيير لون زر البحث -->
<style>
    .btn-purple {
        background-color: #6a0dad; /* لون أرجواني */
        border-color: #6a0dad;
    }

    .btn-purple:hover {
        background-color: #5b0b8e; /* تدرج أغمق عند التمرير */
        border-color: #5b0b8e;
    }
</style>

<!-- تحسين قائمة العناوين -->
<
<?php require_once('footer.php'); ?>
