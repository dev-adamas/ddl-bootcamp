<?php
require_once __DIR__ . "/../config/db_driver.php";

if(!isset($_SESSION['id']))
    {
        echo "<script>window.location = '../account/login.php';</script>";
       
    }

$redir_id = isset($_GET['uuid']) && isset($_SESSION['is_admin']) ? filter_var($_GET['uuid'], FILTER_VALIDATE_INT) : $_SESSION['id'];

$uid = isset($_SESSION['id']) ? filter_var($_SESSION['id'], FILTER_VALIDATE_INT) : '';


$stmt = $connect->prepare("SELECT * FROM users WHERE id = :uuid");

$stmt->bindParam(":uuid", $redir_id);

$stmt->execute();

if($stmt->rowCount() > 0)
    {
        $user_detail = $stmt->fetch(PDO::FETCH_ASSOC);
    }




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | DDL BootCamp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">
</head>
<body>
    <!-- <h1>
        Welcome back! <?= $user_detail['fullname'] ?? 'User'; ?>!
     </h1> -->

    <div class="">

    </div>
    <div class="row">
        <div class="col-2 aside bg-primary p-2" style="position: sticky; min-height: 100vh; align-self: flex-start;">
            <div class="text-light py-3 text-center bg-dark w-100">
                Dashboard
            </div>
        </div>
        <div class="col-10 panel bg-danger text-light">hi</div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/js/all.min.js"></script>
</body>
</html>