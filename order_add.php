<?php 
require('libs/library_fnc.php');
session_start();

$username=$_SESSION['username'];
$userid=$_SESSION['id'];
$userrole=$_SESSION['role'];


if(isset($_SESSION['username'])=='')
{
header('Location:index.php');
	exit();

}
		
		   $doctor=$_POST['doctor'];
		   $product=$_POST['product'];
		   
            if($userrole=='agent') 
			{
                $agent = $userid;
            }
			else
			{
			    $agent = $_POST['agent'];
			}
		   $booking_date = date('Y-m-d');
		   $delivery_date = $_POST['delivery_date'];
		   $status=$_POST['order'];
		   $payment=$_POST['payment'];
		   
		   $sql="INSERT INTO `order` (`doctor_id`, `agent_id`,`booking_date`, `delivery_date`,`status_id`,`pay_status_id`) VALUES ('$doctor', '$agent','$booking_date','$delivery_date','$status','$payment')";
		  
		  
		   $query=mysql_query($sql);
		   
		   $order_id=mysql_insert_id();
		   $product_list=$_POST['product'];
		   $quantity_list =$_POST['quantity'];
		  
		  foreach($product_list as $product)
		  {
			$product_id = $product;
			$quantity = $quantity_list[$product];

			$sqll="insert into order_item(`order_id`,`product_id`,`quantity`) values('$order_id','$product_id','$quantity')";
			
			$queryy=mysql_query($sqll);
			
			$sql_fetch_product="select * from product where id='$product_id'";
			$result_product=mysql_query($sql_fetch_product);
			$fetch_product=mysql_fetch_assoc($result_product);
			
			$id=$fetch_product['id']; 	
			$name=$fetch_product['name']; 	
			$size=$fetch_product['size']; 	
			$quantity=$fetch_product['quantity']; 	
			$offer=$fetch_product['offer']; 	
			$rate=$fetch_product['rate']; 
			
			$sql_insert_product="insert into order_product set product_id='$id',order_id='$order_id',name='$name',size='$size',quantity='$quantity',offer='$offer',rate='$rate'";
			$result_insert=mysql_query($sql_insert_product);   
		  }
		  
		  
		  header('Location:order_view.php?order_view='.$order_id.'');
?>