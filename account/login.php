<?php
ini_set('display_errors', 1);

require_once __DIR__ . "/../config/db_driver.php";

// CRUD operation:
// C = create [INSERT] = creates a new row/store data;
// R = retreive [SELECT] = fetch data from records;
// U = update [UPDATE] = modify previous stored data;
// D = delete [DELETE] = remove a row/delete a record;

// Login-Flow
// validation/sanitsation of claims:
// - ensures data intergrity;

// authentication:
// - identity proof;

// authorization:
// - User role and privilleges;

if($_SERVER['REQUEST_METHOD'] === "POST" &&  isset($_POST['submit']))
    {
        $email = isset($_POST['email']) ? trim($_POST['email']): '';
        $password = isset($_POST['password']) ? trim($_POST['password']): '';

        if(!empty($email) && !empty($password))
            {
                $stmt = $connect->prepare("SELECT * FROM users WHERE email = :email");

                $stmt->bindParam(":email", $email);

                $stmt->execute();

                if($stmt->rowCount() > 0)
                    {
                        $data = $stmt->fetch(PDO::FETCH_ASSOC);
                        $stored_passwd = $data['password'];

                        if(password_verify($password, $stored_passwd))
                            {
                                // set user session:
                                $_SESSION['id'] = $data['id'];

                                // Authorisation
                                $role = $data['role'];

                                switch($role)
                                {
                                    case 'USER':

                                        echo "<script>window.location = '../dashboard';</script>";
                                        exit;
                                    break;

                                    case 'ADMIN':
                                        $_SESSION['is_admin'] = true;
                                         echo "<script>window.location = '../admin';</script>";
                                        exit;
                                    break;
                                }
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
<p class="text-center lead fw-normal">Signin To Access Account</p>
<form action="" method="post" class="p-2 px-3 bg-light shadow border border-1 border-primary bg-opacity-25 rounded col-11 col-md-4 m-auto">
    <div class="form-wrapper">
     
        <div class="mb-3">
            <label for="email" class="lead">Enter Email</label>
            <input type="email" class="form-control shadow-none" name="email" id="email">
        </div>
        <div class="mb-3">
            <label for="password" class="lead d-flex justify-content-between">Enter Password <a href="" class="text-decoration-none">Forgotten password?</a></label>
            <input type="password" class="form-control shadow-none" name="password" id="password">
        </div>
        
        <div class="mb-3">
           
            <input type="submit" class="form-control shadow-none btn btn-dark py-2" name="submit" value="Login">
        </div>
        <p class="mb-3">
            Not A Member? <a href="./signup.php" class="text-decoration-none">Create New Account</a>
        </p>
    </div>
</form>


</div>






<?php

include_once __DIR__."/../includes/footer.inc.php";

?>