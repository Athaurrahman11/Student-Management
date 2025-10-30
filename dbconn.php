<?php 
  $host="localhost";
  $user="root";
  $pass="";
  $db_name="newTable";
  $tableName="CRUD";


  $conn=new mysqli($host,$user,$pass);

  if($conn->connect_error){
    echo "Connect error" . $conn->connect_error;
  }

  $dbCreat="CREATE DATABASE  IF NOT EXISTS $db_name";
  if($conn->query($dbCreat)===true){
    echo "DB CREATED ";
  }else{
    echo "Error creating db" . $conn->error;
  }

  $conn->select_db($db_name);

  $tableCreation="CREATE TABLE  IF NOT EXISTS $tableName 
  (
  id int(5) AUTO_INCREMENT PRIMARY KEY,
  name varchar(255),
  email varchar(255),
  address varchar(255),
  city varchar (100),
  phone varchar(40)
  )
  ";

  if($conn->query($tableCreation)===true){
    echo "TAble created";
  }else{
    echo "Error" . $conn->error;
  }


$conn->close();



?>