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
    echo $doctor_id=$_POST['doctor_id'];
?>

<?php

$name=$_POST['name'];
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$state=$_POST['state'];
$city=$_POST['city'];
$territory=$_POST['territory'];
$address=$_POST['address'];
$reference=$_POST['reference'];

$sql="update doctor set name='$name',email='$email',mobile='$mobile',state='$state',city='$city',territory='$territory',address='$address',reference='$reference' where id='$doctor_id'";
$query=mysql_query($sql);

if(!$query)
{
   //echo "<script>window.alert('Doctors data does not Updated!!!!');";
   echo "<script>location.href='edit_doctor.php';</script>";
}
else
{
   //echo "<script>window.alert('Doctors data was Updated!!!!');";
   echo "<script>location.href='doctor.php';</script>";
}
		 
?>