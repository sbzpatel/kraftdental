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
 echo $agent_id=$_POST['agent_id'];
?>

<?php
$name=$_POST['name'];
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$username=$_POST['username'];
$password=$_POST['password'];
$role=$_POST['role'];
$status=$_POST['status'];
$sql="update admin_login set name='$name',email='$email',mobile='$mobile',username='$username',password='$password',status='$status' where id='$agent_id'";
$query=mysql_query($sql);
if(!$query)
{
   //echo "<script>window.alert('Agents data does not Updated!!!!');";
   echo "<script>location.href='edit_agent.php';</script>";
}
else
{
   //echo "<script>window.alert('Agents data was Updated!!!!');";
   echo "<script>location.href='agent.php';</script>";
}
		 
?>