<?php require './admin_header.php'; ?>


<div class="content">
    <div class="content">
        <div class="container-fluid">
            <div class="row">                  
                <div class="col-md-12">



                    <?php
                    if (isset($_GET["Reject"])) {
                        $reject_id = $_GET["Reject"];
                        $update_query = "update pending_orders set order_status = 'Reject' where id = '$reject_id'";
                        if (mysqli_query($link, $update_query)) {
                            echo '<div class="alert alert-warning alert-dismissible" role="alert">
                                        <strong>Dear Admin!</strong> The Product Request has been Cancelled.
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>';
                        } else {
                            echo " Error" . mysqli_error($link);
                        }
                    } elseif (isset($_GET["Approve"])) {
                        $Approve_id = $_GET["Approve"];

                        // selected Quantity start
                        $query_Request = "select * from pending_orders where id = '$Approve_id'";
                        $run_request = mysqli_query($link, $query_Request);
                        $fetch_request = mysqli_fetch_array($run_request);

                        $Selected_quantity01 = $fetch_request["qty"];      // 1  da
                        // selected Quantity End
                        // total Quantity End
                        $total_quantity = $fetch_request["product_id"];
                        $total_query_total = "select * from new_products where p_id = '$total_quantity'";
                        $run_request_total = mysqli_query($link, $total_query_total);
                        $fetch_request = mysqli_fetch_array($run_request_total);

                        $Selected_quantity02 = $fetch_request["total_Quantity"];   // 20

                        if ($fetch_request["remaining_Quantity"] <= $Selected_quantity02 && $fetch_request["remaining_Quantity"] != 0 && $fetch_request["remaining_Quantity"] > 0) {
                            echo $update_remain = $fetch_request["remaining_Quantity"] - $Selected_quantity01;
                            $total_query_total = "update new_products set remaining_Quantity = '$update_remain' where p_id = '$total_quantity'";
                            mysqli_query($link, $total_query_total);

                            $update_query_Accepted = "update pending_orders set order_status = 'Accepted' where id = '$Approve_id'";
                            if (mysqli_query($link, $update_query_Accepted)) {
                                echo '<div class="alert alert-success alert-dismissible" role="alert">
                                        <strong>Dear Admin!</strong> The Product Request has been Approved.
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>';
                            } else {
                                echo " Error" . mysqli_error($link);
                            }
                        } else {
                            echo " Product LImitation Full Or Empty";
                        }

                    }
                    ?>


                    <?php
                    if (isset($_POST['do_payment'])) {
//                    if (isset($_POST['payment_id'])) {

                        $paymentId = $_POST['paymentId'];

                        $payment_amount = $_POST['pay_amount'];
                        if (mysqli_query($link, "update pending_orders set paid_amount = '$payment_amount' where id = '$paymentId'")) {
//                            
                            ?>
                            <div class="alert alert-success alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <strong>Alert!</strong> Amount Paid Successfully!
                            </div> 
                            <?php
                        } else {
                            echo "Error" . mysqli_error($link);
                        }
                    }




                    if (isset($_GET['Payment_id'])) {
                        ?>
                        <form method="post" action="Pending_orders.php">
                            <div class="form-group">
                                <input type="number" class="form-control" name="pay_amount" placeholder="Enter Amount To Paid" />
                            </div>

                            <div class="form-group text-right">
                                <input type="hidden" name="paymentId" value="<?php echo $_GET['Payment_id']; ?>" />
                                <input type="submit" class="btn btn-success" name="do_payment" value="Do Payment" />
                            </div>
                        </form>    
                        <?php
                    }
                    ?>


                    <div class="card">
                        <div class="card-header card-header-primary card-header-icon">
                            <div class="card-icon">
                                <i class="fa fa-archive fa-2x"></i>
                            </div>
                            <h4 class="card-title">All Products</h4>
                        </div>
                        <div class="card-body">
                            <div class="toolbar">
                                <!--        Here you can write extra buttons/actions for the toolbar              -->
                            </div>
                            <div class="material-datatables">
                                <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Product_name</th>
                                            <th>User Email</th>
                                            <th>Due_amount</th>
                                            <th>Paid Amount</th>
                                            <th>Remaining</th>
                                            <th>Invoice ID</th>
                                            <th>Date</th>
                                            <th>Quantity</th>
                                            <th>Paid/Unpaid</th>
                                            <th class="text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php
$pending_order_request = "select * from pending_orders";
$run_order_query_users = mysqli_query($link, $pending_order_request);
$sno = 1;
while ($data_pending_order = mysqli_fetch_array($run_order_query_users)) {
    ?>
                                            <tr>
                                                <th>
    <?php echo $sno++; ?>
                                                </th>
                                                <th>
    <?php
    $product_id = $data_pending_order['3'];
    $query_ok01 = "select * from new_products where p_id = '$product_id'";
    $exe_ok01 = mysqli_query($link, $query_ok01);
    $fetch_ok01 = mysqli_fetch_array($exe_ok01);

    echo $fetch_ok01["p_title"];
    ?>
                                                </th>

                                                <th style="color: gray">
                                                    <?php
                                                    $custoo_id = $data_pending_order['customer_id'];
                                                    $query_ok05 = "select * from employees  where id = '$custoo_id'";
                                                    $exe_ok05 = mysqli_query($link, $query_ok05);
                                                    $fetch_ok05 = mysqli_fetch_array($exe_ok05);

                                                    echo $fetch_ok05["email"];
                                                    ?>
                                                </th>
                                                <th>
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
                                                    ?>
                                                </th>
                                                <th><?php echo $data_pending_order['paid_amount']; ?></th>
                                                <th>

                                                    <?php
                                                    $product_pid = $data_pending_order['3'];
                                                    $query_ok02 = "select * from new_products where p_id = '$product_pid'";
                                                    $exe_ok02 = mysqli_query($link, $query_ok02);
                                                    $fetch_ok02 = mysqli_fetch_array($exe_ok02);

                                                    // Price
                                                    $per_price = $fetch_ok01["p_price"];

                                                    // Quantity
                                                    $quantity_pending = $data_pending_order['4'];


                                                    $total = $quantity_pending * $per_price;
                                                    $paid = $data_pending_order['paid_amount'];


                                                    echo $remaining = $total - $paid;
                                                    ?>


                                                </th>
                                                <th><?php echo $data_pending_order['invoice_no']; ?></th>
                                                <th>
                                                    <?php
                                                    $invoice_id03 = $data_pending_order['2'];
                                                    $query_ok03 = "select * from customer_orders where invoice_no = '$invoice_id03'";
                                                    $exe_ok03 = mysqli_query($link, $query_ok03);
                                                    $fetch_ok03 = mysqli_fetch_array($exe_ok03);
                                                    echo $fetch_ok03["order_date"];
                                                    ?>
                                                </th>
                                                <th> <?php echo $data_pending_order['qty']; ?></th>
                                                <th><?php
                                                if ($data_pending_order['order_status'] == "pending") {
                                                    echo "<b style='color:orange'>UnPaid</b>";
                                                } elseif ($data_pending_order["order_status"] == "Reject") {
                                                    echo "<b style='color:red'>Cancalled</b>";
                                                } else {
                                                    echo "<b style='color:royalblue'>Accepted</b>";
                                                }
                                                    ?></th>
                                                <th class="text-right">
                                                    <?php
                                                    if ($data_pending_order['order_status'] == "pending") {
                                                        ?>
                                                        <a href="Pending_orders.php?Reject=<?php echo $data_pending_order['id']; ?>" class="btn btn-danger btn-sm">Decline</a>
                                                        <a href="Pending_orders.php?Approve=<?php echo $data_pending_order['id']; ?>" class="btn btn-warning btn-sm">Accept</a>
                                                        <?php
                                                    } else {
                                                        echo '---';
                                                        ?>
                                                        <?php if ($data_pending_order["order_status"] == "Accepted") {
                                                            ?> 

                                                            <?php
                                                            if ($data_pending_order['paid_amount'] == $per_price) {
                                                                echo "Amount is Paid";
                                                            } else {
                                                                ?>

                                                                <a href="Pending_orders.php?Payment_id=<?php echo $data_pending_order['id']; ?>" class="btn btn-success btn-sm">Do Payment</a>  
                                                                <?php
//                                                           
                                                            }
                                                        }
                                                        ?>

                                                    <?php }
                                                    ?>
                                                </th>
                                            </tr>
                                                <?php } ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end content-->
                    </div>



                </div>               
            </div>
        </div>
    </div>

<?php require './admin_footer.php'; ?>