<?php
require_once('config.php');
require_once('header.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// التحقق من أن hotel_id تم إرساله بشكل صحيح
if(isset($_GET['hotel_id']) && ctype_digit($_GET['hotel_id'])) {
    $hotel_id = intval($_GET['hotel_id']);

    // استخدام prepared statement لجلب بيانات الفندق
    $stmt = $conn->prepare("SELECT * FROM hotel WHERE hotel_id = ?");
    $stmt->bind_param("i", $hotel_id);  // ربط المعامل hotel_id
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $hotel = $result->fetch_assoc();
    } else {
        die("<p class='text-danger'>Error: No hotel found with ID $hotel_id</p>");
    }

    $stmt->close();
} else {
    die("<p class='text-danger'>Error: Invalid hotel ID!</p>");
}

// معالجة بيانات الحجز عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_now'])) {
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];

    // استخدام prepared statement لإدخال الحجز
    $insert_stmt = $conn->prepare("INSERT INTO reservations (hotel_id, customer_name, email, checkin_date, checkout_date)
                                  VALUES (?, ?, ?, ?, ?)");
    $insert_stmt->bind_param("issss", $hotel_id, $customer_name, $email, $checkin_date, $checkout_date);

    if ($insert_stmt->execute()) {
        echo "<p class='text-success'>Booking successful! We will contact you soon.</p>";
    } else {
        echo "<p class='text-danger'>Error booking: " . $insert_stmt->error . "</p>";
    }

    $insert_stmt->close();
}

mysqli_close($conn);
?>

<div class="container">
    <h2 class="text-center mt-4">Book Your Stay at <?php echo htmlspecialchars($hotel['hotel_name']); ?></h2>

    <div class="row mt-4">
        <div class="col-md-6">
            <img src="./dashboard/hotel_upload/<?php echo htmlspecialchars($hotel['hotel_img']); ?>" 
                 alt="<?php echo htmlspecialchars($hotel['hotel_name']); ?>" 
                 class="img-fluid rounded" 
                 style="height: 300px; width: 100%; object-fit: cover;">
        </div>
        <div class="col-md-6">
            <h3><?php echo htmlspecialchars($hotel['hotel_name']); ?></h3>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($hotel['hotel_location']); ?></p>
            <p><strong>Price:</strong> $<?php echo htmlspecialchars($hotel['reserv_price']); ?> per night</p>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name:</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Check-in Date:</label>
                    <input type="date" name="checkin_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Check-out Date:</label>
                    <input type="date" name="checkout_date" class="form-control" required>
                </div>
                <button type="submit" name="book_now" class="btn btn-primary">Confirm Booking</button>
            </form>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
