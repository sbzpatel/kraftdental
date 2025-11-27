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
$doctor_id=$_GET['doctor_delete'];
$sql="delete from doctor where id=$doctor_id;";
$query=mysql_query($sql);
if(!$query)
{
	//echo "<script>window.alert('Doctors data does not Deleted!!!!');";
    echo "<script>location.href='doctor.php';</script>";
}
else
{
	//echo "<script>window.alert('Doctors data was Deleted!!!!');";
    echo "<script>location.href='doctor.php';</script>";
}

?>