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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User login</title>
    <link rel="stylesheet" type="text/css" href="assets/lib/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="assets/lib/font-awesome/css/font-awesome.min.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
    <!-- Add other CSS files as needed -->

</head>

<body>
    <!-- header -->
    <header id="header">
        <!-- Top bar -->
        <div class="top-bar">
            <div class="container">
                <div class="row">
                    <ul class="top-bar-link top-bar-link-left">
                        <li><i class="fa fa-phone"></i> Call us: 03440199633</li>
                        <li><i class="fa fa-exchange"></i> 15 Days Exchange Policy Or Return</li>
                    </ul>
                    <ul class="top-bar-link top-bar-link-right dot">
                        <li><a class="btn btn-info" href="my_account.php">My Account</a></li>
                        <li><a class="btn btn-success" href="cart.php">My Add Products</a></li>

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

    <div class="container" style="background-color: skyblue;padding:55px">
        <div class="row">
            <div class="main-page">
                <h1 class="page-title" style="text-align: center;">Login Here</h1>
                <div class="page-content checkout-page">
                    <div class="box-border" style="width: 80%;margin:auto">
                        <div class="row">
                            <div class="col-sm-8">

                                <?php
                                if (isset($_POST["login"])) {


                                    $email = $_POST['email'];
                                    $password = $_POST['password'];

                                    $query = "select * from employees where email = '$email' and password = '$password' and status = 1";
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


                                <!-- Login Form -->
                                <form method="post" action="checkout.php">
                                    <h4>Login</h4>
                                    <p>Already registered? Please log in below. <a href="Login_registration.php">Register</a></p>
                                    <?php
                                    // Display error message if login fails
                                    if (isset($error_message)) {
                                        echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                                <strong>Dear User!</strong> ' . $error_message . '
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>';
                                    }
                                    ?>
                                    <div class="form-group">
                                        <label for="email">Email address</label>
                                        <input type="text" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary" name="login">Login</button>
                                    <a href="Login_registration.php" class="btn btn-link">Register Here</a>
                                </form>
                                <!-- End Login Form -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="assets/lib/jquery/jquery-1.11.2.min.js"></script>
    <script type="text/javascript" src="assets/lib/bootstrap/js/bootstrap.min.js"></script>
    <!-- Add other JavaScript files as needed -->
</body>

</html>