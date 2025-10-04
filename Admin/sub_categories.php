<?php require_once './admin_header.php'; ?>
    <div class="content">
        <div class="container-fluid">
            <div class="row"> 
                <div class="col-md-4">
                        
                    <?php
                        if(isset($_GET["sub_category_update_id"])){
                            ?>
                    
                    
                    <?php 
                                    if(isset($_POST["update_now"])){ 
                                      $sub_category_update_id = $_GET["sub_category_update_id"];
                                      $sub_c_upd_name = $_POST['sub_c_upd_name'];
                                      $upd_record = "update sub_categories set sub_category_name = '$sub_c_upd_name' where id = '$sub_category_update_id'";
                                       if(mysqli_query($link,$upd_record)){
                                        header("location:sub_categories.php?sub_cat_id=".$_GET['sub_cat_id']);
                                       }else{
                                           echo "Error ".mysqli_error($link);
                                       }     
                                    }
                                
                                ?>
                    
                    
                    <?php
                                            $sub_id = $_GET["sub_category_update_id"];
                                            $sub_query = "select * from sub_categories where id = '$sub_id'";
                                            $sub_cat_exe = mysqli_query($link,$sub_query);
                                           $sub_fetch_update =  mysqli_fetch_array($sub_cat_exe);
                                ?>
                    
                    <form id="RegisterValidation" action="sub_categories.php?sub_category_update_id=<?php echo $_GET['sub_category_update_id']; ?>&sub_cat_id=<?php echo $_GET['sub_cat_id']; ?>" method="post">
                        <div class="card ">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-edit fa-2x"></i>
                                </div>
                                <h4 class="card-title">Update Sub Category Here</h4>
                            </div>
                            <div class="card-body ">
                               
                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating">Sub Category Name *</label>
                                    <input type="text" name="sub_c_upd_name" value="<?php echo $sub_fetch_update['sub_category_name']; ?>" class="form-control" id="exampleEmail" required="true">
                                </div>
                            </div>
                            <div class="card-footer text-right">                               
                                <button type="submit" name="update_now" class="btn btn-success">Update Now</button>
                            </div>
                        </div>
                    </form>
                                <?php
                    
                        }else{
                    ?>
                    
                    
                     <?php
                                if (isset($_POST["add_now"])) {
                                    $category_id = $_GET["sub_cat_id"];
                                    
                                    $sub_c_name = mysqli_real_escape_string($link, $_POST["sub_c_name"]);
                                    $query_insert = "insert into sub_categories(category_id,sub_category_name)values('$category_id','$sub_c_name')";
                                    $exe_insert = mysqli_query($link, $query_insert);
//
                                    if ($exe_insert) {
                                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                <strong>Dear Admin!</strong>Sub Categories Added SuccessFully.
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>';
                                    } else {

                                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                <strong>Dear Admin!</strong> Categories Add SuccessFully.
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                              </div>' . mysqli_error($link);
                                    }
//
                                }
                                ?>
                    <form id="RegisterValidation" action="sub_categories.php?sub_cat_id=<?php echo $_GET['sub_cat_id']; ?>" method="post">
                        <div class="card ">
                            <div class="card-header card-header-info card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-plus fa-2x"></i>
                                </div>
                                <h4 class="card-title">Add Sub Category Here</h4>
                            </div>
                            <div class="card-body ">
                               
                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating">Sub Category Name *</label>
                                    <input type="text" name="sub_c_name" class="form-control" id="exampleEmail" required="true">
                                </div>
                                
                            </div>
                            <div class="card-footer text-right">                               
                                <button type="submit" name="add_now" class="btn btn-info">Add Now</button>
                            </div>
                        </div>
                    </form>
                        <?php } ?>
                </div>


                <div class="col-md-8">

                    <?php
                    if (isset($_GET["sub_category_del"]) && isset($_GET['sub_cat_id'])) {
                        $sub_category_del_id = $_GET["sub_category_del"];
                        $sub_category_query = "delete from sub_categories where id = '$sub_category_del_id'";
                        if (mysqli_query($link,$sub_category_query)) {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Dear Admin!</strong> Sub Category Deleted SucessFully
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>';
                        } else {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Dear Admin!</strong> Category Not Deleted SucessFully
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>' . mysqli_error($link);
                        }
                    }
                    ?>


                    <?php
//                    if (isset($_GET["msg"])) {
//                        if ($_GET["msg"] == "update_record") {
//                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
//                                                <strong>Dear Admin!</strong> Categories Updated SuccessFully.
//                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
//                                                  <span aria-hidden="true">&times;</span>
//                                                </button>
//                                              </div>';
//                        }
//                    }
                    ?>


                    <div class="card">
                        <div class="card-header card-header-primary card-header-icon">
                            <div class="card-icon">
                                <i class="material-icons">assignment</i>
                            </div>
                            <h4 class="card-title">All Sub Categories</h4>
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
                                            <th>Add/Edit Sub_Category</th>
                                            <th class="disabled-sorting text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Sub Category</th>

                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        $cat_id =  $_GET["sub_cat_id"];
                                        $sel_categories = "select * from sub_categories where category_id = '$cat_id'";
                                        $sel_exe = mysqli_query($link, $sel_categories);
                                        $sno = 1;
                                        if(mysqli_num_rows($sel_exe) > 0){
                                        while ($sel_fetch = mysqli_fetch_array($sel_exe)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $sno++; ?></td>
                                                <td><?php echo $sel_fetch["sub_category_name"]; ?></td>
                                                <td class="text-right">
                                                    <a href="sub_categories.php?sub_category_update_id=<?php echo $sel_fetch['id'];  ?>&sub_cat_id=<?php echo $_GET['sub_cat_id']; ?>" class="btn btn-link btn-warning btn-just-icon"><i class="material-icons">dvr</i></a>
                                                    <a href="sub_categories.php?sub_category_del=<?php echo $sel_fetch['id'];  ?>&sub_cat_id=<?php echo $_GET['sub_cat_id']; ?>" class="btn btn-link btn-danger btn-just-icon"><i class="material-icons">close</i></a>
                                                </td>
                                            </tr>
                                        <?php } }else{
                                            ?>
                                            <tr style="text-align: center">
                                                <td colspan="3">--- NO Sub Categories Added ---</td>
                                               
                                            </tr>
                                                <?php }
                                            ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end content-->
                    </div>
                    <!--  end card  -->
                </div>
                <!-- end col-md-12 -->


            </div>
        </div>
    </div>

<?php require_once './admin_footer.php'; ?>