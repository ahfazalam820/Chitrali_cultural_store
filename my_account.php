<?php require_once './panel_header.php'; ?>
<div class="container">
    <div class="row">

        <?php
        if (isset($_GET["msg"])) {
            if ($_GET["msg"] == "success") {
                echo ' <div class="alert alert-success alert-dismissible show" role="alert">
  <strong>Dear User!</strong> Product Added SuccessFully .
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
            }
        }
        ?>

        <div class="block block-breadcrumbs">
            <ul>
                <li class="home">
                    <a href="index.php"><i class="fa fa-home"></i></a>
                    <span></span>
                </li>
                <li><a href="cart.php">My Accont</a></li>
            </ul>
        </div>
        <div class="row">



            <div class="col-xs-12 col-sm-4 col-md-3">
                <div  class="sidebar">
                    <div class="block block-specials">
                        <div class="block-head" style="text-align:center;background-color: rgb(77,166,255);color:whitesmoke"  >Manage Account</div>
                        <?php
                        if (isset($_SESSION["employee_email"]) and isset($_SESSION["employee_password"])) {
                            ?>

                            <div class="block-inner">
                                <div class="product">
                                    <div class="image">
                                        <a href="my_account.php?All_MyOrders"><img style="width: 200px; height: 50px" src="data/order.svg" alt="p23.jpg"></a>
                                    </div>
                                    <!--                                <div class="product-name">
                                                                        <a href="#">Cotton Lycra Leggings</a>
                                                                    </div>-->
                                    <div class="price-box" >
                                        <a href="my_account.php?All_MyOrders"><span class="product-price">My All Orders</span>
                                            <span class="product-price-old">Status</span>
                                        </a>
                                    </div>
                                </div>

                            </div>

                            <div class="block-inner">
                                <div class="product">
                                    <div class="image">
                                        <a href="my_account.php?editProfile"><img style="width: 200px; height: 50px" src="data/edit.svg" alt="p23.jpg"></a>
                                    </div>
                                    <!--                                <div class="product-name">
                                                                        <a href="#">Cotton Lycra Leggings</a>
                                                                    </div>-->
                                    <div class="price-box">
                                        <a href="my_account.php?editProfile">
                                            <span class="product-price">My Account</span>
                                            <span class="product-price-old">Edit/Update</span>
                                        </a>
                                    </div>
                                </div>

                            </div>



                            <div class="block-inner">
                                <div class="product">
                                    <div class="image">
                                        <a href="my_account.php?DeleteProfile"><img style="width: 200px; height: 50px" src="data/trash-2.svg" alt="p23.jpg"></a>
                                    </div>
                                    <!--                                <div class="product-name">
                                                                        <a href="#">Cotton Lycra Leggings</a>
                                                                    </div>-->
                                    <div class="price-box">
                                        <a href="my_account.php?DeleteProfile">
                                            <span class="product-price">Delete Account</span>
                                            <span class="product-price-old">Now</span>
                                        </a>
                                    </div>
                                </div>

                            </div>


                            <div class="block-inner">
                                <div class="product">
                                    <div class="image">
                                        <a href="user_logout.php"><img style="width: 200px; height: 50px" src="data/log-out.svg" alt="p23.jpg"></a>
                                    </div>
                                    <!--                                <div class="product-name">
                                                                        <a href="#">Cotton Lycra Leggings</a>
                                                                    </div>-->
                                    <div class="price-box">
                                        <a href="user_logout.php">
                                            <div class="product-price" >Logout</div>
                                            <span class="product-price-old">Now</span>
                                        </a>
                                    </div>
                                </div>

                            </div>

                        <?php } else { ?>

                            <div class="block-inner">
                                <div class="product">
                                    <div class="image">
                                        <a href="checkout.php"><img style="width: 200px; height: 50px" src="data/log-in.svg" alt="p23.jpg"></a>
                                    </div>
                                    <!--                                <div class="product-name">
                                                                        <a href="#">Cotton Lycra Leggings</a>
                                                                    </div>-->
                                    <div class="price-box">
                                        <a href="checkout.php">
                                            <div class="product-price" >Please Sign In</div>
                                            <span class="product-price-old">Account</span>
                                        </a>
                                    </div>
                                </div>

                            </div>

                        <?php } ?>


                    </div>
                    <!-- ./block SPECIALS -->
                </div>

            </div>
            <div class="col-xs-12 col-sm-8 col-md-8" style="margin-left: 20px">
                <h2 class="page-title" style="border: 1px solid #eaeaea; padding: 5px; text-align: center;background-color: rgb(77, 166, 255);color:white;border-radius:8px;">
                    <?php
                    if (isset($_SESSION["employee_email"]) and isset($_SESSION["employee_password"])) {

                        $email =  $_SESSION["employee_email"];
                        $pass =  $_SESSION["employee_password"];
                        
                        $queryRO  = "select * from employees where email = '$email' and password  = '$pass'";
                        $run_profile_queryRO = mysqli_query($link, $queryRO);
                        $fetch_run_profileRO = mysqli_fetch_array($run_profile_queryRO);


                        ?>
                        Welcome : <b style="color: orchid;color:whitesmoke"><?php echo $fetch_run_profileRO['name']; ?></b>
                        <?php
                    } else {
                        echo "Welcome";
                    }
                    ?>

                </h2>
                <div class="page-content">
                </div>
                <div class="box-border" style="background-color: rgba(255,0,0,0.1);">

                    <h1 style="color:black">Dear User</h1>
                    <?php
                    if (isset($_SESSION["employee_email"]) and isset($_SESSION["employee_password"])) {


                        if (isset($_GET["editProfile"])) {
                            ?>

                            <?php
                            if (isset($_POST["update"])) {
                                $name = $_POST['name'];
                                $contact = $_POST['contact'];
                                $address = $_POST['address'];
                                $email = $_POST['email'];
                                $password = $_POST['password'];

                                // Specific Record -> email and password Start
                                $da_user_email = $_SESSION["employee_email"];
                                $da_user_pass = $_SESSION["employee_password"];


                                $query_select_profile = "select * from employees where email = '$da_user_email' and password = '$da_user_pass'";
                                $run_profile_query = mysqli_query($link, $query_select_profile);
                                $fetch_run_profile = mysqli_fetch_array($run_profile_query);
                                $user_id = $fetch_run_profile["id"];


                                // Specific Record -> email and password End


                                $update_query = "update employees set name='$name',contact='$contact',address='$address',email='$email',password='$password'  where id ='$user_id'";
                                if ($update_run = mysqli_query($link, $update_query)) {
                                    $_SESSION["employee_email"] = $email;
                                    $_SESSION["employee_password"] = $password;
                                    echo ' <div class="alert alert-success alert-dismissible show" role="alert">
                                            <strong>Dear User!</strong> Your Profile is Updated.
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                          </div>';
                                } else {
                                    echo " Error" . mysqli_error($link);
                                }
                            }
                            ?>

                            <?php
                            $user_eml = $_SESSION["employee_email"];
                            $user_pas = $_SESSION["employee_password"];

                            $query_select_profile = "select * from employees where email = '$user_eml' and password = '$user_pas'";
                            $run_profile_query = mysqli_query($link, $query_select_profile);
                            $fetch_run_profile = mysqli_fetch_array($run_profile_query);
                            ?>
                            <form action="my_account.php?editProfile" method="post" enctype="multipart/form-data" style="width: 50%;float: left;">
                            
                            
                            <h4>Edit/Update Profile </h4>

                                <label>Name</label>
                                <input type="text" name="name" value="<?php echo $fetch_run_profile["name"]; ?>" required>
                                <label>Contact</label>
                                <input type="number" name="contact"  value="<?php echo $fetch_run_profile["contact"]; ?>" required>
                                <label>Address</label>
                                <input type="text" name="address"  value="<?php echo $fetch_run_profile["address"]; ?>" required>
                                <label>Email</label>
                                <input type="text" name="email"  value="<?php echo $fetch_run_profile["email"]; ?>" required>
                                <label>Password</label>
                                <input type="text" name="password"  value="<?php echo $fetch_run_profile["password"]; ?>" required>
                                <br>
                                <button class="button" name="update">Update Profile Now</button>

                            </form>
                            <!-- <div style="width: 50%; float: right;"> -->
                            <div style="float:right;margin-left:10px">
                            <img class="ml-4" src="customer_images/<?php echo $fetch_run_profile['image']; ?>"  style="width:300px;height:300px;" />
                            </div>

                            <?php
                        } elseif (isset($_GET["DeleteProfile"])) {


                            // Specific Record -> email and password Start
                            $da_user_email = $_SESSION["employee_email"];
                            $da_user_pass = $_SESSION["employee_password"];


                            $query_select_profile = "select * from employees where email = '$da_user_email' and password = '$da_user_pass'";
                            $run_profile_query = mysqli_query($link, $query_select_profile);
                            $fetch_run_profile = mysqli_fetch_array($run_profile_query);
                            $user_id = $fetch_run_profile["id"];


                            // Specific Record -> email and password End
                            ?>


                            <?php
                            if (isset($_GET["DeleteProfile"]) and isset($_GET["user_id"])) {
                                $user_sp_id = $_GET["user_id"];

                                $del_query = "delete from employees where id = '$user_sp_id'";

                                if (mysqli_query($link, $del_query)) {

                                    session_destroy();
                                    header("location:index.php");
                                } else {
                                    echo " Error" . mysqli_error($link);
                                }
                            }
                            ?>

                            <div class="price-box">

                                <div class="text-danger bold" >For Delete Your Account </div>
                                <span class="product-price" style="color:white">Click <a onclick="return confirm('Are Your Sure! Are Your Pending and accepted Request Will Be Deleted Also');" href="my_account.php?DeleteProfile&user_id=<?php echo $user_id; ?>" style="color:blue">[ Here ]</a></span>

                            </div>
                            <?php
                        } elseif (isset($_GET["all_orders"])) {
                            ?>











                            <div class="page-content page-order">

                                <div class="order-detail-content">

                                    <table class="cart_summary table-bordered" >
                                        <thead>
                                            <tr>
                                                <th class="cart_product">S.NO</th>
                                                <th>Product Name</th>
                                                <th>Due Amount</th>
                                                <th>In-Voice Id</th>
                                                <th>Order_Date</th>
                                                <th>Quantity</th>
                                                <th>Paid/UnPaid</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                            $em_email = $_SESSION["employee_email"];
                                            $pas_password = $_SESSION["employee_password"];

                                            $query_for_id = "select * from employees where email = '$em_email' and password = '$pas_password'";
                                            $run_query_for_id = mysqli_query($link, $query_for_id);
                                            $fatch_query_for_id = mysqli_fetch_array($run_query_for_id);
                                            $customer_unique_id = $fatch_query_for_id["id"];

                                            // Pending order All Records For customer

                                            $pending_order_request = "select * from pending_orders where customer_id = '$customer_unique_id' and order_status = 'pending'";
                                            $run_order_query_users = mysqli_query($link, $pending_order_request);
                                            echo " <h3 style='color:royalblue'>All Your Orders</h3>";
                                            $sno = 1;
                                            while ($data_pending_order = mysqli_fetch_array($run_order_query_users)) {
                                                ?>


                                                <tr>
                                                    <td class="cart_product">
                                                        <?php echo $sno++; ?>
                                                    </td>
                                                    <td class="cart_description"  style="vertical-align: middle;text-align: center">
                                                        <?php
                                                        $product_id = $data_pending_order['3'];
                                                        $query_ok01 = "select * from new_products where p_id = '$product_id'";
                                                        $exe_ok01 = mysqli_query($link, $query_ok01);
                                                        $fetch_ok01 = mysqli_fetch_array($exe_ok01);

                                                        echo $fetch_ok01["p_title"];
                                                        ?>
                                                    </td>
                                                    <td class="cart_avail" style="vertical-align: middle">
                                                        <?php
                                                        $product_pid = $data_pending_order['3'];
                                                        $query_ok02 = "select * from new_products where p_id = '$product_pid'";
                                                        $exe_ok02 = mysqli_query($link, $query_ok02);
                                                        $fetch_ok02 = mysqli_fetch_array($exe_ok02);

                                                        // Price
                                                        $per_price = $fetch_ok01["p_price"];

                                                        // Quantity
                                                        $quantity_pending = $data_pending_order['4'];


                                                        echo $quantity_pending * $per_price;
                                                        ?></td>
                                                    <td class="price" style="text-align: center; vertical-align: middle"><span> <?php echo $data_pending_order['invoice_no']; ?> </span></td>

                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <?php
                                                        $invoice_id03 = $data_pending_order['2'];
                                                        $query_ok03 = "select * from customer_orders where invoice_no = '$invoice_id03'";
                                                        $exe_ok03 = mysqli_query($link, $query_ok03);
                                                        $fetch_ok03 = mysqli_fetch_array($exe_ok03);
                                                        echo $fetch_ok03["order_date"];
                                                        ?>
                                                    </td>
                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <?php echo $data_pending_order['qty']; ?>
                                                    </td>
                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <?php
                                                        if ($data_pending_order['order_status'] == "pending") {
                                                            echo "<b style='color:orange'>UnPaid</b>";
                                                        } else {
                                                            echo "Paid";
                                                        }
                                                        ?>
                                                    </td>

                                                    <td colspan="2" class="action" style="text-align: center; vertical-align: middle">
                                                        <button disabled class="btn btn-danger btn-sm"><?php echo $data_pending_order['order_status']; ?></button> 
                                                    </td>
                                                </tr>

                                            <?php } ?>

                                        </tbody>

                                    </table> 
                                    <!--                    <div class="cart_navigation">
                                                            <a class="button" href="index.php"><i class="fa fa-angle-left"></i> Continue shopping </a>                      
                                                        </div>-->
                                </div>


                            </div>





                            <?php
                        } elseif (isset($_GET["Accept_all_orders"])) {
                            ?>



                            <a style="float: right" href="pdf.php" class="btn btn-success">Print Order Status in PDF <i class="fa fa-print"></i> </a><br>

                            <div class="page-content page-order">

                                <div class="order-detail-content">

                                    <table class="cart_summary table-bordered" >
                                        <thead>
                                            <tr>
                                                <th class="cart_product">S.NO</th>
                                                <th>Product Name</th>
                                                <th>Due Amount</th>
                                                <th>In-Voice Id</th>
                                                <th>Order_Date</th>
                                                <th>Quantity</th>
                                                <th>Paid/UnPaid</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                            $em_email = $_SESSION["employee_email"];
                                            $pas_password = $_SESSION["employee_password"];

                                            $query_for_id = "select * from employees where email = '$em_email' and password = '$pas_password'";
                                            $run_query_for_id = mysqli_query($link, $query_for_id);
                                            $fatch_query_for_id = mysqli_fetch_array($run_query_for_id);
                                            $customer_unique_id = $fatch_query_for_id["id"];

                                            // Pending order All Records For customer

                                            $pending_order_request = "select * from pending_orders where customer_id = '$customer_unique_id' and order_status = 'Accepted'";
                                            $run_order_query_users = mysqli_query($link, $pending_order_request);
                                            echo " <h3 style='color:royalblue'>All Your Orders</h3>";
                                            $sno = 1;
                                            while ($data_pending_order = mysqli_fetch_array($run_order_query_users)) {
                                                ?>


                                                <tr>
                                                    <td class="cart_product">
                                                        <?php echo $sno++; ?>
                                                    </td>
                                                    <td class="cart_description"  style="vertical-align: middle;text-align: center">
                                                        <?php
                                                        $product_id = $data_pending_order['3'];
                                                        $query_ok01 = "select * from new_products where p_id = '$product_id'";
                                                        $exe_ok01 = mysqli_query($link, $query_ok01);
                                                        $fetch_ok01 = mysqli_fetch_array($exe_ok01);

                                                        echo $fetch_ok01["p_title"];
                                                        ?>
                                                    </td>
                                                    <td class="cart_avail" style="vertical-align: middle">
                                                        <?php
                                                        $product_pid = $data_pending_order['3'];
                                                        $query_ok02 = "select * from new_products where p_id = '$product_pid'";
                                                        $exe_ok02 = mysqli_query($link, $query_ok02);
                                                        $fetch_ok02 = mysqli_fetch_array($exe_ok02);

                                                        // Price
                                                        $per_price = $fetch_ok01["p_price"];

                                                        // Quantity
                                                        $quantity_pending = $data_pending_order['4'];


                                                        echo $quantity_pending * $per_price;
                                                        ?></td>
                                                    <td class="price" style="text-align: center; vertical-align: middle"><span> <?php echo $data_pending_order['invoice_no']; ?> </span></td>

                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <?php
                                                        $invoice_id03 = $data_pending_order['2'];
                                                        $query_ok03 = "select * from customer_orders where invoice_no = '$invoice_id03'";
                                                        $exe_ok03 = mysqli_query($link, $query_ok03);
                                                        $fetch_ok03 = mysqli_fetch_array($exe_ok03);
                                                        echo $fetch_ok03["order_date"];
                                                        ?>
                                                    </td>
                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <?php echo $data_pending_order['qty']; ?>
                                                    </td>
                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <?php
                                                        if ($data_pending_order['order_status'] == "pending") {
                                                            echo "<b style='color:orange'>Waiting For Aprove</b>";
                                                        } else {
                                                            echo "Approve";
                                                        }
                                                        ?>
                                                    </td>

                                                    <td colspan="2" class="action" style="text-align: center; vertical-align: middle">
                                                        <button disabled class="btn btn-success btn-sm"><?php echo $data_pending_order['order_status']; ?></button> 
                                                    </td>
                                                </tr>

                                            <?php } ?>

                                        </tbody>

                                    </table> 
                                    <!--                    <div class="cart_navigation">
                                                            <a class="button" href="index.php"><i class="fa fa-angle-left"></i> Continue shopping </a>                      
                                                        </div>-->
                                </div>


                            </div>










                            <?php
                        } elseif (isset($_GET["Reject_all_orders"])) {
                            ?>

                            <div class="page-content page-order">

                                <div class="order-detail-content">

                                    <table class="cart_summary table-bordered" >
                                        <thead>
                                            <tr>
                                                <th class="cart_product">S.NO</th>
                                                <th>Product Name</th>
                                                <th>Due Amount</th>
                                                <th>In-Voice Id</th>
                                                <th>Order_Date</th>
                                                <th>Quantity</th>
                                                <th>Paid/UnPaid</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                            $em_email = $_SESSION["employee_email"];
                                            $pas_password = $_SESSION["employee_password"];

                                            $query_for_id = "select * from employees where email = '$em_email' and password = '$pas_password'";
                                            $run_query_for_id = mysqli_query($link, $query_for_id);
                                            $fatch_query_for_id = mysqli_fetch_array($run_query_for_id);
                                            $customer_unique_id = $fatch_query_for_id["id"];

                                            // Pending order All Records For customer

                                            $pending_order_request = "select * from pending_orders where customer_id = '$customer_unique_id' and order_status = 'Reject'";
                                            $run_order_query_users = mysqli_query($link, $pending_order_request);
                                            echo " <h3 style='color:royalblue'>All Your Orders</h3>";
                                            $sno = 1;
                                            while ($data_pending_order = mysqli_fetch_array($run_order_query_users)) {
                                                ?>


                                                <tr>
                                                    <td class="cart_product">
                                                        <?php echo $sno++; ?>
                                                    </td>
                                                    <td class="cart_description"  style="vertical-align: middle;text-align: center">
                                                        <?php
                                                        $product_id = $data_pending_order['3'];
                                                        $query_ok01 = "select * from new_products where p_id = '$product_id'";
                                                        $exe_ok01 = mysqli_query($link, $query_ok01);
                                                        $fetch_ok01 = mysqli_fetch_array($exe_ok01);

                                                        echo $fetch_ok01["p_title"];
                                                        ?>
                                                    </td>
                                                    <td class="cart_avail" style="vertical-align: middle">
                                                        <?php
                                                        $product_pid = $data_pending_order['3'];
                                                        $query_ok02 = "select * from new_products where p_id = '$product_pid'";
                                                        $exe_ok02 = mysqli_query($link, $query_ok02);
                                                        $fetch_ok02 = mysqli_fetch_array($exe_ok02);

                                                        // Price
                                                        $per_price = $fetch_ok01["p_price"];

                                                        // Quantity
                                                        $quantity_pending = $data_pending_order['4'];


                                                        echo $quantity_pending * $per_price;
                                                        ?></td>
                                                    <td class="price" style="text-align: center; vertical-align: middle"><span> <?php echo $data_pending_order['invoice_no']; ?> </span></td>

                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <?php
                                                        $invoice_id03 = $data_pending_order['2'];
                                                        $query_ok03 = "select * from customer_orders where invoice_no = '$invoice_id03'";
                                                        $exe_ok03 = mysqli_query($link, $query_ok03);
                                                        $fetch_ok03 = mysqli_fetch_array($exe_ok03);
                                                        echo $fetch_ok03["order_date"];
                                                        ?>
                                                    </td>
                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <?php echo $data_pending_order['qty']; ?>
                                                    </td>
                                                    <td class="qty" style="text-align: center; vertical-align: middle">  
                                                        <p>No Approve</p>
                                                    </td>

                                                    <td colspan="2" class="action" style="text-align: center; vertical-align: middle">
                                                        <button disabled class="btn btn-danger btn-sm"><?php echo $data_pending_order['order_status']; ?></button> 
                                                    </td>
                                                </tr>

                                            <?php } ?>

                                        </tbody>

                                    </table> 
                                    <!--                    <div class="cart_navigation">
                                                            <a class="button" href="index.php"><i class="fa fa-angle-left"></i> Continue shopping </a>                      
                                                        </div>-->
                                </div>


                            </div>



                            <?php
                        } else {

                            $em_email = $_SESSION["employee_email"];
                            $pas_password = $_SESSION["employee_password"];

                            $query_for_id = "select * from employees where email = '$em_email' and password = '$pas_password'";
                            $run_query_for_id = mysqli_query($link, $query_for_id);
                            $fatch_query_for_id = mysqli_fetch_array($run_query_for_id);
                            $customer_unique_id = $fatch_query_for_id["id"];

                            // Pending order All Records For customer Start

                            $pending_order_request = "select * from pending_orders where customer_id = '$customer_unique_id' and order_status = 'pending'";
                            $run_order_query_users = mysqli_query($link, $pending_order_request);

                            $user_requests = mysqli_num_rows($run_order_query_users); // 2
                            // Pending order All Records For customer End
                            // Accept order All Records For customer Start

                            $accept_order_request = "select * from pending_orders where customer_id = '$customer_unique_id' and order_status = 'Accepted'";
                            $run_order_query_users_accept = mysqli_query($link, $accept_order_request);

                            $user_requests_accepted = mysqli_num_rows($run_order_query_users_accept); // 2
                            // Accept order All Records For customer End
                            // Rejected order All Records For customer Start

                            $rejected_order_request = "select * from pending_orders where customer_id = '$customer_unique_id' and order_status = 'Reject'";
                            $run_order_query_users_rejected = mysqli_query($link, $rejected_order_request);

                            $user_requests_rejected = mysqli_num_rows($run_order_query_users_rejected); // 2
                            // Rejected order All Records For customer End


                            if ($user_requests > 0 && $user_requests_accepted > 0 && $user_requests_rejected > 0) {
                                echo '<p>You have   <button type="button" class="btn btn-success" disabled>Pending Orders <span class="badge badge-light">' . $user_requests . '</span></button></p>';
                                echo '<p>You have   <button type="button" class="btn btn-primary" disabled>Accepted Orders <span class="badge badge-light">' . $user_requests_accepted . '</span></button></p>';
                                echo '<p>You have   <button type="button" class="btn btn-danger" disabled>Rejected Orders <span class="badge badge-light">' . $user_requests_rejected . '</span></button></p>';        // Rejected
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?all_orders">Here</a> ] To See Your All Pending Orders Details</p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?Accept_all_orders">Here</a> ] To See Your All Accepted Orders Details</p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?Reject_all_orders">Here</a> ] To See Your All Rejected Orders Details</p>';

                                echo '<p>For Offline Pay Click [ <a style="color:blue" href="voucher.php">Here</a> ] </p>';
                            } elseif ($user_requests > 0 && $user_requests_accepted > 0) {
                                echo '<p>You have   <button type="button" class="btn btn-success" disabled>Pending Orders <span class="badge badge-light">' . $user_requests . '</span></button></p>';
                                echo '<p>You have   <button type="button" class="btn btn-primary" disabled>Accepted Orders <span class="badge badge-light">' . $user_requests_accepted . '</span></button></p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?all_orders">Here</a> ] To See Your All Pending Orders Details</p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?Accept_all_orders">Here</a> ] To See Your All Accepted Orders Details</p>';

                                echo '<p>For Offline Pay Click [ <a style="color:blue" href="voucher.php">Here</a> ] </p>';

//                                
                            } elseif ($user_requests > 0 && $user_requests_rejected > 0) {
                                echo '<p>You have   <button type="button" class="btn btn-success" disabled>Pending Orders <span class="badge badge-light">' . $user_requests . '</span></button></p>';
                                echo '<p>You have   <button type="button" class="btn btn-danger" disabled>Rejected Orders <span class="badge badge-light">' . $user_requests_rejected . '</span></button></p>';        // Rejected
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?all_orders">Here</a> ] To See Your All Pending Orders Details</p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?Reject_all_orders">Here</a> ] To See Your All Rejected Orders Details</p>';

                                echo '<p>For Offline Pay Click [ <a style="color:blue" href="voucher.php">Here</a> ] </p>';


//                                
                            } elseif ($user_requests_accepted > 0 && $user_requests_rejected > 0) {
                                echo '<p>You have   <button type="button" class="btn btn-primary" disabled>Accepted Orders <span class="badge badge-light">' . $user_requests_accepted . '</span></button></p>';
                                echo '<p>You have   <button type="button" class="btn btn-danger" disabled>Rejected Orders <span class="badge badge-light">' . $user_requests_rejected . '</span></button></p>';        // Rejected
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?Accept_all_orders">Here</a> ] To See Your All Accepted Orders Details</p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?Reject_all_orders">Here</a> ] To See Your All Rejected Orders Details</p>';

                                echo '<p>For Offline Pay Click [ <a style="color:blue" href="voucher.php">Here</a> ] </p>';


//                                
                            } elseif ($user_requests_accepted > 0) {
                                echo '<p>You have   <button type="button" class="btn btn-success" disabled>Accepted Orders <span class="badge badge-light">' . $user_requests_accepted . '</span></button></p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?all_orders">Here</a> ] To See Your All Pending Orders Details</p>';
                                echo '<p>For Offline Pay Click [ <a style="color:blue" href="voucher.php">Here</a> ] </p>';
                            } elseif ($user_requests > 0) {
                                echo '<p>You have   <button type="button" class="btn btn-warning" disabled>Pending Orders <span class="badge badge-light">' . $user_requests . '</span></button></p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?all_orders">Here</a> ] To See Your All Pending Orders Details</p>';
                                echo '<p>For Offline Pay Click [ <a style="color:blue" href="voucher.php">Here</a> ] </p>';

//                                
                            } elseif ($user_requests_rejected > 0) {
                                echo '<p>You have   <button type="button" class="btn btn-danger" disabled>Rejected Orders <span class="badge badge-light">' . $user_requests_rejected . '</span></button></p>';
                                echo '<p>Click [ <a style="color:blue" href="my_account.php?Reject_all_orders">Here</a> ] To See Your All Rejected Orders Details</p>';
                                echo '<p>For Offline Pay Click [ <a style="color:blue" href="voucher.php">Here</a> ] </p>';

//                                
                            } else {
                                echo '<p>You have No Pending Orders Click  [ <a style="color:blue" href="index.php">Here</a> ]  To Order  </p>';
                            }
                        }
                    } else {
                        echo "<span style='color:white'>click <a href='checkout.php' style='color:red'>Here</a> To Login</span>";
                    }
                    ?>

                </div>




<!--                <table class="table table-bordered table-wishlist">
    <thead>
        <tr>
            <th>Name</th>
            <th>Qty</th>
            <th>Viewed</th>
            <th>Created</th>
            <th>Derect link</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>My wishlist</td>
            <td>7</td>
            <td>0</td>
            <td>2019-06-18</td>
            <td>View</td>
            <td class="text-center"><a href="#"><i class="fa fa-close"></i></a></td>
        </tr>
    </tbody>
</table>-->

            </div>
        </div>
    </div>

</div>
<?php require_once './panel_footer.php'; ?>