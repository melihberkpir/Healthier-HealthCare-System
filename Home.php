<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "HospitalSystem";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

$sql = "SELECT * FROM patient";
$result = $conn->query($sql);


$conn->close();
?>

<!DOCTYPE html>
<html>
    <head>
      <form>
    <button type="button" onclick="history.back()">⬅ Back</button>
       <button type="button" onclick="history.forward()">Forward ➡</button>
</form>       
        Healthier HealtCare System
</head>
<br>
<br>
<br>
 
<body>
    <a href="Patient.php">
  <button>Patients</button>
</a>
<br>
<br>
<br>
<a href="Department.php">
  <button>Department</button>
</a>

</body>
    </html>