<?php include('header.php'); ?>
 <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Product Report
      </h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="report_product.php">Reports</a></li>
        <li class="active">Product Report</li>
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
				    $product_list = array();
				    $quantity_list = array();
                    $total_amount =  array();
                  
                    while($row=mysql_fetch_array($result))
                    {
                      $order_list[] = $row['id'];
                    }
                    $order_list = implode(',', $order_list);
                    $sql= "SELECT * FROM order_item WHERE order_id IN($order_list)";
                    $result=mysql_query($sql);
                    while($row=mysql_fetch_array($result))
                    {
                        $product_list[] = $row['product_id'];
                        $quantity_list[$row['product_id']] = $row['quantity'];
                    }
                  
                    $sql= "SELECT * FROM order_product WHERE order_id IN($order_list)";
                    $result=mysql_query($sql);
                    while($row=mysql_fetch_array($result))
                    {
                        $total_amount[$row['product_id']] += $row['rate']*$quantity_list[$row['product_id']];
                    }
                }
                ?>
                </div>
				<div class="col-md-4">
                    <div class="form-group">
                      <label for="exampleInputPassword1">Total Product Sold:</label>&nbsp;&nbsp;<span id="total_no_of_products"></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                      <label for="exampleInputPassword1">Total Amount:&nbsp; <span class="fa fa-rupee"></span></label>&nbsp;&nbsp;<span id="total_amount"></span>
                    </div>
                </div>
				<div class="col-md-4">
                    <div class="form-group">
                      <label for="exampleInputPassword1">Total Incentive:&nbsp; <span class="fa fa-rupee"></span></label>&nbsp;&nbsp;<span id="total_incentive"></span>
                    </div>
                </div>
              <table id="example" class="table table-bordered table-striped">
                <thead>
                <tr>
				<th>Id</th>
				<th>Product Name</th>
				<th>Size</th>
				<th>Total Product Sold</th>
				<th>Total Amount&nbsp;(<span class="fa fa-rupee"></span>)</th>
				<th>Total Incentive&nbsp;(<span class="fa fa-rupee"></span>)</th>
                </tr>
                </thead>
                <tbody>
				<?php
				$a=1;
                if(count($product_list) > 0) {
                    $sql="select * from `product` WHERE id <> 0 AND id IN(".implode(',', $product_list).")";
                   
                    $result=mysql_query($sql);

                    if (mysql_num_rows($result) > 0) {
                    while($row=mysql_fetch_array($result))
                    {
                 ?> 
                    <tr>
                        <td><?php echo $a; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['size']; ?></td>
                        <td><?php
                              $total_quantity_list = $total_quantity_list + $quantity_list[$row['id']]; 						
						      echo $quantity_list[$row['id']]; ?>
						</td>
                        <td class="text-right"><?php
                              $total_total_amount=$total_total_amount + $total_amount[$row['id']];						
						      echo number_format($total_amount[$row['id']],2,".",","); ?>
						</td>  
                            						
						<td class="text-right">
						   <?php 
						       $insentive = ($total_amount[$row['id']] / 100) * $row['insentive'];
						       $total_insentive = $total_insentive + $insentive;
							   echo number_format($insentive,2,".",","); 
                           ?>
						</td>
                    </tr>
                    <?php $a++; }
                    }
                }
              ?>
<!--
			    <tr>
				<td colspan="3" class="text-right"><b>Total Figures</b></td>
				<td class="text-right"><b><?php echo $total_quantity_list;?></b></td>
				<td class="text-right"><b><?php echo number_format($total_total_amount,2,".",",");?></b></td>
				<td class="text-right"><b><?php echo number_format($total_insentive,2,".",",");?></b></td>
				</tr>
-->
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
    $("#example").DataTable();
  });
  
  $("#total_no_of_products").html('<?php echo $total_quantity_list;?>');
  $("#total_amount").html('<?php echo number_format($total_total_amount,2,".",",");?>');
  $("#total_incentive").html('<?php echo number_format($total_insentive,2,".",",");?>');
</script>
