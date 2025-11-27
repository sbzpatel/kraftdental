<?php 
  require('libs/library_fnc.php');
  //for message
  $order_id=$_GET['order_view'];
 
 $sql_order1 = mysql_query("select doctor_id from `order` where id='$order_id'");
 $rows = mysql_fetch_assoc($sql_order1);
 $no = mysql_num_rows($sql_order1);
 $doctor = $rows['doctor_id'];
 
  $message = "";
 $sql_doctor="select * from doctor where id='$doctor'";
  $query_doctor=mysql_query($sql_doctor);
  $row_doctor=mysql_fetch_array($query_doctor);
  
	  $doctor_id=$row_doctor['id'];
	  		
	$doctor_name=$row_doctor['name'];
	  $doctor_mobile=$row_doctor['mobile'];
	  
  $sql_agent="select * from admin_login where id='$agent'";
  $query_agent=mysql_query($sql_agent);
  $row_agent=mysql_fetch_array($query_agent);
  
	  $agent_name=$row_agent['name'];
	  
  
  $message = "Dear ".$doctor_name." Your Order No. KDC-".$order_id." by ".$agent_name." is as below\r\n";
	 
   $aa=1;
   $total_amount=0;
   $sql_order="select product.name,product.size,product.rate,order_item.quantity from product inner join `order_item` on product.id=order_item.product_id where order_item.order_id='$order_id'";
   $query_order=mysql_query($sql_order);
   while($roww=mysql_fetch_array($query_order))
   {
		$message.=$aa.". ".$roww['name']."(".$roww['size'].") - Qty - ".$roww['quantity']."\r\n";
		$total_amount=$total_amount + $roww['quantity']*$roww['rate'];
		 $aa++;
   }
   $message.='Total cost for the above order is Rs. '.$total_amount."/-";
  
 $message = urlencode($message);
 $send_url = "http://mobicomm.dove-sms.com/mobicomm//submitsms.jsp?user=SACHIN&key=d4c5c9993fXX&mobile=".$doctor_mobile."&message=".$message."&senderid=HEALTH&accusage=1 ";
  
  $result = file_get_contents ($send_url);
  header('Location:order.php');
 ?> 