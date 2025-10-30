<?php 
include 'dbconn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <style>
    h2{
      text-align: center;
    }
  </style>
</head>
<body>
  <h2>Student Record Management</h2>
 <form class="row g-3" method="post" action="insert.php">
   <div class="col-md-6">
     <label for="name" class="form-label">Name</label>
     <input type="text" class="form-control" id="name" name="name">
   </div>

  <div class="col-md-6">
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" class="form-control" id="inputEmail4" name="email">
  </div>
  
  
  <div class="col-12">
    <label for="inputAddress" class="form-label">Address</label>
    <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="address">
  </div>
  
  
  <div class="col-md-6">
    <label for="inputCity" class="form-label">City</label>
    <input type="text" class="form-control" id="inputCity" name="city">
  </div>
  
  
  </div>
  <div class="col-md-6">
    <label for="phone" class="form-label">Phone Num</label>
    <input type="text" class="form-control" id="inputZip" name="phone">
  </div>
  

  <div class="col-12">
    <input type="submit" class="btn btn-primary " >
  </div>
</form>



<table class="table">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Address</th>
      <th scope="col">City</th>
      <th scope="col">Phone Number</th>
      <th scope="col">Operations</th>
    </tr>
  
   <?php 
    $sqll="SELECT * FROM CRUD";
    $result=$conn->query($sqll);


    
    if($result && $result->num_rows>0){
      while($rr=$result->fetch_assoc()){
        echo "<tr>
        <td>{$rr['id']}</td>
        <td>{$rr['name']}</td>
        <td>{$rr['email']}</td>
        <td>{$rr['address']}</td>
        <td>{$rr['city']}</td>
        <td>{$rr['phone']}</td>
        <td>
          <a href='update.php?id={$rr['id']}' class='btn btn-sm btn-secondary'' >UPDATE</a>
          <a href='delete.php?id={$rr['id']}' class='btn btn-sm btn-danger' >DELETE</a>
        </td>
        </tr>";
      }
    }
   
   
   ?>
   </thead>
  <tbody>
    

  </tbody>
</table>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</body>
</html>