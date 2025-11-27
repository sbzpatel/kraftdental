<?php include('header.php'); 
echo $_SESSION['order'];
?>
 <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
<style>
.input-group-addon.beautiful input[type="checkbox"],
.input-group-addon.beautiful input[type="radio"] {
    display: none;
}
</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">	
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="order.php">Orders</a></li>
        <li class="active">Add New Order</li>
      </ol>
    </section>
    
    
<br>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-9">
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Add New Order</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" id="order_form" action="order_add.php" method="post">
              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Select Doctor</label>
                  <select name="doctor" id="doctor_id" class="form-control" required>
                     <option value="" disabled selected>Select Doctor Name</option>
                         <?php 
						   $sql="select id,name from doctor order by name ASC;";
						   $query=mysql_query($sql);
						   while($row=mysql_fetch_array($query))
						   {
							   $doctor_id=$row['id'];
							   $doctor_name=$row['name']; 
						  ?>
   	                  <option value="<?php echo $doctor_id; ?>"><?php echo $doctor_name; ?></option>
                  
                       <?php } ?>
                   </select>
                </div>
                
                <div class="form-group">
				
				    <div class="form-group">
                      <label for="exampleInputPassword1">Select Product</label>
                    </div>
				  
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
                                        if(!isset($_SESSION['order']))
                                        {										
										   $sql="select * from product order by name asc;";
										   $query=mysql_query($sql);
										   $count = 1;
										   while($row=mysql_fetch_array($query))
										   {
											   $product_id=$row['id'];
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
												<input type="checkbox" name="product[]" value="<?php echo $product_id; ?>" > &nbsp;&nbsp; <?php echo $product_name;?>
											</span>
										</td>
										<td>
											<span class="" style="text-align:left;">
												<input type="text" class="form-control" name="quantity[<?php echo $product_id; ?>]" placeholder="Quantity">	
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
												 <?php echo number_format($rate,2,".",","); ?>
											</span>
										</td>
									</tr>
										<?php
											$count++;
											}
										?>
								
								
								        <?php 
										}
										else
										{
										    foreach($_SESSION['order'] as $product_order_id => $product_quantity)
											{
											     $sql="select * from product where id='$product_order_id'";
												 $query=mysql_query($sql);
											
										
										   $count = 1;
										   while($row=mysql_fetch_array($query))
										   {
											   $product_id=$row['id'];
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
												<input type="checkbox" name="product[]" value="<?php echo $product_id; ?>"> &nbsp;<?php echo $product_name; ?>
											</span>
										</td>
										<td>
											<span class="" style="text-align:left;">
												<input type="text" class="form-control" name="quantity[<?php echo $product_id; ?>]" placeholder="Quantity" value="<?php if(isset($_SESSION['order'])){ echo $product_quantity; }?>">	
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
												 <?php echo $rate; ?>/-
											</span>
										</td>
									</tr>
										<?php
											$count++;
											}
										}
										?>
								</tbody>
								<?php } ?>
							</table>

                </div>
                 <?php
                if($userrole=='admin'){
                ?>
                <div class="form-group">
                  <label for="exampleInputPassword1">Select Salesman/Admin</label>
                  <select name="agent" class="form-control" required>
                     <option>Select Agent Name</option>
					 <?php if($userrole=='admin') { ?>
					 <option value="1" selected>Admin</option>
				     <?php } ?>
				     	 <?php 
						   $sql="select id,name from admin_login where role='agent'";
						   $query=mysql_query($sql);
						   while($row=mysql_fetch_array($query))
						   {
							   $agent_id=$row['id'];
							   $name=$row['name']; 
						  ?>
   	                  <option value="<?php echo $agent_id;?>"><?php echo $name; ?></option>
                  
                       <?php } ?>
                  </select>
                </div>
				<?php
                }
                ?>
				<div class="form-group">
                  <label for="exampleInputPassword1">Select Booking Date</label>
                  <input type="text" class="form-control" id="booking_date" name="booking_date" placeholder="YYYY-MM-DD" required value="<?php echo date('Y-m-d'); ?>" readonly>
                </div>
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Select Delivery Date</label>
                  <input type="text" class="form-control" id="delivery_date" name="delivery_date" placeholder="YYYY-MM-DD" required readonly>
                </div>
				
				<div class="form-group">
                  <label for="exampleInputEmail1">Select Order Status</label>
                  <select name="order" class="form-control" required>
                     <option value="" disabled>Select Order Status</option>
                         <?php 
						   $sql="select status_id,status from order_status;";
						   $query=mysql_query($sql);
						   while($row=mysql_fetch_array($query))
						   {
							   $status_id=$row['status_id'];
							   $status=$row['status']; 
						  ?>
   	                  <option value="<?php echo $status_id; ?>"><?php echo $status; ?></option>
                  
                       <?php } ?>
                   </select>
                </div>
                
                <div class="form-group">
                  <label for="exampleInputEmail1">Select Payment Status</label>
                  <select name="payment" class="form-control" required>
                     <option disabled selected>Select Payment Status</option>
                         <?php 
						   $sql="select pay_status_id,pay_status from payment_status;";
						   $query=mysql_query($sql);
						   while($row=mysql_fetch_assoc($query))
						   {
							   $pay_status_id=$row['pay_status_id'];
							   $pay_status=$row['pay_status']; 
						  ?>
   	                  <option value="<?php echo $pay_status_id; ?>"><?php echo $pay_status; ?></option>
                  
                       <?php } ?>
                   </select>
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button id="submit_button" class="btn btn-primary">SUBMIT</button>
              </div>
            </form>
          </div>
          
          

          
              <!-- /input-group -->
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

        </div>
        <!--/.col (left) -->
        <!-- right column -->
        
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include('footer.php');?>
  
  <!-- bootstrap datepicker -->
<script src="plugins/datepicker/bootstrap-datepicker.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>

<script>
$().ready(function() {
    $("#doctor_id").select2();
});
</script>

  <script>
  $(function () {
    var table = $("#example1").DataTable();
	$("#submit_button").click(function(){
		table.destroy();
		//$("#order_form").submit();
	});
  });
  </script>

  <script>
      $('#booking_date').datepicker({
       autoclose: true,
       format: "yyyy-mm-dd",
     });
  </script>
  
  <script>
      $('#delivery_date').datepicker({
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
                
            //Just for desplay
            isChecked = $input.is(':checked') ? 'checked' : 'not Checked';
            //$widget.closest('.input-group').find('input[type="text"]').val('Input is currently ' + isChecked)
        }
        
        updateDisplay();
    });
});
</script>


<!-- page script -->
