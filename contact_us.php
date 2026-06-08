<?php
require_once('header.php');

?>
        
        <div style="margin-top:20px;margin-bottom:20px;" class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <h3>Contact Us</h3>
                <p> If you have any questions or inquiries, feel free to reach out to us through the form below or the contact details provided.</p>
                <form id="contact" action="" method="post">
                <div class="row">
                    <div class="col-md-12">
                        <input placeholder=" Your Name" name="name_sender" id="name_s" class="form-control" type="text" >
                    </div>
                </div>
                <div style="margin-top:20px;margin-bottom:20px;" class="row">
                    <div class="col-md-12">
                        <input placeholder=" Your Email" name="email_sender" id="email_s" class="form-control" type="email" onchange=>
                    </div>
                </div>
                <div style="margin-top:20px;margin-bottom:20px;" class="row">
                    <div class="col-md-12">
                        <textarea name="message" rows="10" class="form-control" id="mess_s" ></textarea>
                    </div>
                </div>
                <div style="margin-top:20px;margin-bottom:20px;" class="row">
                    <div class="col-md-12">
                        <input type="submit" value="Send" class="btn btn-success" id="send_c" name="send">
                    </div>
                </div>
                </form>
                <?php
                if(isset($_POST['send'])){
                    require_once('config.php');
                    $name=$_POST['name_sender'];
                    $email=$_POST['email_sender'];
                    $text=$_POST['message'];
                    $n_text=str_replace("'","\'","$text");
                    $sql="insert into contact_us(cont_user_name,cont_user_email,cont_user_text)
                    values('$name','$email','$n_text')";
                    $exe=mysqli_query($conn,$sql);
                    if(!$exe)
                    {
                        echo 'insert error';
                    }
                    mysqli_close($conn);
                }
                ?>
            </div>
            <div class="col-md-3"></div>
        </div>
<?php
require_once('footer.php');
?>