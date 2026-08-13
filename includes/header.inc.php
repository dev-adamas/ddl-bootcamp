<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ddl bootcamp</title>
    <meta name="description" content="Welcome to the ddl bootcamp!">
    <meta name="keywords" content="ddl, bootcamp, learning, programming">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css">
</head>
<body>
    <div class="header-wrapper fixed-top">
        <header class="row bg-primary">
            <div class="col-12 col-lg-9 d-flex pt-2">
                <p class="pe-3 text-light"><strong class="text-light"><?= $alert_type ?? 'Breaking'; ?>: </strong> <?= $alert_info ?? 'Welcome to our ddl bootcamp program'; ?></p>
                <a href="<?= $alert_action ?? './account/signup.php'; ?>" class="text-info">Join Now!</a>
            </div>
            <div class="col-12 col-lg-3">
                <a href="" class="btn">
                    <i class="fab fa-facebook text-light"></i>
                </a>
                <a href="" class="btn">
                    <i class="fab fa-twitter text-light"></i>
                </a>
                <a href="" class="btn">
                    <i class="fab fa-instagram text-light"></i>
                </a>
                <a href="" class="btn">
                    <i class="fab fa-youtube text-light"></i>
                </a>
            </div>
        </header>

        <!-- navbar -->
         <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="light">
            <div class="container-lg">
                <a href="./" class="navbar-brand">DDL &lt;/&gt;Bootcamp</a>

                <!-- navigations -->
                 <button class="navbar-toggler shadow-none" data-bs-toggle="offcanvas" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>

                <div class="offcanvas offcanvas-start w-75" id="menu">
                    <div class="d-flex d-lg-none px-2 py-2 justify-content-between">
                        <a href="./" class="navbar-brand">DDL&lt;/&gt;Bootcamp</a>

                        <button class="btn-close" data-bs-dismiss="offcanvas"></button>
                    </div>

                     <ul class="navbar-nav ms-lg-auto">
                     <li class="nav-item"><a href="" class="nav-link ps-3">Home</a></li>
                     <li class="nav-item"><a href="" class="nav-link ps-3">About Us</a></li>
                     <li class="nav-item"><a href="" class="nav-link ps-3">Services</a></li>
                     <li class="nav-item"><a href="" class="nav-link ps-3">Contact</a></li>
                 </ul>
                </div>
            </div>
         </nav>
    </div>