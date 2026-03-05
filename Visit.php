<?php
// visit.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HospitalSystem";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}


$doctorId = isset($_GET['doctorId']) ? intval($_GET['doctorId']) : 0;
$patientId = isset($_GET['patientId']) ? intval($_GET['patientId']) : 0;
$date = isset($_GET['date']) ? $_GET['date'] : '';

if ($doctorId === 0 || $patientId === 0 || empty($date)) {
    die("Missing or invalid parameters.");
}


$stmt = $conn->prepare("
    SELECT v.date, v.status,
           d.specialty, docUser.fullName AS doctorName,
           pUser.fullName AS patientName, p.gender, p.birthDate, p.insurencePolId
    FROM visit v
    JOIN doctor d ON v.doctorId = d.userId
    JOIN user docUser ON d.userId = docUser.userId
    JOIN patient p ON v.patientId = p.userId
    JOIN user pUser ON p.userId = pUser.userId
    WHERE v.doctorId = ? AND v.patientId = ? AND v.date = ?
    LIMIT 1
");
$stmt->bind_param("iis", $doctorId, $patientId, $date);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("No visit found for the given parameters.");
}

$visit = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
      <form>
    <button type="button" onclick="history.back()">⬅ Back</button>
       <button type="button" onclick="history.forward()">Forward ➡</button>
</form> 
<form action="Home.php" method="get">
    <button type="submit"> Home Page</button>
</form>
    <meta charset="UTF-8" />
    <title>Visit Details</title>
</head>
<body>
<h1>Visit Details</h1>

<p><strong>Date & Time:</strong> <?= htmlspecialchars($visit['date']) ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars($visit['status']) ?></p>

<h2>Doctor</h2>
<p><strong>Name:</strong> <?= htmlspecialchars($visit['doctorName']) ?></p>
<p><strong>Specialty:</strong> <?= htmlspecialchars($visit['specialty']) ?></p>

<h2>Patient</h2>
<p><strong>Name:</strong> <?= htmlspecialchars($visit['patientName']) ?></p>
<p><strong>Gender:</strong> <?= htmlspecialchars($visit['gender']) ?></p>
<p><strong>Birth Date:</strong> <?= htmlspecialchars($visit['birthDate']) ?></p>
<p><strong>Insurance Policy:</strong> <?= htmlspecialchars($visit['insurencePolId']) ?></p>

</body>
</html>
