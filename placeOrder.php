<?php require_once './panel_header.php'; ?>

<?php

if (!(isset($_SESSION["employee_email"])) && !(isset($_SESSION["employee_password"]))) {
    header("location:checkout.php");
}
?>

<?php

if (isset($_GET["customer_id"])) {
    $cus_id = $_GET["customer_id"];


    // Getting Product Price and total items start 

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


    // Getting Quantity from Cart

    $get_cart = "select * from cart where ip_address = '$ip_add'";
    $run_cart = mysqli_query($link, $get_cart);
    while ($get_cart = mysqli_fetch_array($run_cart)) {
        $quantity_value = $get_cart["qty"];
        if ($quantity_value == 0) {

            $quantity_value = 1;
            $sub_total = $total;
        } else {

            $quantity_value = $quantity_value;
            $sub_total = $total * $quantity_value;
        }
    }

    // First Table Entry start
    $date = date("Y-m-d");

    $insert_order = "insert into customer_orders(customer_id,due_imount,invoice_no,total_products,order_date,order_status)values('$cus_id','$sub_total','$invoice_no','$count_pro','$date','pending')";
    $run_order = mysqli_query($link, $insert_order);
    if ($run_order) {




        // Insertion into another table 


        $select_price_renieve = "select * from cart where ip_address = '$ip_add'";
        $run_price_revieve = mysqli_query($link, $select_price_renieve);
        while ($ok = mysqli_fetch_array($run_price_revieve)) {
            $quantity = $ok["qty"];
            $Product_id_indivitual = $ok["p_id"];
            if ($quantity == 0) {
                $insert_to_pending_order_data = "insert into pending_orders(customer_id,invoice_no,product_id,qty,order_status)values('$cus_id','$invoice_no','$Product_id_indivitual','1','$status')";
                $run_pending_order = mysqli_query($link, $insert_to_pending_order_data);
            } else {
                $insert_to_pending_order_data = "insert into pending_orders(customer_id,invoice_no,product_id,qty,order_status)values('$cus_id','$invoice_no','$Product_id_indivitual','$quantity','$status')";
                $run_pending_order = mysqli_query($link, $insert_to_pending_order_data);
            }


            $empty = "delete from cart where ip_address = '$ip_add'";
            $run_empty = mysqli_query($link, $empty);
            header("location:my_account.php?msg=success");         // this is it
        }


//        if($run_pending_order = mysqli_query($link,$insert_to_pending_order_data)){
//            // Delete Cart Data
//        $empty = "delete from cart where ip_address = '$ip_add'";
//        $run_empty = mysqli_query($link,$empty);
//        
//        
//        
//        
//        header("location:my_account.php?msg=success");
//        }else{
//            echo "error".mysqli_error($link);
//        }
    } else {
        echo " Error " . mysqli_error($link);
    }
} else {
    header("location:my_account.php");
}
?>	