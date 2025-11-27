<?php include('header.php'); ?>
 <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        View all Order's
      </h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="order.php">Orders</a></li>
        <li class="active">View all Order's</li>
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
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
				<th>Id</th>
				<th>Order Id</th>
				<th>Doctor Name</th>
                <?php
                if($userrole=='admin'){
                ?>
				<th>Agent Name</th>
                <?php
                }
                ?>
				<th>Booking Date</th>
				<th>Delivery Date</th>
				<th>Order Status</th>
				<th>Payment Status</th>
				<th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				$a=1;
				$sql="select * from `order` order by id DESC";
				if($userrole == 'agent')
				{
					$sql .=' where agent_id='.$userid;
				}
				$result=mysql_query($sql);
				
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
					
				?>
                <tr>
					<td><?php echo $a; ?></td>
					<td>KDC-<?php echo $id; ?></td>
					<td><?php echo $doctor; ?></td>
                    <?php
                    if($userrole=='admin'){
                    ?>
					<td><?php echo $agent; ?></td>
                    <?php
                    }
                    ?>
                    <td><?php echo $booking_date; ?></td>
                    <td><?php echo $delivery_date; ?></td>
					<?php if($status=='Pending') { ?> <td style="color:red;"><?php echo $status; ?></td> <?php  } else { ?> <td><?php echo $status; ?></td> <?php } ?>
					<?php if($pay_status=='Un-Paid') { ?> <td style="color:red;"><?php echo $pay_status; ?></td> <?php } else { ?> <td><?php echo $pay_status; ?></td> <?php } ?>
		        
					<td class="btn-group-vertical">
						<a href="order_view.php?order_view=<?php echo $id; ?>" class="btn btn-primary btn-sm"><i class="fa fa-eye" aria-hidden="true"></i>
						view</a> <br>
					  <?php if($userrole=='admin') 
					  {  ?>
						<a href="edit_order.php?order_edit=<?php echo $id; ?>" class="btn btn-primary btn-sm"> <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
Edit</a>  
						<!--a href="delete_order.php?order_delete=<?php?>" class="btn btn-primary btn-sm"> <i class="fa fa-trash" aria-hidden="true"></i-->
</a>
 
               <?php } ?>
					</td>

                </tr>
                <?php $a++; } ?>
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
<!-- page script -->
<script>
  $(function () {
    $("#example1").DataTable();
  });
</script>
