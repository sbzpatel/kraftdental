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
		  
		   $name=$_POST['name'];
		   $email=$_POST['email'];
		   $mobile=$_POST['mobile'];
		   $state=$_POST['state'];
		   $city=$_POST['city'];
		   $territory=$_POST['territory'];
		   $address=$_POST['address'];
		   $reference=$_POST['reference'];
		   $sql="insert into doctor(`name` ,`email` ,`mobile` ,`state` ,`city`,	`territory`,`address` ,`reference`) values('$name','$email','$mobile','$state','$city','$territory','$address','$reference')";
		   
		   $query=mysql_query($sql);
		   if(!$query)
		   {
			   //echo "<script>window.alert('Doctors data does not Inserted!!!!');";
               echo "<script>location.href='add-doctor.php';</script>";
		   }
		   else
		   {
			   //echo "<script>window.alert('Doctors data was Inserted!!!!');";
               echo "<script>location.href='doctor.php';</script>";
		   }
		  
?>