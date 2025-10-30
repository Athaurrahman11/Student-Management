<?php 
include 'dbconn.php';
$id = $_GET['id'];

// Fetch current record
$res = $conn->query("SELECT * FROM $tableName WHERE id='$id'");
$row = $res->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];

    // Update record
    $sql = "UPDATE $tableName SET 
                name='$name', 
                email='$email', 
                address='$address', 
                city='$city', 
                phone='$phone' 
            WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Record updated successfully!'); window.location='index.php';</script>";
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    h2 { text-align: center; margin-top: 20px; }
  </style>
</head>
<body>
  <h2>Update Student Record</h2>
  <div class="container mt-4">
    <form class="row g-3" method="post">
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
      </div>

      <div class="col-12">
        <label class="form-label">Address</label>
        <input type="text" class="form-control" name="address" value="<?php echo $row['address']; ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">City</label>
        <input type="text" class="form-control" name="city" value="<?php echo $row['city']; ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" class="form-control" name="phone" value="<?php echo $row['phone']; ?>" required>
      </div>

      <div class="col-12">
        <input type="submit" class="btn btn-primary" value="UPDATE">
      </div>
    </form>
  </div>
</body>
</html>
