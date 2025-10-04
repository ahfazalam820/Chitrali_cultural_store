<?php require_once './admin_header.php'; ?>
<div class="content">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 offset-1">
                    <form id="RegisterValidation" action="add_brand.php" method="post">
                        <div class="card ">
                            <div class="card-header card-header-warning card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-plus fa-2x"></i>
                                </div>
                                <h4 class="card-title">Add Brand Here</h4>
                            </div>
                            <div class="card-body ">
                                <?php
                                    if(isset($_POST["add_now"])){
                                            $b_name =  mysqli_real_escape_string($link,$_POST["b_name"]);
                                            $query_insert = "insert into brand(b_name)values('$b_name')";
                                            $exe_insert = mysqli_query($link,$query_insert);

                                            if($exe_insert){
                                                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                                <strong>Dear Admin!</strong> Brand Added SuccessFully.
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>';
                                            }else{

                                                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                                <strong>Dear Admin!</strong> Brand Add SuccessFully.
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                              </div>'.mysqli_error($link);
                                            }

                                    }
                                ?>
                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Brand Name *</label>
                                    <input type="text" name="b_name" class="form-control" id="exampleEmail" required="true">
                                </div>
                            </div>
                            <div class="card-footer text-right">                               
                                <button type="submit" name="add_now" class="btn btn-warning">Add Now</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div></div></div>

<?php require_once './admin_footer.php'; ?>