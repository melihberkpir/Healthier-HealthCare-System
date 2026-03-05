<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HospitalSystem";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}

$patientData = null;
$historyData = [];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["patientId"])) {
    $patientId = $_POST["patientId"];

    // Hasta bilgilerini çek
    $sqlPatient = "SELECT u.fullName, p.gender, p.birthDate, p.insurencePolId
                   FROM patient p
                   JOIN user u ON p.userId = u.userId
                   WHERE p.userId = $patientId";
    $resultPatient = $conn->query($sqlPatient);
    if ($resultPatient->num_rows > 0) {
        $patientData = $resultPatient->fetch_assoc();
    }

    // Medical history
 $sqlHistory = "SELECT v.date AS visitDate, v.status, r.reportId, d.specialty, u.fullName AS doctorName
               FROM visit v
               JOIN report r ON v.reportId = r.reportId
               JOIN doctor d ON v.doctorId = d.userId
               JOIN user u ON d.userId = u.userId
               WHERE v.patientId = $patientId";

    $resultHistory = $conn->query($sqlHistory);
    while ($row = $resultHistory->fetch_assoc()) {
        $historyData[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Patient Page</title>
<form>
    <button type="button" onclick="history.back()">⬅ Back</button>
</form>
<form>
    <button type="button" onclick="history.forward()">Forward ➡</button>
</form>
<form action="Home.php" method="get">
    <button type="submit">🏠 Home Page</button>
</form>

</form>

</head>
<body>
    <h1>Patient Medical History</h1>

    <form method="POST" action="Patient.php">
        <label>Enter Patient ID:</label>
        <input type="number" name="patientId" required>
        <button type="submit">Search</button>
    </form>

    <?php if ($patientData): ?>
        <h2>Patient Info</h2>
        <p><strong>Name:</strong> <?= $patientData['fullName'] ?></p>
        <p><strong>Gender:</strong> <?= $patientData['gender'] ?></p>
        <p><strong>Birth Date:</strong> <?= $patientData['birthDate'] ?></p>
        <p><strong>Insurance Policy:</strong> <?= $patientData['insurencePolId'] ?></p>

        <h2>Medical History</h2>
        <?php if (count($historyData) > 0): ?>
            <table border="1">
                <tr> 
                    <th>Visit Date</th>
                    <th>Status</th>
                    <th>Report ID</th>
                    <th>Doctor</th>
                    <th>Specialty</th>
                </tr>
                <?php foreach ($historyData as $visit): ?>
                    <tr>
                        <td><?= $visit['visitDate'] ?></td>
                        <td><?= $visit['status'] ?></td>
                        <td><?= $visit['reportId'] ?></td>
                        <td><?= $visit['doctorName'] ?></td>
                        <td><?= $visit['specialty'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No medical history found.</p>
        <?php endif; ?>

        <br>
        <a href="getAppointment.php">
  <button>Get New Appointment</button>
</a>

    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p style="color:red;">Patient not found.</p>
    <?php endif; ?>

</body>
</html>

<?php
$conn->close();
?>