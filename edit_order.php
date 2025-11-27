<?php include('header.php'); ?>
<style>
.input-group-addon.beautiful input[type="checkbox"],
.input-group-addon.beautiful input[type="radio"] {
    display: none;
}
</style>
 <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="order.php">Orders</a></li>
        <li class="active">View all Order's</li>
        <li class="active">Edit Order's Detail</li>
      </ol>
    </section>
    
    

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
		<br><br>
        <div class="col-md-9">
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Edit Order's Detail</h3>
            </div>
            <!-- /.box-header -->
            <?php
			$order_id=$_GET['order_edit'];
            $sql="select * from `order` where id=$order_id";
			$query=mysql_query($sql);
			while($row=mysql_fetch_array($query))
			{
			$doctor_id=$row['doctor_id'];
			$product_id=$row['product_id'];
	        $agent_id=$row['agent_id'];
			$quantity=$row['quantity'];
			$booking_date=$row['booking_date'];
			$delivery_date=$row['delivery_date'];
			$status_idd=$row['status_id'];
			$pay_status_idd=$row['pay_status_id'];

			}
			
			
                               $sqll="select product_id,quantity from order_item where order_id='$order_id'";
							   $queryy=mysql_query($sqll);
							   while($roww=mysql_fetch_array($queryy))
							   {
							          $pro_id[]=$roww['product_id'];
								      $pro_quantity[$roww['product_id']]=$roww['quantity'];
							   }
							
			?>
            
            <!-- form start -->
            <form role="form" action="order_edit.php" method="post">
              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Select Doctor</label>
                  <select name="doctor" class="form-control" disabled>
                     	 <?php
                            $sql="select * from doctor;";
							$query=mysql_query($sql);
							while($row=mysql_fetch_array($query))
							{
								$doc_id=$row['id'];
							    $doctor=$row['name'];
							?>
                     <option value="<?php echo $doc_id; ?>" <?php if($doc_id==$doctor_id){ echo 'selected'; }?> ><?php echo $doctor; ?></option>
                  
                          <?php } ?>
                     </select>
                  <input type="hidden" class="form-control" id="order" name="order_id" placeholder="" value="<?php echo $order_id;?>" required>
                </div>
                
                <div class="form-group col-md-15">
                  <label for="exampleInputPassword1">Select Product</label>
				
				  <table id="example1" class="table table-bordered table-striped">
								<thead>
									<tr>
										<th class="col-sm-1 text-center">Sr. No.</th>
										<th class="col-sm-4 text-center">PRODUCTS</th>
										<th class="col-sm-2 text-center">ENTER QUANTITY</th>
										<th class="col-sm-1 text-center">SIZE</th>
										<th class="col-sm-2 text-center">SCHEME</th>
										<th class="col-sm-2 text-center">RATE &nbsp;(<span class="fa fa-rupee"></span>)</th>
									</tr>
								</thead>
								<tbody>
									   <?php 
										   $sql="select * from order_product where order_id='$order_id' order by name asc";
										   $query=mysql_query($sql);
										   $count = 1;
										   while($row=mysql_fetch_array($query))
										   {
											   $product_id=$row['product_id'];
											   $product_name=$row['name']; 
											   $quantity=$row['quantity']; 
											   $offer=$row['offer']; 
											   $rate=$row['rate'];
											   $size=$row['size'];
											
										?>
									<tr>
										<td>
											<?php echo $count;?>
										</td>
										<td>
											<span class="beautiful" style="text-align:left;">
												<!--input type="checkbox" name="product[]" value="<?php echo $product_id; ?>" <?php if(in_array($product_id,$pro_id)){ echo $c='checked';  
												} else { echo 'disabled'; } ?>--> &nbsp;<?php echo $product_name; ?>
											</span>
										</td>
										<td>
											<span class="" style="text-align:left;">
												<input type="text" class="form-control" name="quantity[<?php echo $product_id; ?>]" placeholder="Quantity" value="<?php if(in_array($product_id,$pro_id)){ echo $pro_quantity[$product_id]; } ?>" <?php if(!in_array($product_id,$pro_id)){echo 'disabled'; }?>>	
											</span>
										</td>
										<td>
											<span style="text-align:left;">
												 <?php echo $size; ?>
											</span>
										</td>
										<td>
											<span class=" " style="text-align:left;">
												 <?php echo $quantity; ?> + <span style="color:#ff0000;"><?php echo $offer; ?></span>
											</span>
										</td>
										<td>
											<span style="text-align:left;">
												 <?php echo number_format($rate,2,".",",");?>
											</span>
										</td>
									</tr>
										<?php
											$count++;
											}
										?>
								</tbody>
							</table>

                </div>
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Select Salesman/Admin</label>
                  <select name="agent" class="form-control" disabled>
                     <?php
                            $sql="select * from admin_login";
							$query=mysql_query($sql);
							while($row=mysql_fetch_array($query))
							{
								$age_id=$row['id'];
							    $agent=$row['name'];
							?>
                     <option value="<?php echo $age_id; ?>" <?php if($age_id==$agent_id){ echo 'selected'; }?>><?php echo $agent; ?></option>
                  
                          <?php } ?>
                  </select>
                </div>
				
				
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Booking Date</label>
                  <input type="text" class="form-control" id="datepicker" name="booking_date" placeholder="Enter Booking Date" value="<?php echo $booking_date; ?>" required disabled>
                </div>
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Delivery Date</label>
                  <input type="text" class="form-control" id="datepicker1" name="delivery_date" placeholder="Enter Delivery Date" value="<?php  echo $delivery_date; ?>" required readonly>
                </div>
              <!-- /.box-body -->
			  
			  <div class="form-group">
                  <label for="exampleInputEmail1">Select Order Status</label>
                  <select name="order" class="form-control">
                     <option>Select Order Status</option>
                         <?php 
						   $sql="select status_id,status from order_status;";
						   $query=mysql_query($sql);
						   while($row=mysql_fetch_array($query))
						   {
							   $status_id=$row['status_id'];
							   $status=$row['status']; 
						  ?>
   	                  <option value="<?php echo $status_id; ?>" <?php if($status_idd==$status_id){ echo 'selected'; }?> ><?php echo $status; ?></option>
                  
                       <?php } ?>
                   </select>
                </div>
				
				<div class="form-group">
                  <label for="exampleInputEmail1">Select Payment Status</label>
                  <select name="payment" class="form-control">
                     <option>Select Payment Status</option>
                         <?php 
						   $sqll="select pay_status_id,pay_status from payment_status;";
						   $queryy=mysql_query($sqll);
						   while($roww=mysql_fetch_array($queryy))
						   {
							   $pay_status_id=$roww['pay_status_id'];
							   $pay_status=$roww['pay_status']; 
						  ?>
   	                  <option value="<?php echo $pay_status_id; ?>" <?php if($pay_status_idd==$pay_status_id){ echo 'selected'; }?> ><?php echo $pay_status; ?></option>
                  
                       <?php } ?>
                   </select>
                </div>

              <div class="box-footer">
                <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT">
              </div>
            </form>
          </div>
          <!-- /.box -->

          <!-- Form Element sizes -->
          
          <!-- /.box -->

          

          <!-- Input addon -->
          
              <!-- /input-group -->
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

        </div>
        <!--/.col (left) -->
        <!-- right column -->
        <div class="col-md-6">
          <!-- Horizontal Form -->
          
          <!-- /.box -->
          <!-- general form elements disabled -->
                </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include('footer.php');?>

<script src="plugins/datepicker/bootstrap-datepicker.js"></script>
<!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>

  <script>
      $('#datepicker').datepicker({
       autoclose: true,
       format: "yyyy-mm-dd",
     });
  </script>
 
  <script>
      $('#datepicker1').datepicker({
       autoclose: true,
       format: "yyyy-mm-dd",
     });
  </script>
  
  <script>
$(function () {
    $('.input-group-addon.beautiful').each(function () {
        
        var $widget = $(this),
            $input = $widget.find('input'),
            type = $input.attr('type');
            settings = {
                checkbox: {
                    on: { icon: 'fa fa-check-circle-o' },
                    off: { icon: 'fa fa-circle-o' }
                },
                radio: {
                    on: { icon: 'fa fa-dot-circle-o' },
                    off: { icon: 'fa fa-circle-o' }
                }
            };
            
        $widget.prepend('<span class="' + settings[type].off.icon + '"></span>');
            
        $widget.on('click', function () {
            $input.prop('checked', !$input.is(':checked'));
            updateDisplay();
        });
            
        function updateDisplay() {
            var isChecked = $input.is(':checked') ? 'on' : 'off';
                
            $widget.find('.fa').attr('class', settings[type][isChecked].icon);
                
            //Just for display
            isChecked = $input.is(':checked') ? 'checked' : 'not Checked';
            //$widget.closest('.input-group').find('input[type="text"]').val('Input is currently ' + isChecked)
        }
        
        updateDisplay();
    });
});

$(function () {
    //$("#example1").DataTable();
  });
</script>