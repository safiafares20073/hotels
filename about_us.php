<?php
require_once('header.php');
?>
  <section class="container mt-5">
        <h2 class="text-center mb-4">About Us</h2>
       <?php
       require_once('config.php');
       $sql="select * from about_us order by about_id desc";
       $result= mysqli_query($conn,$sql);
       if(!$result){
        die("selected error");
       }
       $row = mysqli_fetch_assoc($result);
       $text = $row['about_text'];
       ?>
       <p style='text-align:center; font-size: 30px; font-family:fantsy; ' ><?php echo $row['about_text'] ?></p>

    </section>
    <?php
require_once('footer.php');
?>