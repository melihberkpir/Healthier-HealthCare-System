<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HospitalSystem";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}

$deptId = isset($_GET['departmentId']) ? intval($_GET['departmentId']) : 0;

// Eğer departmentId yoksa geri gönder
if ($deptId === 0) {
    header("Location: departments.php");
    exit();
}

// Doktorları getir
$doctors = $conn->query("
    SELECT d.userId, u.fullName
    FROM doctor d
    JOIN user u ON d.userId = u.userId
    WHERE d.workingIn = $deptId
");

// Laboratuvarları getir
$labs = $conn->query("
    SELECT * FROM laboratory
    WHERE connectedDept = $deptId
");
?>

<!DOCTYPE html>
<html>
<head>
      <form>
    <button type="button" onclick="history.back()">⬅ Back</button>
       <button type="button" onclick="history.forward()">Forward ➡</button>
</form> 
<form action="Home.php" method="get">
    <button type="submit"> Home Page</button>
</form>
    <meta charset="UTF-8">
    <title>Department Details</title>
</head>
<body>


<h1>Department Details</h1>

<h2>Doctors in this Department</h2>
<?php if ($doctors && $doctors->num_rows > 0): ?>
    <ul>
        <?php while ($doc = $doctors->fetch_assoc()): ?>
            <li>
                <a href="doctorDetails.php?userId=<?= $doc['userId'] ?>">
                    <?= htmlspecialchars($doc['fullName']) ?>
                </a>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p>No doctors found in this department.</p>
<?php endif; ?>

<h2>Laboratories in this Department</h2>
<?php if ($labs && $labs->num_rows > 0): ?>
    <ul>
        <?php while ($lab = $labs->fetch_assoc()): ?>
            <li>
                <a href="labDetails.php?labId=<?= $lab['LabId'] ?>">
                    <?= htmlspecialchars($lab['name']) ?>
                </a>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p>No laboratories found in this department.</p>
<?php endif; ?>

</body>
</html>

<?php
$conn->close();
?>
