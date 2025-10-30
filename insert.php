<?php 
include 'dbconn.php';


$name=$_POST['name'];
$email=$_POST['email'];
$address=$_POST['address'];
$city=$_POST['city'];
$phone=$_POST['phone'];

$sql="INSERT INTO $tableName (name,email,address,city,phone) VALUES('$name','$email','$address','$city','$phone')";
if($conn->query($sql)){
  echo "<script>window.location='index.php'</script>";
}else{
  echo "Error" . $conn->error;
}




?>