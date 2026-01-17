<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

$email = $_SESSION['email'];

/* DATABASE CONNECTION */
$con = new mysqli(
    "sql300.infinityfree.com",
    "if0_40768160",
    "Hsptl789",
    "if0_40768160_patient"
);

if ($con->connect_error) {
    die("Database connection failed");
}

/* FETCH PATIENT DETAILS */
$result = $con->query(
    "SELECT fname, email, phone, dob, gender 
     FROM patient 
     WHERE email='$email'"
);

if ($result->num_rows == 0) {
    die("Patient record not found");
}

$patient = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Account Details</title>
    <style>
        body { font-family: Arial; background:#f4f9f6; }
        .box {
            max-width:700px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 5px 12px rgba(0,0,0,0.1);
        }
        h2 { color:#2563eb; text-align:center; }
        p { font-size:16px; margin:8px 0; }
        button {
            margin-top:20px;
            padding:12px 20px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:16px;
        }
        button:hover { background:#1e40af; }
        .btn-green {
            background:#2c7a4b;
        }
        .btn-green:hover {
            background:#25633c;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>My Account Details</h2>

    <p><b>Name:</b> <?php echo htmlspecialchars($patient['fname']); ?></p>
    <p><b>Email:</b> <?php echo htmlspecialchars($patient['email']); ?></p>
    <p><b>Phone:</b> <?php echo htmlspecialchars($patient['phone']); ?></p>
    <p><b>DOB:</b> <?php echo htmlspecialchars($patient['dob']); ?></p>
    <p><b>Gender:</b> <?php echo htmlspecialchars($patient['gender']); ?></p>

    <!-- DOWNLOAD MEDICAL HISTORY -->
    <a href="download_medical_history_image.php">
        <button class="btn-green">
            Download Medical History
        </button>
    </a>

</div>

</body>
</html>
