<?php
    require_once './connection.php';
    
    ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>vauchor</title>
  <style>
 table{
	  border: 3px double black;
	  border-collapse: collapse;
	  width: 50%;
	  text-align: left;
	  background-color: antiquewhite;
	  margin: auto;
	  margin-top: 100px;

 }
 th{
	border: 3px double black;
	height: 100px;
	width: 200px;
	font-weight: bolder;
	 text-transform: capitalize;
	 font-size: larger;

 }
 .a{
	 text-align: center;
	 height: 40px;
	 font-weight: bolder;
	 text-transform: capitalize;
	 font-size: larger;
	
 }
 td{
	 border-bottom:3px double black; 
	 text-align: left;
	 font-weight: bolder;
	 text-transform: capitalize;
 }
  </style>
</head>
<body>

	
		<table >
                     <?php
                    $sel_vou = "select * from vouchers_data";
                    $sel_exe = mysqli_query($link,$sel_vou);
                   
                    $sel_fetch = mysqli_fetch_array($sel_exe);
                    ?>
			<tr>
				<th class="a" colspan="5">using offline payment methods</th>
				
			  </tr>

			  <tr >
                              <th>bank details </th>
				<td>bank name: <b> <?php echo $sel_fetch['bank_name'] ?> </b> <br>
					 account no: <b> <?php echo $sel_fetch['account_no'] ?> </b><br>
					 branch code: <?php echo $sel_fetch['branch_code'] ?> <br>
					 branch name: <?php echo $sel_fetch['branch_name'] ?><br>
					
				       </td>
				
			  </tr>

			  <tr>
				<th>easy paisa</th>
				
				<td> 
					 nic no: <?php echo $sel_fetch['Nic_no'] ?><br>
					 mobile no: <?php echo $sel_fetch['Mobile_no']; ?><br>
					 name: <?php echo $sel_fetch['Name']; ?><br>
					
				       </td>
				
				
			  </tr>
			  
			  
			</table>
	

</body>
</html>