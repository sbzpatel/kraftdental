<?php include('header.php'); 
 $order_id=$_GET['order_view'];
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="order.php">Orders</a></li>
        <li class="active">View all Order's</li>
        <li class="active">Order's Detail</li>
      </ol>
    </section>

    <br><br>

    <!-- Main content -->
    <section class="invoice">
      <!-- title row -->
      <div class="row">
        <div class="col-xs-12">
         
             <div class="col-xs-8">
			 <h2 class="page-header"><i class="fa fa-globe"></i> Order's Detail</h2>
			</div>
			 <div class="col-xs-2">
            <button class="pull-right btn btn-success" name="print" id="invoice_print">Print</button>
             </div>
			  <div class="col-xs-2">
		   <a href="send_message.php?order_view=<?php echo $order_id;?>" class="pull-right btn btn-success" name="print" id="send_message">Send Message</a>
		   </div>
          
        </div>
        <!-- /.col -->
      </div>
      <!-- info row -->
     
     <?php
       
		$sql="select * from `order` where id='$order_id'";
		//exit;
		$query=mysql_query($sql);
		while ($row=mysql_fetch_array($query))
		{
			        $doctor_id=$row['doctor_id'];
					$sqll="select * from doctor where id='$doctor_id'";
					$queryy=mysql_query($sqll);
					$roww=mysql_fetch_array($queryy);
				    $doctor=$roww['name'];
				    $email=$roww['email'];
				    $mobile=$roww['mobile'];
				    $doctor=$roww['name'];
				    $address=$roww['address'];
					
					$product_id=$row['product_id'];
					$sqll="select name from product where id='$product_id'";
					$queryy=mysql_query($sqll);
					$roww=mysql_fetch_array($queryy);
				    $product=$roww['name'];
					
					$agent_id=$row['agent_id'];
					$sqll="select name from admin_login where id='$agent_id'";
					$queryy=mysql_query($sqll);
					$roww=mysql_fetch_array($queryy);
				    $agent=$roww['name'];
					
					$booking_date=$row['booking_date'];
					$deliver_date=$row['delivery_date'];
		
	 ?>
     
     
     

      <div class="row" id="print_invoice">
        <!-- accepted payments column -->
        
        <!-- /.col -->
        <div class="col-xs-12">
          

          <div class="table-responsive">
		  
				<div  style="text-align:center; text-decoration:underline;">
					<b>INVOICE</b>
				</div>
				<div  style="text-align:left;">
					<span class="logo-lg" ><b>Kraft </b>Dental Marketing</span>
				</div>
				<div style="text-align:right; font-size:10px;">
						Address - Shop No.3 Ganjawala Apartment, <br>
								  32, Ganjawala Ln, Borivali West,<br>
								  Mumbai, Maharashtra 400092<br>
						Contact - +(91)-22-28936906 | +(91)-9820170405<br>
						Email - info@kirandentalclinic.in
				</div><br>

			<table class="table table-bordered">
				<tbody>
					<tr>
					<td style="width:50%">
						<b>Doctor Name</b> - <?php echo $doctor;?><br>
						<b>Address</b> - <?php echo $address; ?><br>
						<b>Email</b> - <?php echo $email; ?><br>
						<b>Mobile</b> - <?php echo $mobile; ?><br>
					</td>
					
					<td class="text-right" style="width:50%">
						<b>Invoice no.</b> : KDC-<?php echo $order_id;?><br>
						<b>Invoice Date</b> : <?php echo $booking_date; ?><br>
						<b>Delivery Date</b> : <?php echo $deliver_date; ?><br>
						<b>Salesman Name</b> : <?php echo $agent; ?>
					</td>
					</tr>
				<tbody>
				
			</table>
			<table class="table table-bordered table-striped">
				<thead>
					<tr>
						<th class="col-sm-1 text-center">Sr. No.</th>
						<th class="col-sm-4 text-center">PRODUCTS</th>
						<th class="col-sm-2 text-center">QUANTITY</th>
						<th class="col-sm-2 text-center">SCHEME</th>
						<th class="col-sm-1 text-center">SIZE</th>
						<th class="col-sm-2 text-center">RATE &nbsp;(<span class="fa fa-rupee"></span>)</th>
						<th class="col-sm-2 text-center">TOTAL &nbsp;(<span class="fa fa-rupee"></span>)</th>
					</tr>
				</thead>
				
				<?php 
				$count = 1;
				$total_amount = 0;
				$sql="select * from order_item where order_id='$order_id'";
				$query=mysql_query($sql);
				while($row=mysql_fetch_array($query))
				{
				    $productt_id=$row['product_id'];
				    $quantity=$row['quantity'];
                    $sqll="select * from order_product where product_id='$productt_id' AND order_id='$order_id'";
					$queryy=mysql_query($sqll);
					while($roww=mysql_fetch_array($queryy))
					{
						$product_name=$roww['name'];
						$size=$roww['size'];
						$rate=$roww['rate'];
						$quantity1=$roww['quantity'];
						$offer1=$roww['offer'];
						$free=floor(($quantity/$quantity1)*$offer1);
						$total = $quantity + $free;
						//$product_quantity=$row['quantity'];
						
						//echo $product_quantity;
					} 
			    ?>
				<tbody>
					<tr>
					
						<td>
							<?php echo $count;?>
						</td>
						
						<td>
							<?php echo $product_name;  ?>
						</td>
						
						<td>
							<?php echo $quantity; ?> + <span style="color:red;"><?php echo $free; ?></span> = <?php echo $total; ?> 
						</td>
						
						<td>
							<?php echo $quantity1; ?> + <span style="color:red;"><?php echo $offer1; ?></span>
						</td>
						
						<td>
						    <?php echo $size; ?>
						</td>

						<td>
							<?php echo number_format($rate,2,".",","); ?>
						</td>

						<td class="text-right">
								 <?php echo number_format(($quantity*$rate),2,".",","); 
								 $total_amount = $total_amount + ($quantity*$rate);
								 ?>
						</td>
						
					</tr>
					<?php $count++; } ?>
					<tr>
						<td colspan="6" class="text-center"><b>Total</b></td>
						<td class="text-right"><b><?php echo number_format($total_amount,2,".",","); ?></b></td>
					</tr>
					
					
				</tbody>
			</table>
			<div class="text-right">
			 <br><br>
			 -----------------------------<br>
			 Signature
			</div>
          </div>
           
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
      <?php } ?>
      <!-- this row will not appear when printing -->
     
    </section>
    <!-- /.content -->
    <div class="clearfix"></div>
  </div>

<?php include('footer.php'); ?>

<script>
$('#invoice_print').click (function(){
  
    var restorepage = document.body.innerHTML;
    var printcontent = document.getElementById('print_invoice').innerHTML;
    document.body.innerHTML = printcontent;
    window.print();
    document.body.innerHTML = restorepage;
    
});
</script>
