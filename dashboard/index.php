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

    <style>
        .aside a:active,
        .aside a:hover{
            background-color: rgba(255, 255, 255, .3);
        }
    </style>
  
</head>
<body>
   

    <div class="bg-primary py-2">
        <div class="d-flex justify-content-between align-content-center">
            <button class="btn btn-secondary ms-2" data-bs-toggle="offcanvas" data-bs-target="#asideMenu">Menu</button>
            <span>
                <span class="text-light lead">
                 <?= $username = (explode(' ', $user_detail['fullname'])[0]) ?? ''; ?>
                </span>
                <button class="btn border border-1 border-light me-2 rounded">
                    <i class="fa fa-user text-light fw-bold"></i>
                </button>
            </span>
        </div>
    </div>
    <div class="row">
        <div class="d-none d-lg-block col-2 aside bg-primary p-2" style="position: sticky; min-height: 100vh; align-self: flex-start; top: 0;" id="asideMenu">
            <div class="text-light py-3 text-center bg-dark w-100">
                Dashboard
            </div>
            <div class="d-flex flex-column">
                <ul class="list-unstyled aside">
                    <li class="mb-2">
                        <a href="http://localhost/graceland/dashboard/overview" class="text-decoration-none text-light p-3 rounded d-block">
                        <i class="fa fa-home"></i>    
                        Home</a></li>
                    <li class="mb-2">
                        <a href="http://localhost/graceland/dashboard/courses" class="text-decoration-none text-light p-3 rounded d-block">
                        <i class="fa fa-cube"></i>    
                        Courses</a></li>
                    <li class="mb-2">
                        <a href="http://localhost/graceland/dashboard/report" class="text-decoration-none text-light p-3 rounded d-block">
                        <i class="fa fa-bullhorn"></i>    
                        Report</a></li>
                    <li class="mb-2">
                        <a href="http://localhost/graceland/dashboard/library" class="text-decoration-none text-light p-3 rounded d-block">
                        <i class="fa fa-book-open"></i>    
                        Library</a></li>
                    <li class="mb-2">
                        <a href="http://localhost/graceland/dashboard/setting" class="text-decoration-none text-light p-3 rounded d-block">
                        <i class="fa fa-cog"></i>    
                        Settings</a></li>
                    <li class="mb-2">
                        <a href="http://localhost/graceland/dashboard/logout" class="text-decoration-none text-light p-3 rounded d-block">
                        <i class="fa fa-sign-out"></i>    
                        Logout</a></li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-10 panel bg-light py-4">
            <!-- @begining page contents -->
            
            <?php

             $url_path = filter_var(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), FILTER_SANITIZE_URL) ?? '';

             if(!empty($url_path))
                {
                    $path_segment = explode('/', $url_path);

                    // print_r($path_segment);

                    $resource = $path_segment[3] ?? 'overview';

                    // switch($resource)
                    // {
                    //     case "overview":
                    //         // do something...
                    //         break;
                    //     case "setting": 
                    //         // do another thing;
                    //         break;
                    //     case "library":
                    //         // do other thing...
                    //         break;
                    // }

                    match(true)
                    {
                        $resource === "overview" => include_once(__DIR__ . "/page-includes/overview.inc.php"),
                        $resource === "courses" => include_once(__DIR__ . "/page-includes/courses.inc.php"),
                        $resource === "report" => include_once(__DIR__ . "/page-includes/reports.inc.php"),
                        $resource === "library" => include_once(__DIR__ . "/page-includes/library.inc.php"),
                        $resource === "setting" => include_once(__DIR__ . "/page-includes/setting.inc.php"),
                        $resource === "logout" => include_once(__DIR__ . "/../account/logout.php")

                    };

                }




            
            
            
            ?>

             <!-- @end of contents -->
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/js/all.min.js"></script>
</body>
</html>