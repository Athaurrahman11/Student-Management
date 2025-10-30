<?php 
include 'dbconn.php';
$id=$_GET['id'];
$sql="DELETE FROM $tableName WHERE id='$id'";
if($conn->query($sql)){
  echo "<script> window.location='index.php'</script>";
}else{
  "Error" . $conn->error;
}







?>