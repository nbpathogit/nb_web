<?php
require 'includes/init.php';

$subfolder = str_replace("/","",$_SERVER['PHP_SELF']);
$subfolder = str_replace("login.php","",$subfolder);


//replace file name it self.
$pieces = explode("/", $_SERVER['PHP_SELF']);
$subfolder = str_replace($pieces[sizeof($pieces)-1],"",$subfolder);

//echo "<br>";
//echo "---------------------------------------------------<br>";
//echo "subfolder =".$subfolder;

if (Auth::isLoggedIn() && !Env::getBool('MAINTENANCE_MODE', false)) {
    Url::redirect("/patient.php");
}

$isMaintenanceMode = Env::getBool('MAINTENANCE_MODE', false);
$maintenanceTitle = Env::get('MAINTENANCE_TITLE', 'ระบบอยู่ระหว่างปรับปรุง (Maintenance Mode)');
$maintenanceMessage = Env::get('MAINTENANCE_MESSAGE', 'ขณะนี้ระบบกำลังอยู่ในระหว่างการบำรุงรักษาและปรับปรุงระบบชั่วคราว จึงยังไม่สามารถเข้าสู่ระบบได้ในขณะนี้ ขออภัยในความไม่สะดวก');

if ($isMaintenanceMode) {
    http_response_code(503);
}

//Util::writeFile("httphost.txt", $_SERVER['HTTP_HOST']);
//echo "httphost::". $_SERVER['HTTP_HOST'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($isMaintenanceMode) {
        $error = $maintenanceMessage;
    } else {
        //    var_dump($_POST);
        //    die();

        $conn = require 'includes/db.php';
        if (User::isUserNameActive($conn, $_POST['username'])) {
            if (User::authenticate($conn, $_POST['username'], $_POST['password'])) {
                Auth::login($conn, $_POST['username'],$_POST['subfolder']);
                if (User::authenticate($conn, $_POST['username'], "changeme")){
                    Url::redirect('/user_change_password.php');
                }
                if (isset($_POST['page_name']) && $_POST['page_name'] != "") {
                    Url::redirect('/' . $_POST['page_name'] . '?id=' . $_POST['page_id']);
                } else {
                    Url::redirect('/patient.php');
                }
            } else {
                $error = "Passward is incorrect,Please try again";
                $_GET['page_name'] = $_POST['page_name'];
                $_GET['page_id'] = $_POST['page_id'];
                $_GET['subfolder'] = $_POST['subfolder'];
            }
        } else {
            $error = "Not found username or username is in active";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="th">

    <head>
        <meta charset="utf-8">
        <title><?= $isMaintenanceMode ? 'NB Patho - Maintenance Mode' : 'NB Phatho - Login' ?></title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Favicon -->
        <link href="img/favicon.ico" rel="icon">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Icon Font Stylesheet -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>
        <div class="container-xxl position-relative bg-white d-flex p-0">
            <!-- Spinner Start -->
            <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
                <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            <!-- Spinner End -->


            <!-- Sign In Start -->
            <div class="container-fluid">
                <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                    <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                        <div class="bg-nb bg-blue-a rounded p-4 p-sm-5 my-4 mx-3">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <a href="/" class="">
                                    <h3 class="text-primary"><i class="fa-solid fa-microscope"></i> NB Patho</h3>
                                </a>
                                <!-- <h3>เข้าสู่ระบบ</h3> -->
                            </div>
                            <?php if ($isMaintenanceMode) : ?>
                                <div class="text-center py-3 mb-4">
                                    <div class="mb-3">
                                        <i class="fa-solid fa-screwdriver-wrench text-warning" style="font-size: 3.5rem;"></i>
                                    </div>
                                    <span class="badge bg-warning text-dark px-3 py-2 mb-3 fs-6">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>Maintenance Mode
                                    </span>
                                    <h4 class="fw-bold text-dark mb-3"><?= htmlspecialchars($maintenanceTitle, ENT_QUOTES, 'UTF-8') ?></h4>
                                    <div class="alert alert-warning text-start mb-0" role="alert">
                                        <?= nl2br(htmlspecialchars($maintenanceMessage, ENT_QUOTES, 'UTF-8')) ?>
                                    </div>
                                </div>
                            <?php else : ?>
                                <?php if (!empty($error)) : ?>
                                    <div class="alert alert-danger" role="alert">
                                        <p><?= $error ?></p>
                                    </div>
                                <?php endif; ?>

                                <form method="post">
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="username" name="username" placeholder="username" required>
                                        <label for="username">Username</label>
                                    </div>
                                    <div class="form-floating mb-4">
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                        <label for="password">Password</label>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <!-- <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1">Check me out</label>
                                    </div>
                                    <a href="">Forgot Password</a> -->
                                    </div>
                                    <input type="hidden" id="subfolder" name="subfolder" value="<?= $subfolder; ?>">
                                    <input type="hidden" id="page_name" name="page_name" value="<?= isset($_GET['page_name'])?  $_GET['page_name']:"";   ?>">
                                    <input type="hidden" id="page_id" name="page_id" value="<?= isset($_GET['page_id'])?  $_GET['page_id']:""; ?>">
                                    <button type="submit" class="btn btn-primary py-3 w-100 mb-4">เข้าสู่ระบบ</button>
                                    <!-- <p class="text-center mb-0">Don't have an Account? <a href="">Sign Up</a></p> -->
                                </form>
                            <?php endif; ?>

                            <span style="color:blue">
                                <b>
                                สามารถร้องเรียนหรือสอบถามได้ที่ <br>
                                Email: nbpathologyplk@gmail.com <br>
                                หรือโทรศัพท์ 064-3545-283
                                </b>
                            </span>

                        </div>
                    </div>
                </div>
            </div>
            <!-- Sign In End -->
        </div>

        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Template Javascript -->
        <script src="js/main.js"></script>
    </body>

</html>