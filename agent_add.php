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
		   $username=$_POST['username'];
		   $password=$_POST['password'];
		   $role='agent';
		   $status=$_POST['status'];
		   $sql="insert into admin_login (`name`,`email`,`mobile`,`username`,`password`,`role`,`status`) values('$name','$email','$mobile','$username','$password','$role','$status')";
		   $query=mysql_query($sql);
		   if(!$query)
		   {
			   //echo "<script>window.alert('Agents data does not Inserted!!!!');";
               echo "<script>location.href='add-agent.php';</script>";
		   }
		   else
		   {
			   //echo "<script>window.alert('Agents data was Inserted!!!!');";
               echo "<script>location.href='agent.php';</script>";
		   }
		  
?>