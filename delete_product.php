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
$product_id=$_GET['product_delete'];
$sql="delete from product where id=$product_id;";
$query=mysql_query($sql);
if(!$query)
{
	//echo "<script>window.alert('Products data does not Deleted!!!!');";
    echo "<script>location.href='product.php';</script>";
}
else
{
	//echo "<script>window.alert('Products data was Deleted!!!!');";
    echo "<script>location.href='product.php';</script>";
}

?>