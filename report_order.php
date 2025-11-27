<?php include('header.php'); ?>
 <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Order Report
      </h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="order.php">Reports</a></li>
        <li class="active">Order Report</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box">
            <!-- /.box-header -->
            <div class="box-body">
                <form method="post">
                <div class="col-md-6">
                <div class="form-group">
                  <label for="exampleInputEmail1">Select Doctor</label>
                  <select name="doctor" class="form-control">
                     <option value="">Select Doctor Name</option>
                         <?php 
						   $sql="select id,name from doctor;";
						   $query=mysql_query($sql);
						   while($row=mysql_fetch_array($query))
						   {
							   $doctor_id=$row['id'];
							   $doctor_name=$row['name']; 
						  ?>
   	                  <option value="<?php echo $doctor_id; ?>" <?php if(isset($_POST['doctor']) and $_POST['doctor'] !== '' and $_POST['doctor'] == $doctor_id) { echo "selected";}?>><?php echo $doctor_name; ?></option>
                  
                       <?php } ?>
                   </select>
                </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="exampleInputPassword1">Select Salesman/Admin</label>
                        <select name="agent"  class="form-control">
                           <option value="">Select Agent Name</option>
                           <option value="1">Admin</option>
                               <?php 
                                 $sql="select id,name from admin_login where role='agent'";
                                 $query=mysql_query($sql);
                                 while($row=mysql_fetch_array($query))
                                 {
                                     $agent_id=$row['id'];
                                     $name=$row['name']; 
                                ?>
                            <option value="<?php echo $agent_id;?>" <?php if(isset($_POST['agent']) and $_POST['agent'] !== '' and $_POST['agent'] == $agent_id) { echo "selected";}?>><?php echo $name; ?></option>

                             <?php } ?>
                        </select>
                      </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputPassword1">Select Start Date</label>
                      <input type="text" class="form-control" id="start_date" name="start_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_POST['start_date']) and $_POST['start_date'] !== '') { echo $_POST['start_date'];}?>" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputPassword1">Select End Date</label>
                      <input type="text" class="form-control" id="end_date" name="end_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_POST['end_date']) and $_POST['end_date'] !== '') { echo $_POST['end_date'];}?>" readonly>
                    </div>
                </div>
                  <div class="form-group">
                      <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT">
                  </div>
                  </form>
                <div class="col-md-12">
                <?php
                $sql="select * from `order` WHERE id <> 0 AND(status_id = 2 OR status_id = 3 OR status_id = 4)";
				if($userrole == 'agent')
				{
					$sql .=' AND agent_id='.$userid;
				}
                if(isset($_POST['doctor']) and $_POST['doctor'] !== '') {
                      $sql .=' AND doctor_id='.$_POST['doctor'];
                }
                if(isset($_POST['agent']) and $_POST['agent'] !== '') {
                      $sql .=' AND agent_id='.$_POST['agent'];
                }
                if(isset($_POST['start_date']) and $_POST['start_date'] !== '') {
                      $sql .=" AND booking_date >= '".$_POST['start_date']."'";
                }
                if(isset($_POST['end_date']) and $_POST['end_date'] !== '') {
                      $sql .=" AND booking_date <= '".$_POST['end_date']."'";
                }

				$result=mysql_query($sql);
                if (mysql_num_rows($result) > 0) {
				    $order_list = array();
				    $quantity_list = array();
                    $total_product_count =  0 ;
                    $total_amount =  0 ;
                  
                    while($row=mysql_fetch_array($result))
                    {
                      $order_list[] = $row['id'];
                    }
                    $order_list = implode(',', $order_list);
                  
                    $sql= "SELECT * FROM order_item WHERE order_id IN($order_list)";
                    $result=mysql_query($sql);
                  
                    $total_product_count = 0;
                  
                    while($row=mysql_fetch_array($result))
                    {
                        $total_product_count += $row['quantity'];
                        $product_sql= "SELECT * FROM order_product WHERE order_id = ".$row['order_id']." AND product_id = ".$row['product_id'];
                        
						$product_result = mysql_query($product_sql);
                        $product_row = mysql_fetch_array($product_result);
                        $total_amount += $product_row['rate']*$row['quantity'];
                    }
                ?>
                <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputPassword1">Total No. Of Products:</label>&nbsp;&nbsp;<?php echo $total_product_count?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                      <label for="exampleInputPassword1">Total Amount:&nbsp; <span class="fa fa-rupee"></span></label>&nbsp;<?php echo number_format($total_amount,2,".",",");?>
                    </div>
                </div>
                <?php 
                }
                ?>
                </div>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
				<th>Id</th>
				<th>Order Id</th>
				<th>Doctor Name</th>
				<th>Agent Name</th>
				<th>Booking Date</th>
				<th>Delivery Date</th>
				<th>Order Status</th>
				<th>Payment Status</th>
				<th>Total Payment(<span class="fa fa-rupee"></span>)</th>
				<th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php
				$a=1;
				$sql="select * from `order` WHERE id <> 0 AND(status_id = 2 OR status_id = 3 OR status_id = 4)";
				if($userrole == 'agent')
				{
					$sql .=' AND agent_id='.$userid;
				}
                if(isset($_POST['doctor']) and $_POST['doctor'] !== '') {
                      $sql .=' AND doctor_id='.$_POST['doctor'];
                }
                if(isset($_POST['agent']) and $_POST['agent'] !== '') {
                      $sql .=' AND agent_id='.$_POST['agent'];
                }
                if(isset($_POST['start_date']) and $_POST['start_date'] !== '') {
                      $sql .=" AND booking_date >= '".$_POST['start_date']."'";
                }
                if(isset($_POST['end_date']) and $_POST['end_date'] !== '') {
                      $sql .=" AND booking_date <= '".$_POST['end_date']."'";
                }

				$result=mysql_query($sql);
				
                if (mysql_num_rows($result) > 0) {
				while($row=mysql_fetch_array($result))
				{
					
					$id=$row['id'];
					
					$doctor_id=$row['doctor_id'];
					$sqll="select name from doctor where id='$doctor_id'";
					$queryy=mysql_query($sqll);
					$roww=mysql_fetch_array($queryy);
				    $doctor=$roww['name'];
					
					$product_id=$row['product_id'];
					$sqll="select name from product where id='$product_id'";
					$queryy=mysql_query($sqll);
					$roww=mysql_fetch_array($queryy);
				    $product=$roww['name'];
					
					$agent_id=$row['agent_id'];
					$sqll="select name from admin_login where id='$agent_id'";
					$queryy=mysql_query($sqll);
					if($queryy)
					{
					$roww=mysql_fetch_array($queryy);
					$agent=$roww['name'];
					}
					else
					{
						$agent="Admin";
					}
					
					$quantity=$row['quantity'];
					$booking_date=$row['booking_date'];
					$delivery_date=$row['delivery_date'];
					
				    $status_id=$row['status_id'];
					$sql2="select * from order_status where status_id='$status_id'";
					$queryy2=mysql_query($sql2);
					$rows2=mysql_fetch_assoc($queryy2);
					$status=$rows2['status'];
					
					$pay_status_id=$row['pay_status_id'];
				    $sql3="select * from payment_status where pay_status_id='$pay_status_id'";
					$queryy3=mysql_query($sql3);
					$rows3=mysql_fetch_assoc($queryy3);
					$pay_status=$rows3['pay_status'];
					
					$total_amount_sql = "SELECT SUM(order_product.rate*order_item.quantity) as total_amount FROM order_product, order_item WHERE order_product.order_id = ".$id." AND order_item.order_id = ".$id." AND order_item.product_id = order_product.product_id GROUP by order_item.order_id";
					
					$total_amount_result = mysql_query($total_amount_sql);
					$total_amount_row = mysql_fetch_assoc($total_amount_result);
					
				?>
                <tr>
					<td><?php echo $a; ?></td>
					<td>KDC-<?php echo $id; ?></td>
					<td><?php echo $doctor; ?></td>
					<td><?php echo $agent; ?></td>
                    <td><?php echo $booking_date; ?></td>
                    <td><?php echo $delivery_date; ?></td>
					<?php if($status=='Pending') { ?> <td style="color:red;"><?php echo $status; ?></td> <?php  } else { ?> <td><?php echo $status; ?></td> <?php } ?>
					<?php if($pay_status=='Un-Paid') { ?> <td style="color:red;"><?php echo $pay_status; ?></td> <?php } else { ?> <td><?php echo $pay_status; ?></td> <?php } ?>
		            <td><?php echo number_format($total_amount_row['total_amount'],2,".",","); ?></td>
					<td>
						<a href="order_view.php?order_view=<?php echo $id; ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-eye" aria-hidden="true"></i>
						view</a> 
					  <?php if($userrole=='admin') 
					  {  ?>
						<!--a href="edit_order.php?order_edit=<?php echo $id; ?>" target="_blank" class="btn btn-primary btn-sm"> <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
Edit</a-->  
						<!--a href="delete_order.php?order_delete=<?php?>" class="btn btn-primary btn-sm"> <i class="fa fa-trash" aria-hidden="true"></i-->
</a>
 
               <?php } ?>
					</td>

                </tr>
                <?php $a++; }
                }
              ?>
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  
  
 <?php include('footer.php'); ?>
 <!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>

  <!-- bootstrap datepicker -->
<script src="plugins/datepicker/bootstrap-datepicker.js"></script>
<!-- page script -->

<script>
      $('#start_date').datepicker({
       autoclose: true,
       format: "yyyy-mm-dd",
     });
  
      $('#end_date').datepicker({
       autoclose: true,
       format: "yyyy-mm-dd",
     });
  
  $(function () {
    $("#example1").DataTable();
  });
</script>
