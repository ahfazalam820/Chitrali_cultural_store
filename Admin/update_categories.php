<?php require_once './admin_header.php'; ?>
<div class="content">
  <div class="content">
    <div class="container-fluid">



    <div class="row">
                <div class="col-md-10 offset-1">
                    <form id="RegisterValidation" action="update_categories.php?upd_id=<?php echo $_GET['upd_id']; ?>" method="post">
                        <div class="card ">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-edit fa-2x"></i>
                                </div>
                                <h4 class="card-title">Update Categories Here</h4>
                            </div>
                            <div class="card-body ">
                                <?php 
                                    if(isset($_POST["update_btn"])){
                                      $upd_select_id = $_GET["upd_id"];
                                      $update_category_name = $_POST['u_name'];
                                      $upd_record = "update categories set c_name = '$update_category_name' where c_id = '$upd_select_id'";
                                       if(mysqli_query($link,$upd_record)){
                                        header("location: edit_categories.php?msg=update_record");
                                       }else{
                                           echo "Error ".mysqli_error($link);
                                       }     

                                    }
                                
                                ?>

                                <?php
                                            $id = $_GET["upd_id"];
                                            $Selection_update = "select * from categories where c_id = '$id'";
                                            $Select_exe = mysqli_query($link,$Selection_update);
                                           $fetch_update =  mysqli_fetch_array($Select_exe);
                                ?>
                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Enter New Category Name *</label>
                                    <input type="text" name="u_name" value="<?php echo $fetch_update['c_name']; ?>" class="form-control" id="exampleEmail" required="true">
                                </div>
                            </div>
                            <div class="card-footer text-right">                               
                                <button type="submit" name="update_btn" class="btn btn-success">Update Now</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


    
    </div>
  </div>
</div>

<?php require_once './admin_footer.php' ?>