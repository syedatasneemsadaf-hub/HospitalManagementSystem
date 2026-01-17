<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

/* =======================
   ACCESS CONTROL
======================= */
if (!isset($_SESSION['email']) || $_SESSION['usertype'] !== 'doctor') {
    header("Location: login.html");
    exit();
}

$doctor_email = $_SESSION['email']; // store doctor email

/* =======================
   DATABASE CONNECTION
======================= */
$servername = "sql300.infinityfree.com";
$username   = "if0_40768160";
$password   = "Hsptl789";
$dbname     = "if0_40768160_patient";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed");
}

/* =======================
   HANDLE REPORT UPLOAD
======================= */
$message = "";

if (isset($_POST['upload'])) {

    $patient_email = trim($_POST['patient_email']);
    $report_name   = trim($_POST['report_name']);

    if (empty($patient_email) || empty($report_name)) {
        $message = "All fields are required.";
    } elseif (!isset($_FILES['report_file']) || $_FILES['report_file']['error'] != 0) {
        $message = "File upload error.";
    } else {

        $upload_dir = "uploads/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $original_name = basename($_FILES['report_file']['name']);
        $file_ext = pathinfo($original_name, PATHINFO_EXTENSION);

        // Allowed file types
        $allowed_types = ['pdf', 'jpg', 'jpeg', 'png', 'txt'];
        if (!in_array(strtolower($file_ext), $allowed_types)) {
            $message = "Invalid file type. Only PDF, JPG, PNG, TXT allowed.";
        } else {

            // Unique file name
            $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
            $target_file = $upload_dir . $new_file_name;

            if (move_uploaded_file($_FILES['report_file']['tmp_name'], $target_file)) {

               $stmt = $conn->prepare("
    INSERT INTO patient_reports 
    (patient_email, report_name, report_file, upload_date, uploaded_by) 
    VALUES (?, ?, ?, NOW(), ?)
");

                $stmt->bind_param("ssss", $patient_email, $report_name, $target_file, $doctor_email);

                if ($stmt->execute()) {
                    $message = "Report uploaded successfully for $patient_email";
                } else {
                    $message = "Database error while saving report.";
                }

                $stmt->close();
            } else {
                $message = "Failed to move uploaded file.";
            }
        }
    }
}

/* =======================
   FETCH PATIENT LIST
======================= */
$patients = $conn->query("
    SELECT fname, email
    FROM patient
    ORDER BY fname ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Patient Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e3f2fd;
            padding: 30px;
        }
        .container {
            background: #fff;
            padding: 25px;
            max-width: 500px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0d47a1;
        }
        label {
            margin-top: 15px;
            display: block;
            font-weight: bold;
            color: #1565c0;
        }
        input[type="text"],
        input[list],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #90caf9;
        }
        input[type="submit"] {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background: #1976d2;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
            border-radius: 8px;
        }
        input[type="submit"]:hover {
            background: #0d47a1;
        }
        .message {
            text-align: center;
            margin-bottom: 15px;
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Upload Patient Report</h2>

    <?php if (!empty($message)) : ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Select Patient (Email)</label>
        <input list="patient_list" name="patient_email" required>
        <datalist id="patient_list">
            <?php
            if ($patients && $patients->num_rows > 0) {
                while ($row = $patients->fetch_assoc()) {
                    echo "<option value='{$row['email']}'>{$row['fname']}</option>";
                }
            }
            ?>
        </datalist>

        <label>Report Name</label>
        <input type="text" name="report_name" placeholder="e.g. Blood Test Report" required>

        <label>Upload Report File</label>
        <input type="file" name="report_file" required>

        <input type="submit" name="upload" value="Upload Report">

    </form>
</div>

</body>
</html>
