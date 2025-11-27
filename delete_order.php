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
$order_id=$_GET['order_delete'];
$sql="delete from `order` where id=$order_id;";
$query=mysql_query($sql);
if(!$query)
{
	//echo "<script>window.alert('Orders data does not Deleted!!!!');";
    echo "<script>location.href='order.php';</script>";
}
else
{
	//echo "<script>window.alert('Orders data was Deleted!!!!');";
    echo "<script>location.href='order.php';</script>";
}

?>