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
$agent_id=$_GET['agent_delete'];
$sql="delete from admin_login where id=$agent_id;";
$query=mysql_query($sql);
if(!$query)
{
	//echo "<script>window.alert('Agents data does not Deleted!!!!');";
    echo "<script>location.href='agent.php';</script>";
}
else
{
	//echo "<script>window.alert('Agents data was Deleted!!!!');";
    echo "<script>location.href='agent.php';</script>";
}

?>