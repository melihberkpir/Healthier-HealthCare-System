<?php


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HospitalSystem";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}

$doctorId = isset($_GET['userId']) ? intval($_GET['userId']) : 0;
if ($doctorId === 0) {
    // E�er doktor ID yoksa geri y�nlendir
    header("Location: departmentDetails.php");
    exit();
}

// Tarih filtresi i�in
$filterDate = isset($_GET['filterDate']) ? $_GET['filterDate'] : "";

// Doktor bilgisi �ek
$stmtDoc = $conn->prepare("
    SELECT u.fullName, d.specialty 
    FROM doctor d
    JOIN user u ON d.userId = u.userId
    WHERE d.userId = ?
");
$stmtDoc->bind_param("i", $doctorId);
$stmtDoc->execute();
$resultDoc = $stmtDoc->get_result();
$doctor = $resultDoc->fetch_assoc();
$stmtDoc->close();

if (!$doctor) {
    die("Doctor not found.");
}

// Randevular� �ek (filtreye g�re)
if ($filterDate) {
    $stmtVisits = $conn->prepare("
        SELECT v.date, u.fullName AS patientName, v.doctorId, v.patientId, v.date AS visitDate
        FROM visit v
        JOIN patient p ON v.patientId = p.userId
        JOIN user u ON p.userId = u.userId
        WHERE v.doctorId = ? AND DATE(v.date) = ?
        ORDER BY v.date DESC
    ");
    $stmtVisits->bind_param("is", $doctorId, $filterDate);
} else {
    $stmtVisits = $conn->prepare("
        SELECT v.date, u.fullName AS patientName, v.doctorId, v.patientId, v.date AS visitDate
        FROM visit v
        JOIN patient p ON v.patientId = p.userId
        JOIN user u ON p.userId = u.userId
        WHERE v.doctorId = ?
        ORDER BY v.date DESC
    ");
    $stmtVisits->bind_param("i", $doctorId);
}

$stmtVisits->execute();
$resultVisits = $stmtVisits->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
      <form>
    <button type="button" onclick="history.back()">⬅ Back</button>
       <button type="button" onclick="history.forward()">Forward ➡</button>
</form> 
<br>
<form action="Home.php" method="get">
    <button type="submit">🏠 Home Page</button>
</form>
    <meta charset="UTF-8" />
    <title>Doctor Details - <?= htmlspecialchars($doctor['fullName']) ?></title>
</head>
<body>

<h1>Doctor Details</h1>
<p><strong>Name:</strong> <?= htmlspecialchars($doctor['fullName']) ?></p>
<p><strong>Specialty:</strong> <?= htmlspecialchars($doctor['specialty']) ?></p>

<h2>Appointments</h2>

<form method="GET" action="doctorDetails.php">
    <input type="hidden" name="userId" value="<?= $doctorId ?>" />
    <label for="filterDate">Filter by date:</label>
    <input type="date" id="filterDate" name="filterDate" value="<?= htmlspecialchars($filterDate) ?>" />
    <button type="submit">Filter</button>
    <button type="button" onclick="window.location='doctorDetails.php?userId=<?= $doctorId ?>'">Clear Filter</button>
</form>

<?php if ($resultVisits->num_rows > 0): ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Date & Time</th>
            <th>Patient Name</th>
            <th>Details</th>
        </tr>
        <?php while ($visit = $resultVisits->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($visit['date']) ?></td>
                <td><?= htmlspecialchars($visit['patientName']) ?></td>
                <td>
                    <a href="visit.php?doctorId=<?= $doctorId ?>&patientId=<?= $visit['patientId'] ?>&date=<?= urlencode($visit['visitDate']) ?>">
                        View Details
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>No appointments found.</p>
<?php endif; ?>



<?php
$stmtVisits->close();
$conn->close();
?>

</body>
</html>
