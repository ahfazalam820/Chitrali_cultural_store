<?php
session_start();
ob_start();
require_once './connection.php';
//require_once './function/functions.php';


if (isset($_SESSION["employee_email"]) && isset($_SESSION["employee_password"])) {
    header("location:placeOrder.php");
}
?>

<?php

function getIPAddress() {
    //whether ip is from the share internet  
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    //whether ip is from the proxy  
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
//whether ip is from the remote address  
    else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
?>  

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" type="text/css" href="assets/lib/bootstrap/css/bootstrap.min.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/font-awesome/css/font-awesome.min.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/owl.carousel/owl.carousel.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/jquery-ui/jquery-ui.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/animate.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/global.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/responsive.css" />
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
        <title>Edo - Checkout</title>
    </head>
    <body>
        <!-- header -->
        <header id="header">
            <!-- Top bar -->
            <div class="top-bar">
                <div class="container">
                    <div class="row">
                        <ul class="top-bar-link top-bar-link-left">
                            <li><i class="fa fa-phone"></i> Call us: 090 456 7823</li>
                            <li><i class="fa fa-exchange"></i> 30 Days Exchange Policy</li>
                        </ul>
                        <ul class="top-bar-link top-bar-link-right dot">
                            <li><a href="my_account.php">My Account</a></li>
                            <li><a href="cart.php">My Add Products</a></li>
                            <li><a href="checkout.php">Login</a></li>
                            <?php
                            if (isset($_SESSION["admin_email"]) && isset($_SESSION["admin_password"])) {
                                ?>
                                <li><a href="user_logout.php">LogOut</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>

        </header>
        <!-- ./header -->
        <div class="container">
            <div class="row">
                <div class="block block-breadcrumbs">
                    <ul>
                        <li class="home">
                            <a href="index.php"><i class="fa fa-home"></i></a>
                            <span></span>
                        </li>
                        <a href="cart.php">                       
                            <li>Cart</li>
                        </a>

                        <li class="home">

                            <span></span>
                        </li>

                        <li>Check out</li>
                    </ul>
                </div>
                <div class="main-page">
                    <h1 class="page-title">Login Here.</h1>
                    <div class="page-content checkout-page">

                        <div class="box-border">
                            <div class="row">
                                <div class="col-sm-10">


                                    <?php
                                    if (isset($_POST["login"])) {


                                        $email = $_POST['email'];
                                        $password = $_POST['password'];

                                        $query = "select * from employees where email = '$email' and password = '$password'";
                                        $exe = mysqli_query($link, $query);
                                        $check_customer = mysqli_num_rows($exe);

                                        // For Checking Records Inside Cart start
                                        $get_ip = getIPAddress();
                                        $select_cart_data = "select * from cart where ip_address = '$get_ip'";
                                        $run_cart = mysqli_query($link, $select_cart_data);
                                        $check_cart = mysqli_num_rows($run_cart);
                                        // For Checking Records Inside Cart End



                                        if ($check_customer == 0) {
                                            echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                                <strong>Dear User !</strong> Invalid User Email Or Password.
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                                    </div>';
                                        } elseif ($check_customer == 1 && $check_cart == 0) {
                                            $_SESSION["employee_email"] = $email;
                                            $_SESSION["employee_password"] = $password;
                                            header("location:index.php");
                                        } else {

                                            $_SESSION["employee_email"] = $email;
                                            $_SESSION["employee_password"] = $password;

                                            // Code For Customer id Start
                                            $fetch_customer = mysqli_fetch_array($exe);
                                            echo $customer_id = $fetch_customer["id"];
                                            // Code For Customer id End

                                                 header("location:payment_on_delivery.php?customer_id=$customer_id");

                                            //header("location:placeOrder.php?customer_id=$customer_id"); // this is it
                                        }



//                                        if (mysqli_num_rows($exe) > 0) {
//                                                    
//                                                if($check_cart == 0){
//                                                    header("location:")
//                                                }
//                                                
//                                            $_SESSION["employee_email"] = $email;
//                                            $_SESSION["employee_password"] = $password;
//                                            header("location:placeOrder.php");
//                                        } else {
//                                            echo '<div class="alert alert-danger alert-dismissible" role="alert">
//                                                <strong>Dear User !</strong> Invalid User Email Or Password.
//                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
//                                                  <span aria-hidden="true">&times;</span>
//                                                </button>
//                                                    </div>';
//                                        }
                                    }
                                    ?>

                                    <form method="post" action="checkout.php">
                                        <h4>Login</h4>
                                        <p>Already registered? Please log in below: <a href="Login_registration.php">Register</a></p>
                                        <label>Email address</label>
                                        <input type="text" name="email">
                                        <label>Password</label>
                                        <input type="password" name="password">
                                        <button class="button" name="login">Login</button>
                                        <a href="Login_registration.php">Register Here</a>
                                    </form>
                                </div>

                            </div>
                        </div>



                    </div>
                </div>
            </div>

        </div>
      
        <a href="#" class="scroll_top" title="Scroll to Top" style="display: inline;">Scroll</a>
        <script type="text/javascript" src="assets/lib/jquery/jquery-1.11.2.min.js"></script>
        <script type="text/javascript" src="assets/lib/bootstrap/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="assets/lib/jquery.bxslider/jquery.bxslider.min.js"></script>
        <script type="text/javascript" src="assets/lib/owl.carousel/owl.carousel.min.js"></script>
        <script type="text/javascript" src="assets/lib/jquery-ui/jquery-ui.min.js"></script>
        <!-- COUNTDOWN -->
        <script type="text/javascript" src="assets/lib/countdown/jquery.plugin.js"></script>
        <script type="text/javascript" src="assets/lib/countdown/jquery.countdown.js"></script>
        <!-- ./COUNTDOWN -->
        <script type="text/javascript" src="assets/js/jquery.actual.min.js"></script>
        <script type="text/javascript" src="assets/js/script.js"></script>
    </body>

    <!-- Mirrored from html.kutethemes.com/edo/html/checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Mar 2022 10:15:49 GMT -->
</html>