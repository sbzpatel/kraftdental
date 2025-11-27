<?php
 session_start();
  $username=$_SESSION['username'];
 session_destroy();
$_SESSION['username']="";

header('location:index.php');

?>