<?php require_once './admin_header.php'; ?>
<div class="content">
    <div class="content">
        <div class="container-fluid">
            <div class="row">                  
                <div class="col-md-12">
                    <?php
                    if (isset($_GET["del_id"])) {
                        $del_id = $_GET['del_id'];
                        $del_query = "delete from employees where id  = '$del_id'";
                        $exe = mysqli_query($link, $del_query);
                        if ($exe) {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                              <strong>Dear Admin!</strong> User Has been deleted successFully
                                              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>';
                        } else {
                            echo " errro " . mysqli_error($link);
                        }
                    }
                    ?>
                    
                    <?php 
                    if (isset($_GET["block_id"])) {
                        $block_id = $_GET['block_id'];
                        $upd_query = "update employees set status = 2 where id = '$block_id'";
                        $upd_exe = mysqli_query($link, $upd_query);
                        if ($upd_exe) {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                              <strong>Dear Admin!</strong> User Has been Block 
                                              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>';
                        } else {
                            echo " errro " . mysqli_error($link);
                        }
                    }elseif(isset($_GET["active_id"])) {
                        $block_id = $_GET['active_id'];
                        $upd_query = "update employees set status = 1 where id = '$block_id'";
                        $upd_exe = mysqli_query($link, $upd_query);
                        if ($upd_exe) {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                              <strong>Dear Admin!</strong> User Has been Activated 
                                              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>';
                        } else {
                            echo " errro " . mysqli_error($link);
                        }
                    }
                    
                        ?>


                    <div class="card">
                        <div class="card-header card-header-primary card-header-icon">
                            <div class="card-icon">
                                <i class="fa fa-users fa-2x"></i>
                            </div>
                            <h4 class="card-title">All  Register  Users</h4>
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
                                            <th>Name</th>
                                            <th>Contact</th>
                                            <th>Address</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>Users Image</th>
                                            <th class="text-right">status</th>
                                            <th class="text-right">Delete</th>

                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $sel_product = "select * from employees";
                                        $sel_exe = mysqli_query($link, $sel_product);
                                        $sno = 1;
                                        while ($sel_fetch = mysqli_fetch_array($sel_exe)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $sno++; ?></td>
                                                <td><?php echo $sel_fetch[1]; ?></td>
                                                <td><?php echo $sel_fetch[2]; ?></td>
                                                <td><?php echo $sel_fetch[3]; ?></td>
                                                <td><?php
                                                    echo $sel_fetch[4];
                                                    ?></td>
                                                <td><?php
                                                    echo $sel_fetch[5];
                                                    ?></td>
                                                <td>
                                                    <img class="img" style="width: 100px; height: 100px; border-radius: 50%" src="../customer_images/<?php echo $sel_fetch[6]; ?>" />
                                                </td>

                                                <td class="text-right">
                                                    <?php 
                                                    if($sel_fetch[8] == 1){
                                                        ?>
                                                  
                                                    <a href="all_users_details.php?block_id=<?php echo $sel_fetch['0']?>" class="btn btn-warning btn-sm">Click To Block</a>
                                                                 <?php
                                                    }elseif($sel_fetch[8] == 2){
                                                        ?>
                                                         <a href="all_users_details.php?active_id=<?php echo $sel_fetch['0']?>" class="btn btn-success btn-sm">Click To Active</a>
                                                         <?php
                                                    }
                                                    
                                                    ?>
                                                    
                                                   
                                                   
                                                </td>
                                                <td>
                                                    <a href="all_users_details.php?del_id=<?php echo $sel_fetch['id']; ?>" onclick="return confirm('Are  you sure ! ')" class="btn btn-danger btn-sm">Delete</a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end content-->
                    </div>
                    <!--  end card  -->
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once './admin_footer.php'; ?>