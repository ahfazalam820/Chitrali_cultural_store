<?php require_once './connection.php'; ?>

<?php
function getIPAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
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
    <title>User Sign Up</title>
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
                        <li><i class="fa fa-exchange"></i>15 Days Exchange Policy Or Return</li>
                    </ul>
                    <ul class="top-bar-link top-bar-link-right dot">
                        <li><a class="btn btn-danger" href="my_account.php">My Account</a></li>
                        <li><a class="btn btn-success" href="cart.php">Checkout</a></li>
                        <li><a class="btn btn-primary" href="checkout.php">Login</a></li>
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
                    <li><a href="cart.php">Cart</a></li>
                    <span></span>
                    <li><a href="checkout.php">Login</a></li>
                    <span></span>
                    <li>User Registration</li>
                </ul>
            </div>
            <div class="main-page">
                <h1 class="page-title" style="text-align: center;">Registration Here.</h1>
                <div class="page-content checkout-page">
                    <div class="box-border" style="background-image: url('assets/images/pngtree-scene-with-geometrical-forms-the-poster-model-minimal-background-render-image_452981.jpg'); background-repeat: no-repeat; background-size: cover;background-position: center center;">
                        <div class="row" >
                            <div class="col-sm-10" >
                                <?php
                                if (isset($_POST["Register"])) {
                                    $name = $_POST['name'];
                                    $contact = $_POST['contact'];
                                    $address = $_POST['address'];
                                    $email = $_POST['email'];
                                    $password = $_POST['password'];
                                    $c_image = isset($_FILES["image"]) && !empty($_FILES["image"]["name"]) ? $_FILES["image"]["name"] : "default.png";

                                    // $c_image = $c_image || "default.png";
                                    $c_ip = getIPAddress();
                                    $path = "customer_images/";

                                    if(empty($c_image)){
                                        $insertion = "insert into employees(name,contact,address,email,password,customer_ip)values('$name','$contact','$address','$email','$password','$c_ip')";
                                        if (mysqli_query($link, $insertion)) {
                                            echo '<div class="alert alert-success alert-dismissible" role="alert">
                                                    <strong>Dear User!</strong> Your Account Has Been Created SuccessFully.
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>';
                                            header("Refresh:1; url=checkout.php");
                                        } else {
                                            echo "Error: " . mysqli_error($link);
                                        }
                                    } else {
                                        $insertion = "insert into employees(name,contact,address,email,password,image,customer_ip)values('$name','$contact','$address','$email','$password','$c_image','$c_ip')";
                                        if (mysqli_query($link, $insertion) && ($c_image == "default.png" || move_uploaded_file($_FILES["image"]["tmp_name"], $path . $c_image))) {

                                            echo '<div class="alert alert-success alert-dismissible" role="alert">
                                                    <strong>Dear User!</strong> Your Account Has Been Created SuccessFully.
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>';
                                            header("Refresh:1; url=checkout.php");
                                        } else {
                                            echo "Error: " . mysqli_error($link);
                                        }
                                    }
                                }
                                ?>
                                <form action="Login_registration.php" method="post" enctype="multipart/form-data">
                                    <h4>Register</h4>
                                    <p>Already registered? Please log in below: <a href="checkout.php">Login</a></p>
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Contact</label>
                                        <input type="number" name="contact" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Address</label>
                                        <input type="text" name="address" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Profile Image <b style="color:red">(Optional)</b></label>
                                        <input type="file" name="image" class="form-control">
                                    </div>
                                    <button class="btn btn-primary" name="Register">Register Me Now</button>
                                    <a href="checkout.php" class="btn btn-link">Login</a>

                                    <!-- <a href="checkout.php" class="btn btn-success">Login</a> -->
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
    <script type="text/javascript" src="assets/lib/countdown/jquery.plugin.js"></script>
    <script type="text/javascript" src="assets/lib/countdown/jquery.countdown.js"></script>
    <script type="text/javascript" src="assets/js/jquery.actual.min.js"></script>
    <script type="text/javascript" src="assets/js/script.js"></script>
</body>
</html>
