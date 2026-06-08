<form  method="GET">
    <input style="margin-bottom:10px;" name="find" placeholder="Write here to search for a hotel" class="form-control" type="text">
    <input type="submit" name="sub_find" class="bg-info" value="Search">
</form>
<?php
if(isset($_GET['sub_find'])){
    
    $f=$_GET['find'];
    header("location:result.php?find=$f");
}

