<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HospitalSystem";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

$sql = "
SELECT 
  d.departmentId,
  d.name,
  d.specialty,
  docUser.fullName AS medManagerName,
  staffUser.fullName AS adManagerName
FROM department d
JOIN doctor doc ON d.medManagerId = doc.userId
JOIN user docUser ON doc.userId = docUser.userId
JOIN staff s ON d.adManagerId = s.userId
JOIN user staffUser ON s.userId = staffUser.userId
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Departments</title>
</head>
<body>

<!-- Navigation Buttons -->
<form>
    <button type="button" onclick="history.back()">⬅ Back</button>
    <button type="button" onclick="history.forward()">Forward ➡</button>
</form>

<form action="Home.php" method="get">
    <button type="submit"> Home Page</button>
</form>

<h1>Departments</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Specialty</th>
        <th>Medical Manager</th>
        <th>Administrative Manager</th>
        <th>Details</th> <!-- Yeni sütun başlığı -->
    </tr>

    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["departmentId"] . "</td>";
            echo "<td>" . $row["name"] . "</td>";
            echo "<td>" . $row["specialty"] . "</td>";
            echo "<td>" . $row["medManagerName"] . "</td>";
            echo "<td>" . $row["adManagerName"] . "</td>";

            // Dinamik olarak DepDetails.php'ye yönlendiren buton
            echo "<td>
                    <form action='DepDetails.php' method='get' style='display:inline;'>
                        <input type='hidden' name='departmentId' value='" . $row['departmentId'] . "'>
                        <button type='submit'>Department Details</button>
                    </form>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No departments found.</td></tr>";
    }

    $conn->close();
    ?>
</table>

</body>
</html>