<?php
require('../config.php');
$hotel_id=$_GET['val']; 
$sql="delete from hotel where hotel_id = $hotel_id";
$exe=mysqli_query($conn,$sql);
if(!$exe)
{
    echo "error" . mysqli_error($conn);
}
header("location:hotel.php");
mysqli_close($conn);
?>