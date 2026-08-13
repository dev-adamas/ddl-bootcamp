<?php
require_once __DIR__ . "/../config/db_driver.php";

if(!isset($_SESSION['sess_user']))
    {
        http_response_code(404);
        die("Invalid Authentication Session");
        exit;
    }



    if(isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] === "POST")
        {
      $user_email = $_SESSION['sess_user'];

      $stmt = $connect->prepare("SELECT id, email, otp_code FROM users WHERE email = :email");

      $stmt->bindParam(":email", $user_email);

      $stmt->execute();

      if($stmt->rowCount() > 0)
        {
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            $stored_otp = $data['otp_code'];

            $otp_claim = isset($_POST['otp']) ? filter_var($_POST['otp'], FILTER_VALIDATE_INT) : '';

            if(!empty($otp_claim) && ($otp_claim === $stored_otp))
                {
                    $status = true;

                    $stmt = $connect->prepare("UPDATE users SET isVerified = :status WHERE email = :email");
                    $stmt->bindParam(":status", $status);
                    $stmt->bindParam(":email", $user_email);

                    if($stmt->execute() && ($stmt->rowCount() > 0))
                        {
                            unset($_SESSION['sess_user']);

                            $message = "<p class='alert alert-success fs-5'>Account Verification Successful! <br>
                            if not redirected within 5seconds. click <a href='./login.php'>Here</a>
                            </p>";
                            echo "<script>
                              window.location = './login.php';
                            </script>";
                        }
                }
        }
        }

include_once __DIR__."/../includes/header.inc.php";
?>

<div class="align-content-center p-2 py-5" style="min-height: 100vh;">
<p class="text-center fw-bold fs-1 pt-5">
    <strong class="text-info">DDL<span class="text-warning">&lt;/&gt;</span>BootCamp</strong>

</p>
<p class="text-center lead fw-normal">A 6 digit OTP code was sent to <?= $user_email ?? ''; ?>. <br> if you initiated this action check your mail inbox.</p>
<form action="" method="post" id="form" class="p-2 px-3 bg-light shadow border border-1 border-primary bg-opacity-25 rounded col-11 col-md-4 m-auto">
    <div class="form-wrapper">
     
        <div class="mb-3">
            <label for="otp" class="lead">Enter OTP</label>
            <input type="" class="form-control shadow-none" name="otp" id="otp">
        </div>
     
        
        <div class="mb-3">
           
            <input type="submit" class="form-control shadow-none btn btn-dark py-2" name="submit" value="Verify">
        </div>
       
    </div>
</form>


</div>






<?php

include_once __DIR__."/../includes/footer.inc.php";

?>