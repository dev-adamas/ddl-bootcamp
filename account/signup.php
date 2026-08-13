<?php
// enabled error display for debugging purposes
ini_set('display_errors', 1);
// include the database driver for database operations
require_once  __DIR__ . "/../config/db_driver.php";

$referral = isset($_REQUEST['ref']) ? filter_var($_REQUEST['ref'], FILTER_SANITIZE_STRING) : 'N/A';

if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['submit']))
    {
        $full_name = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
        $email_addr = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password  =  isset($_POST['password']) ? trim($_POST['password']) : '';

        if(!empty($full_name) && !empty($email_addr) && !empty($password))
            {

        # check for existing email address:
            
                $stmt = $connect->prepare("SELECT email FROM users WHERE email = :email");

                $cmd = $stmt->bindParam(":email", $email_addr);

                $stmt->execute();

                if($stmt->rowCount() > 0)
                    {
                        $message = "Email Already in Use!";
                    }
                    else{

                    // create account for current user:

                        $stmt = $connect->prepare("INSERT INTO users SET fullname = :fullname, email = :email, `password` = :password, otp_code = :code");

                        $encrypted_password = password_hash($password, PASSWORD_BCRYPT);

                        $otp = mt_rand(100000, 999999);

                        $stmt->bindParam(":fullname", $full_name);
                        $stmt->bindParam(":email", $email_addr);
                        $stmt->bindParam(":password", $encrypted_password);
                        $stmt->bindParam(":code", $otp);

                        $stmt->execute();

                        $message = "<p class='alert alert-success'>Account creation Successful!</p>";

                        $_SESSION['sess_user'] = $email_addr;

                    


                        $red_otp = true;
                     
                    }
            }else{
                $message = "<p class='alert alert-danger'>Fill All Required Fields!</p>";
            }
    }



include_once __DIR__."/../includes/header.inc.php";
?>


<div class="align-content-center p-2 py-5" style="min-height: 100vh;">
<p class="text-center fw-bold fs-1 pt-5">
    <strong class="text-info">DDL<span class="text-warning">&lt;/&gt;</span>BootCamp</strong>

</p>
<p class="text-center lead fw-normal">One Account, For All Our Service Offer</p>
<form action="" method="post" class="p-2 bg-light shadow border border-1 border-primary bg-opacity-25 px-3 rounded col-11 col-md-4 m-auto">
    <?= $message ?? ''; ?>
    <div class="form-wrapper">
        <div class="mb-3">
            <label for="fullname" class="lead">Enter Fullname</label>
            <input type="text" class="form-control shadow-none" name="fullname" id="fullname">
        </div>
        <div class="mb-3">
            <label for="email" class="lead">Enter Email</label>
            <input type="email" class="form-control shadow-none" name="email" id="email">
        </div>
        <div class="mb-3">
            <label for="password" class="lead">Enter Password</label>
            <input type="password" class="form-control shadow-none" name="password" id="password">
        </div>
        <div class="mb-3">
           by submitting this form, you consent to our service <a href="">Terms</a>
           and <a href="">Privacy</a> policy
        </div>
        <div class="mb-3">
           
            <input type="submit" class="form-control shadow-none btn btn-dark py-2" name="submit" value="Create Account" id="submit">
        </div>
        <p class="mb-3">
            Already have account? <a href="./login.php" class="text-decoration-none">Login</a>
        </p>

    </div>
</form>


</div>





<?php

include_once __DIR__."/../includes/footer.inc.php";

if($red_otp ?? false)
    {

require_once __DIR__."/../mail/email-verify-otp.php";

         if(sendVerificationEmail($email_addr, $otp, $full_name))
            {
                 echo "<script>
                        document.querySelector('#submit').disabled = true;
                       
                        setTimeout(()=>{
                         window.location = './otp-page.php';
                        }, 3000);
                        </script>";
                exit();
            }else{
                $message =  "<p class='alert alert-danger'>Failed to send OTP. Please try again later.</p>";
            }
    }
?>