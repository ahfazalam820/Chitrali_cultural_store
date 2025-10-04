<?php require_once './admin_header.php'; ?>

<div class="content">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 offset-1">
                    <form id="RegisterValidation" action="add_vouchers.php" method="post">
                        <div class="card ">
                            <div class="card-header card-header-info card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-plus fa-2x"></i>
                                </div>
                                <h4 class="card-title">Add Voucher Here</h4>
                            </div>
                            <div class="card-body ">
                                
                                <?php
                                    if(isset($_POST["add_now"])){
                                            $name = mysqli_real_escape_string($link,$_POST["name"]);
                                            $account_no = mysqli_real_escape_string($link,$_POST["account_no"]);
                                            $branch_code = mysqli_real_escape_string($link,$_POST["branch_code"]);
                                            $branch_name = mysqli_real_escape_string($link,$_POST["branch_name"]);
                                            $self_name = mysqli_real_escape_string($link,$_POST["self_name"]);
                                            $mobile_no = mysqli_real_escape_string($link,$_POST["mobile_no"]);
                                            $nic = mysqli_real_escape_string($link,$_POST["nic"]);
                                            
                                            
                                            $query_insert = "insert into vouchers_data(bank_name,account_no,branch_code,branch_name,Nic_no,Mobile_no,Name)values('$name','$account_no','$branch_code','$branch_name','$nic','$mobile_no','$self_name')";
                                            $exe_insert = mysqli_query($link,$query_insert);

                                            if($exe_insert){
                                                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                <strong>Dear Admin!</strong> Categories Added SuccessFully.
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>';
                                            }else{

                                                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                <strong>Dear Admin!</strong> Categories Add SuccessFully.
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                              </div>'.mysqli_error($link);
                                            }

                                    }
                                ?>
                                <h4>Add Bank Details Here</h4>
                                <div class="form-group">
                                    <label for="a" class="bmd-label-floating">  Bank Name *</label>
                                    <input type="text" name="name" class="form-control" id="a" required="true">
                                </div>
                                
                                <div class="form-group">
                                    <label for="b" class="bmd-label-floating">  Account No *</label>
                                    <input type="number" name="account_no" class="form-control" id="b" required="true">
                                </div>
                                
                                 <div class="form-group">
                                    <label for="c" class="bmd-label-floating">  Branch Code *</label>
                                    <input type="number" name="branch_code" class="form-control" id="c" required="true">
                                </div>
                                
                                <div class="form-group">
                                    <label for="d" class="bmd-label-floating">  Branch Name *</label>
                                    <input type="text" name="branch_name" class="form-control" id="d" required="true">
                                </div>
                              
                               
                                <br>
                                <h3>EasyPaise , jazzcash Details , Upaisa</h3>
                                
                                <div class="form-group">
                                    <label for="d" class="bmd-label-floating">  Name *</label>
                                    <input type="text" name="self_name" class="form-control" id="d" required="true">
                                </div>
                                 <div class="form-group">
                                    <label for="d" class="bmd-label-floating">  Mobile No *</label>
                                    <input type="number" name="mobile_no" class="form-control" id="d" required="true">
                                </div>
                                <div class="form-group">
                                    <label for="d" class="bmd-label-floating">  NIC *</label>
                                    <input type="number" name="nic" class="form-control" id="d" required="true">
                                </div>
                            </div>
                            <div class="card-footer text-right">                               
                                <button type="submit" name="add_now" class="btn btn-info">Add Now</button>
                            </div>
                            
                        </div>
                    </form>
                </div>
            </div>

        </div></div></div>

<?php require_once './admin_footer.php'; ?>