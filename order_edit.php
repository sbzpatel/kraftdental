<?php 
require('libs/library_fnc.php');
session_start();

$username=$_SESSION['username'];
if(isset($_SESSION['username'])=='')
{
header('Location:index.php');
	exit();

}


?>
<?php
     $order_id=$_POST['order_id'];
?>

<?php
$doctor_id=$_POST['doctor'];
$product_id=$_POST['product'];
$agent_id=$_POST['agent'];
$quantity=$_POST['quantity'];
foreach($quantity as $key => $value) 
{
$product_id = $key;
$product_quantity = $value;

$sql="update `order_item` set quantity ='$product_quantity' where order_id ='$order_id' and product_id ='$product_id'";
$query=mysql_query($sql);
}

$booking_date=$_POST['booking_date'];
$delivery_date=$_POST['delivery_date'];
$order=$_POST['order'];
$payment=$_POST['payment'];

$sql="update `order` set delivery_date='$delivery_date',status_id='$order',pay_status_id='$payment' where id='$order_id'";

$query=mysql_query($sql);

header('Location:order_view.php?order_view='.$order_id.'');
		 
?>