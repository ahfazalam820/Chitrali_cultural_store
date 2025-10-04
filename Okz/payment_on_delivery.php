<?php require_once './panel_header.php'; ?>

<div class="container">
    <div class="row">
        

<?php
        if(isset($_GET["msg"])){
                if($_GET["msg"] == "payment_status"){
            echo '<div class="alert alert-warning alert-dismissible show" role="alert">
  <strong>Dear User!</strong> Check The Following Instruction for Delivery.?
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
            }
        }
?>
        
        
        <?php
            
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

    
    
    
    $get_cart = "select * from cart where ip_address = '$ip_add'";
    $run_cart = mysqli_query($link, $get_cart);
    while ($get_cart = mysqli_fetch_array($run_cart)) {
        $quantity_value = $get_cart["qty"];
        if ($quantity_value == 0) {

            $quantity_value = 1;
            $sub_total = $total;
        } else {

            $quantity_value = $quantity_value;
            $sub_total = $total * $quantity_value;         // Total Products Price
        }
    }
    
    
        
    
        ?>
        <div class="col-sm-8">
            
            
        
        
                <div class="main-page">
                    <h1 class="page-title">Delivery Information</h1>
                    <div class="page-content checkout-page">

                        <div class="box-border">
                            <div class="row">
                                <div class="col-sm-10">

                                    
                                    <?php 
                                        if(isset($_SESSION['employee_email']) && isset($_SESSION['employee_password'])){
                                            $email = $_SESSION["employee_email"];
                                              $pass = $_SESSION["employee_password"];
                                              
                                              $query = "select * from employees where email = '$email' and password = '$pass'";
                                              $run = mysqli_query($link,$query);
                                             $fetch =  mysqli_fetch_array($run);
                                              
                                                      
                                        }else{
                                            header("location:checkout.php");
                                        }
                                    ?>
                                    
                                    <form method="post" action="checkout.php">
                                           
                                        <p>Change Delivery Info <a href="my_account.php?editProfile" style="color: blue">Here</a></p>
                                        <label>Name</label>
                                        <input type="text" name="" value="<?php echo $fetch['name']; ?>" readonly>
                                        <label>Contact</label>
                                        <input type="text" name=""  value="<?php echo $fetch['contact']; ?>" disabled="">
                                        <label>Address</label>
                                        <input type="text" name=""  value="<?php echo $fetch['address']; ?>" disabled="">
                                         <label>Email</label>
                                        <input type="text" name=""  value="<?php echo $fetch['email']; ?>" disabled="">
                                        
                                        
                                        <!--<button class="button" name="login">Login</button>-->

                                        <br>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <div class="col-sm-4" style="margin-top: 70px">
          <div class="jumbotron">
              <small>Delivery Option</small> <br>
              <div style="border: 1px solid blue; border-radius: 5px; padding: 10px; overflow: hidden">
                  
             
              <div class="col-sm-2">
                  <i class="fa fa-check-circle" style="font-size: 23px; color: blue"></i>
              </div>
              
              <div class="col-sm-10">
                  <div>
                      <small style="font-weight: bold">RS. 59</small> <br>
                      <small style="font-weight: bold">Home  Delivery</small><br>
                      <small style="font-weight: bold">With In 5 to 6 Days</small>
                  </div>
              </div>
                   </div>
              <br>
              <small style="font-weight: bold">Total Product Price </small> : <small style="color: orange; font-weight: bold;   margin-left: 30px"><?php echo $sub_total; ?></small>
              <br> <br>
              
              <p><a  class="btn btn-primary btn-lg" href="placeOrder.php?customer_id=<?php echo $_GET['customer_id']; ?>" role="button">Proceed</a></p>
</div>
        </div>
            
    </div>
    </div>

<?php require_once './panel_footer.php'; ?>
