<?php require_once './panel_header.php'; ?>

<div class="container">
    <div class="row">
        <div class="block block-breadcrumbs">
            <ul>
                <li class="home">
                    <a href="index.php"><i class="fa fa-home"></i></a>
                    <span></span>
                </li>
                <li>Cart</li>
            </ul>
        </div>
        <?php
        ?>
        <div class="main-page">
            <!-- <h1 class="page-title" style="color:skyblue">Shopping Cart Summary</h1> -->
            <h1 class="page-title" style="background-color: rgb(77,166,255);color:whitesmoke">Shopping Cart Summary</h1>
            <div class="page-content page-order">
                <div class="order-detail-content">
                    <?php
                    if (isset($_GET["qty"]) && isset($_GET["product"])) {
                        $quantity = $_GET["qty"];
                        $product_id = $_GET["product"];
                        $pro_price = "select * from new_products where p_id = '$product_id'";
                        $run_pro_price = mysqli_query($link, $pro_price);
                        $fetch_quantityt = mysqli_fetch_array($run_pro_price);
                        $remaining_quantity_to_count = $fetch_quantityt["remaining_Quantity"];
                    }

                    if (isset($_GET["msg"])) {
                        if ($_GET["msg"] == "quantity_limit_exeded") {
                            echo '<div class="alert alert-danger alert-dismissible" role="alert">
                                                    <strong>Dear User!</strong> Product Limitation Exceeded Only ' . "<b>$remaining_quantity_to_count</b>" . ' Product in stock
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>';
                        }
                    }
                    ?>

                    <table class="cart_summary table-bordered"  style="background-color: whitesmoke;">
                        <thead>
                            <tr style="background-color: rgb(77,166,255);color:whitesmoke">
                                <th class="cart_product">Product Image</th>
                                <th>Product Name</th>
                                <th>Avail.</th>
                                <th>Unit price</th>
                                <th>Qty</th>
                                <th colspan="2" class="action"><i class="fa fa-trash-o"></i></th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            // Total Product Count Code Start
                            $ip_address = getIPAddress();
                            $total = 0;
                            $select_price = "select * from cart where ip_address = '$ip_address'";
                            $run_price = mysqli_query($link, $select_price);
                            if (mysqli_num_rows($run_price) > 0) {
                                while ($records_price = mysqli_fetch_array($run_price)) {
                                    $pro_id = $records_price["p_id"];
                                    $pro_price = "select * from new_products where p_id = '$pro_id'";
                                    $run_pro_price = mysqli_query($link, $pro_price);
                                    if (mysqli_num_rows($run_pro_price) > 0) {
                                        while ($p_price = mysqli_fetch_array($run_pro_price)) {

                                            // Product_price , title , image  Start
                                            $product_price = array($p_price['p_price']);
                                            $product_title = $p_price['p_title'];
                                            $product_img01 = $p_price['p_image_01'];
                                            // Product_price , title , image  End


                                            $value = array_sum($product_price);
                                            $total += $value;

//                                        echo $total;
                                            // Total Product Count Code End
                                            ?>

                                            <!-- Code For Deletion start-->   

                                            <?php
                                            if (isset($_GET["p_delid"])) {
                                                $product_ori_id = $_GET["p_delid"];

                                                $del_user_product = "delete from cart where p_id = '$product_ori_id' and ip_address = '$ip_address'";
                                                $run_product_code = mysqli_query($link, $del_user_product);
                                                if ($run_product_code) {
                                                    header("location:cart.php");
                                                } else {
                                                    echo 'Error' . mysqli_error($link);
                                                }
                                            }
                                            ?>

                                            <!-- Code For Deletion start-->   


                                            <tr>
                                                <td class="cart_product">
                                                    <a href="#"><img class="img-responsive" src="Admin/Product_images/<?php print_r($product_img01); ?>" alt="Product"></a>
                                                </td>
                                                <td class="cart_description">
                                                    <p class="product-name" style="margin-top: 50px; text-align: center; font-weight: bold"><a href="#">  <?php echo ucwords($product_title); ?> </a></p>


                                                </td>
                                                <td class="cart_avail" style="vertical-align: middle"><span class="label label-success">In stock</span></td>
                                                <td class="price" style="text-align: center; vertical-align: middle"><span> <?php print_r($product_price[0]); ?> Rs</span></td>

                                                <td class="qty" style="text-align: center; vertical-align: middle">      
                                                    <form action="cart.php" method="post">

                                                        <?php
                                                        if (isset($_POST["product_id"]) && isset($_POST["Quantityok"])) {
                                                            $p_id = $_POST["product_id"];
                                                            $quantity = $_POST["Quantityok"];

                                                            $pro_price = "select * from new_products where p_id = '$p_id'";
                                                            $run_pro_price = mysqli_query($link, $pro_price);
                                                            $fetch_quantityt = mysqli_fetch_array($run_pro_price);
                                                            $remaining_quantity_to_count = $fetch_quantityt["remaining_Quantity"];


                                                            if ($quantity > $remaining_quantity_to_count) {
                                                                $quantity_limit = $_POST["Quantityok"];
                                                                $Product_id = $_POST["product_id"];
                                                                header("location:cart.php?msg=quantity_limit_exeded&qty=$quantity_limit&product=$Product_id");
                                                            } else {

                                                                $quantity_limit = $_POST["Quantityok"];
                                                                $Product_id = $_POST["product_id"];

                                                                if (empty($quantity_limit)) {

                                                                    $update_quantity = "update cart set qty=1 where p_id='$Product_id'";
                                                                    $run_qty = mysqli_query($link, $update_quantity);
//                                                        $total = $total*$quantity_limit;
                                                                } else {

                                                                    $update_quantity = "update cart set qty='$quantity_limit' where p_id='$Product_id' and ip_address ='$ip_address'";
                                                                    $run_qty = mysqli_query($link, $update_quantity);
                                                                    $total = $total * $quantity_limit;
                                                                    header("Refresh:0");
                                                                }
                                                            }
                                                        }
                                                        ?>

                                                        <?php
                                                        ?>


                                                        <input type="number" class="form-control input-sm"  name="Quantityok" value="<?php echo $records_price['qty']; ?>" id="number">          
                                                        <input type="submit" name="updateCart" class="btn btn-success" value="Add">
                                                        <input type="hidden" name="product_id"  value="<?php echo $pro_id; ?>">

                                                    </form>
                                                </td>

                                                <td colspan="2" class="action" style="text-align: center; vertical-align: middle">
                                                    <a href="cart.php?p_delid=<?php echo $p_price['p_id']; ?>">Delete item</a>
                                                </td>
                                            </tr>


                                            <?php
                                        }
                                    }
                                }
                            } else {
                                ?>
                                <tr style="color:yellow">
                                    <td  colspan="7" style="text-align: center"> --- No Product Added To cart ---</td>
                                </tr>
                                <?php
                            }
                            ?>

                        </tbody>
                        <tfoot>
                            <?php
                            $ip_add = getIPAddress();



                            $total = 0;
                            $select_price = "select * from cart where ip_address = '$ip_add'";
                            $run_price = mysqli_query($link, $select_price);

                            // Status and invoice and count_product start
                            $status = 'pending';
                            $invoice_no = mt_rand();
                            $count_pro = mysqli_num_rows($run_price);          // Our total Product From Cart
                            // Status and invoice and count_product End


                            while ($records_price = mysqli_fetch_array($run_price)) {
                                $pro_id = $records_price["p_id"];
                                $pro_price = "select * from new_products where p_id = '$pro_id'";
                                $run_pro_price = mysqli_query($link, $pro_price);
                                if (mysqli_num_rows($run_pro_price) > 0) {
                                    while ($p_price = mysqli_fetch_array($run_pro_price)) {

                                        // Product_price , title , image  Start
                                        $product_price = array($p_price['p_price']);
                                        $product_title = $p_price['p_title'];
                                        $product_img01 = $p_price['p_image_01'];
                                        // Product_price , title , image  End


                                        $value = array_sum($product_price);
                                        $total += $value;
                                    }
                                }
                            }


                            $get_cart = "select * from cart where ip_address = '$ip_add'";
                            $run_cart = mysqli_query($link, $get_cart);

                            $sub_total = 0;
                            while ($get_cart = mysqli_fetch_array($run_cart)) {
                                $quantity_value = $get_cart['qty'];     //   5 , quantity value02   
 
                                if ($quantity_value == 0) {

                                    $quantity_value = 1;
                                    $sub_total = $total;
                                } else {

                                    $quantity_value = $quantity_value;
                                    $sub_total = $total * $quantity_value;

                                    $sub_total;
                                }
                            }
                            ?>

                            <tr>      <!--  -->
                                <!-- <td colspan="6" style="padding-right: 20px"><strong style="font-size: 15px;color:red">Total Products Price With Quantity</strong></td> -->
                                <td colspan="6" style="padding-right: 20px"><strong style="background-color: rgb(77,166,255);color:whitesmoke;font-size: 15px">Total Products Price With Quantity</strong></td>
                                <td colspan="1" style="text-align: center;color:orange" ><strong style="font-size: 15px"><?php
                                        if (empty($sub_total)) {
                                            $sub_total = 0;
                                            print_r($sub_total);
                                        } else {
                                            print_r($sub_total);
                                        }
                                        ?>  Rs</strong></td>
                                <td colspan="1"></td>
                            </tr>
                        </tfoot>    
                    </table> 
                    <div class="cart_navigation">
                        <a class="button" href="index.php"><i class="fa fa-angle-left"></i> Continue shopping </a>
                        <?php
                        if (isset($_SESSION["employee_email"]) && isset($_SESSION["employee_password"])) {
                            $user_email = $_SESSION["employee_email"];
                            $user_pass = $_SESSION["employee_password"];

                            $query_selection_id = "select * from employees where email = '$user_email' and password = '$user_pass'";
                            $run_selection = mysqli_query($link, $query_selection_id);
                            $fetch_selection_data = mysqli_fetch_array($run_selection);
                            $id = getIPAddress();


                            // Cart Check Details start 
                            $select_record = "select * from cart where ip_address ='$id'";
                            $exe_query_record = mysqli_query($link, $select_record);
                            $count_cart_data = mysqli_num_rows($exe_query_record);

                            if ($count_cart_data > 0) {

                                $user_id = $fetch_selection_data["id"];

                                echo '<a class="button pull-right" href="payment_on_delivery.php?customer_id=' . $user_id . '">Proceed to checkout <i class="fa fa-angle-right"></i></a>';
                            } else {
                                echo '<a class="btn btn-danger pull-right" href="index.php">No Product In Cart ></a>';
                            }
                        } else {
//                                   

                            echo '<a class="button pull-right" href="checkout.php">Proceed to checkout <i class="fa fa-angle-right"></i></a>';
                        }
// Cart Check Details End
                        ?>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>
<?php require_once './panel_footer.php'; ?>