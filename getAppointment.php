<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HospitalSystem";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection error: " . $conn->connect_error);
}

$feedback = "";
$deptId = null;
$selectedDoctorId = null;

// Seçili departman ve doktor bilgisi
if (isset($_POST["departmentId"])) {
    $deptId = $_POST["departmentId"];
}
if (isset($_POST["userId"])) {
    $selectedDoctorId = $_POST["userId"];
}

// Randevu oluşturma
if (isset($_POST["confirmAppointment"])) {
    $patientId = $_POST["patientId"];
    $doctorId = $_POST["userId"];
    $date = str_replace("T", " ", $_POST["date"]);
    $status = "Pending";

    // Önce report tablosuna boş kayıt ekle
    $insertReport = "INSERT INTO report (diagnosis, billing) VALUES ('-', 0)";
    if ($conn->query($insertReport) === TRUE) {
        $newReportId = $conn->insert_id;

        // Ardından visit tablosuna ekle
        $insertVisit = "INSERT INTO visit (doctorId, patientId, date, status, reportId) 
                        VALUES ($doctorId, $patientId, '$date', '$status', $newReportId)";
        if ($conn->query($insertVisit) === TRUE) {
            $feedback = "Appointment confirmed successfully.";
        } else {
            $feedback = "Error saving visit: " . $conn->error;
        }
    } else {
        $feedback = "Error creating report: " . $conn->error;
    }
}

$departments = $conn->query("SELECT * FROM department");

$doctors = [];
if (!is_null($deptId)) {
    $sqlDoctors = "SELECT d.userId, u.fullName
                   FROM doctor d
                   JOIN user u ON d.userId = u.userId
                   WHERE d.workingIn = $deptId";
    $doctors = $conn->query($sqlDoctors);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Get Appointment</title>
</head>
<body>

<!-- Navigation -->
<form>
    <button type="button" onclick="history.back()"> Back</button>
    <button type="button" onclick="history.forward()">Forward </button>
</form>
<form action="Home.php" method="get">
    <button type="submit"> Home Page</button>
</form>

<h1>New Appointment</h1>

<?php if ($feedback): ?>
    <p><strong><?= $feedback ?></strong></p>
<?php endif; ?>

<form method="POST" action="GetAppointment.php">
    <label>Patient ID:</label>
    <input type="number" name="patientId" required value="<?= $_POST['patientId'] ?? '' ?>"><br><br>

    <label>Select Department:</label>
    <select name="departmentId" onchange="this.form.submit()" required>
        <option value="">Choose</option>
        <?php while ($row = $departments->fetch_assoc()): ?>
            <option value="<?= $row['departmentId'] ?>" <?= ($deptId == $row['departmentId']) ? 'selected' : '' ?>>
                <?= $row['name'] ?>
            </option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <?php if (!is_null($deptId)): ?>
        <label>Select Doctor:</label>
        <select name="userId" onchange="this.form.submit()" required>
            <option value="">Choose</option>
            <?php while ($doc = $doctors->fetch_assoc()): ?>
                <option value="<?= $doc['userId'] ?>" <?= ($selectedDoctorId == $doc['userId']) ? 'selected' : '' ?>>
                    <?= $doc['fullName'] ?>
                </option>
            <?php endwhile; ?>
        </select>
        <br><br>
    <?php endif; ?>

    <?php if (!is_null($deptId) && !is_null($selectedDoctorId)): ?>
        <label>Date and Time:</label>
        <input type="datetime-local" name="date" required><br><br>

        <button type="submit" name="confirmAppointment">Confirm</button>
    <?php endif; ?>
</form>

</body>
</html>

<?php
$conn->close();
?>
