<?php require './panel_header.php'; ?>

        <style>
/*            body{
                background: skyblue;
            }*/
            
            .rating {
                display: flex;
                flex-direction: row-reverse;
                justify-content: center
            }

            .rating>input {
                display: none
            }

            .rating>label {
                position: relative;
                width: 1em;
                font-size: 6vw;
                color: #0069d9;
                cursor: pointer
            }

            .rating>label::before {
                content: "\2605";
                position: absolute;
                opacity: 0
            }

            .rating>label:hover:before,
            .rating>label:hover~label:before {
                opacity: 1 !important
            }

            .rating>input:checked~label:before {
                opacity: 1
            }

            .rating:hover>input:checked~label:before {
                opacity: 0.4
            }
        </style>


<?php if (isset($_SESSION["employee_email"]) and isset($_SESSION["employee_password"])) { ?>
    <h1 style="margin-left: 300px"> Rating on Product </h1>

    <?php
    //Getting specific user Id Start   
    $session_email = $_SESSION["employee_email"];
    $session_password = $_SESSION["employee_password"];

    $select_specific_user_query = "select * from employees where email = '$session_email' and password = '$session_password'";
    $select_specific_user_exe = mysqli_query($link,$select_specific_user_query);
    $select_specific_user_fetch = mysqli_fetch_array($select_specific_user_exe);
    $select_specific_user_id = $select_specific_user_fetch["id"];
    //Getting specific user Id end

    $product_id = $_GET["product_id"];

    // checking Rating start
    $select_rating = "select * from product_rating where product_id = '$product_id' and user_id = '$select_specific_user_id'";
    $exe_selected_rating = mysqli_query($link,$select_rating);
    $fetch_selected_rating = mysqli_fetch_array($exe_selected_rating);
    // checking Rating end
    // checking hotel start
    $selecting_product = $_GET["product_id"];

    $select_from_hotel_tbl = "select * from new_products where p_id = '$selecting_product'";
    $exe_from_hotel_tbl = mysqli_query($link, $select_from_hotel_tbl);
    $fetch_from_hotel_tbl = mysqli_fetch_array($exe_from_hotel_tbl);
    // checking hotel end

    if (mysqli_num_rows($exe_selected_rating) > 0) {
        ?>
    
       
    <?php
        if($fetch_selected_rating[3] == "Bad"){
            ?>
    <br>
                    <div class="rating" style="font-size: 30px">        
                        <input type="radio" name="rating" value="Excellent" id="5" disabled="" onclick="this.checked = false;" >
                <label for="5" >☆</label> <input type="radio" name="rating" value="Good" id="4"  onclick="this.checked = false;"  disabled="">
                <label for="4">☆</label> <input type="radio" name="rating" value="Ok" id="3"  disabled="" onclick="this.checked = false;" >
                <label for="3">☆</label> <input type="radio" name="rating" value="Poor" id="2"  disabled="" onclick="this.checked = false;" >
                <label for="2">☆</label> <input type="radio" name="rating" value="Bad" id="1" checked   disabled="" onclick="this.checked = false;" >         
                <label for="1" >☆</label>
            </div>
    <br><br>
            <?php
        }elseif($fetch_selected_rating[3] == "Poor"){
            ?>
    <br>
                    <div class="rating" style="font-size: 30px">        
                        <input type="radio" name="rating" value="Excellent" id="5" disabled="" onclick="this.checked = false;" >
                <label for="5" >☆</label> <input type="radio" name="rating" value="Good" id="4"  onclick="this.checked = false;"  disabled="">
                <label for="4">☆</label> <input type="radio" name="rating" value="Ok" id="3"  disabled="" onclick="this.checked = false;" >
                <label for="3">☆</label> <input type="radio" name="rating" value="Poor" id="2" checked  disabled="" onclick="this.checked = false;" >
                <label for="2">☆</label> <input type="radio" name="rating" value="Bad" id="1"   disabled="" onclick="this.checked = false;" >         
                <label for="1" >☆</label>
            </div>
    <br><br>
            <?php
            
        }elseif($fetch_selected_rating[3] == "Ok"){
            
               ?>
    <br>
                    <div class="rating" style="font-size: 30px">        
                        <input type="radio" name="rating" value="Excellent" id="5" disabled="" onclick="this.checked = false;" >
                <label for="5" >☆</label> <input type="radio" name="rating" value="Good" id="4"  onclick="this.checked = false;"  disabled="">
                <label for="4">☆</label> <input type="radio" name="rating" value="Ok" id="3" checked  disabled="" onclick="this.checked = false;" >
                <label for="3">☆</label> <input type="radio" name="rating" value="Poor" id="2"   disabled="" onclick="this.checked = false;" >
                <label for="2">☆</label> <input type="radio" name="rating" value="Bad" id="1"   disabled="" onclick="this.checked = false;" >         
                <label for="1" >☆</label>
            </div>
    <br><br>
            <?php
        }elseif($fetch_selected_rating[3] == "Good"){
            ?>
    <br>
                    <div class="rating" style="font-size: 30px">        
                        <input type="radio" name="rating" value="Excellent" id="5" disabled="" onclick="this.checked = false;" >
                <label for="5" >☆</label> <input type="radio" name="rating" value="Good" id="4" checked  onclick="this.checked = false;"  disabled="">
                <label for="4">☆</label> <input type="radio" name="rating" value="Ok" id="3"   disabled="" onclick="this.checked = false;" >
                <label for="3">☆</label> <input type="radio" name="rating" value="Poor" id="2"   disabled="" onclick="this.checked = false;" >
                <label for="2">☆</label> <input type="radio" name="rating" value="Bad" id="1"   disabled="" onclick="this.checked = false;" >         
                <label for="1" >☆</label>
            </div>
    <br><br>
            <?php
            
        }elseif($fetch_selected_rating[3] == "Excellent"){
            
            ?>
    <br>
                    <div class="rating" style="font-size: 30px">        
                        <input type="radio" name="rating" value="Excellent" id="5" disabled="" checked onclick="this.checked = false;" >
                <label for="5" >☆</label> <input type="radio" name="rating" value="Good" id="4"   onclick="this.checked = false;"  disabled="">
                <label for="4">☆</label> <input type="radio" name="rating" value="Ok" id="3"   disabled="" onclick="this.checked = false;" >
                <label for="3">☆</label> <input type="radio" name="rating" value="Poor" id="2"   disabled="" onclick="this.checked = false;" >
                <label for="2">☆</label> <input type="radio" name="rating" value="Bad" id="1"   disabled="" onclick="this.checked = false;" >         
                <label for="1" >☆</label>
            </div>
    <br><br>
            <?php
            
        }else{
            
        }
    ?>
    
        <div class="container">
            <div class="row">
                <div class="col-8 offset-2">
                    <div class="alert alert-success mt-5" role="alert">
                        <h4 class="alert-heading">Dear <span style="color: red"> User</span></h4>
                        <p>You Have Given Rating on This Product &nbsp;<span style="color: blue; font-weight: bold">[<?php echo $fetch_from_hotel_tbl["p_title"]; ?>]</span></p>
                        <hr>
                        <p class="mb-0">Your Rating is For This Product is  <span style="color: orange; font-weight: bold"><?php print_r($fetch_selected_rating[3]); ?> .</span></p>
                    </div>
                </div>
            </div>
        </div>
    
    <br><br><br><br><br><br>
        <?php
    } else {
        ?>

        <?php
        if (isset($_POST["give_rate"])) {

            //Getting specific user Id Start   
            $session_email = $_SESSION["employee_email"];
            $session_password = $_SESSION["employee_password"];

            $select_specific_user_query = "select * from employees where email = '$session_email' and password = '$session_password'";
            $select_specific_user_exe = mysqli_query($link, $select_specific_user_query);
            $select_specific_user_fetch = mysqli_fetch_array($select_specific_user_exe);
            $select_specific_user_id = $select_specific_user_fetch["id"];
            //Getting specific user Id end

            $product_id = $_GET["product_id"];
            $product_rating = $_POST['rating'];

            $query_for_rating = "insert into product_rating(product_id,user_id,product_rating)values('$product_id','$select_specific_user_id','$product_rating')";
            if ($exe_rating = mysqli_query($link, $query_for_rating)) {
                header("location:product_rating.php?product_id=$product_id");
            }
        }
        ?>
    <br>
        <form method="post" action="product_rating.php?product_id=<?php echo $_GET['product_id']; ?>">
            <div class="rating" style="font-size: 30px">        
                <input type="radio" name="rating" value="Excellent" id="5">
                <label for="5" >☆</label> <input type="radio" name="rating" value="Good" id="4">
                <label for="4">☆</label> <input type="radio" name="rating" value="Ok" id="3">
                <label for="3">☆</label> <input type="radio" name="rating" value="Poor" id="2">
                <label for="2">☆</label> <input type="radio" name="rating" value="Bad" id="1" checked>         
                <label for="1">☆</label>
            </div>
            <br><br>
            <input style="margin-left: 600px;" type="submit" name="give_rate" value="Give Rate Now" class="btn btn-primary">  
        </form>
        <h2 style="margin-left: 300px; margin-top: 20px">
            <span>Note :</span> <br>
            1 star  <span style="color: blue">Bad</span>  <br>
            2 star   <span style="color: blue">Poor</span>  <br>
            3 star  <span style="color: blue">Ok</span>     <br>
            4 star  <span style="color: blue">Good</span>    <br>
            5 star   <span style="color: blue">Excellent</span>  <br>
        </h2>
        <?php
    }
} else {
    ?>
    <div class="container">
        <div class="row mt-5">
            <div class="col-8 offset-2">
                <img src="assets/images/Please_log_in_image.png" style="margin-left: 250px;margin-bottom: 50px" width="30%" height="200px">
                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">Dear User!</h4>
                    <p>Please Login To make Rating Or Review Rating  On This Product .</p>
                    <hr>
                    <p class="mb-0">For Login Directly <a href="checkout.php">Login</a> Click On This Link</p>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<?php require './panel_footer.php'; ?>