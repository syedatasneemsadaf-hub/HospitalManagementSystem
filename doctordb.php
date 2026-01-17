<?php
/* Database connection */
$conn = new mysqli(
    "sql300.infinityfree.com",
    "if0_40768160",
    "Hsptl789",
    "if0_40768160_patient"
);

if ($conn->connect_error) {
    die("Database connection failed");
}

/* Fetch ONLY doctors */
$sql = "SELECT fname, email, phone, gender FROM patient WHERE usertype = 'doctor'";
$result = $conn->query($sql);

/* Random specializations */
$specializations = [
    "Cardiologist",
    "Dermatologist",
    "Neurologist",
    "Orthopedic Surgeon",
    "Pediatrician",
    "Gynecologist",
    "General Physician",
    "ENT Specialist",
    "Psychiatrist"
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Our Doctors | Hospital Management</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f2f8ff;
        }

        h2 {
            text-align: center;
            margin: 30px 0;
            color: #0d47a1;
        }

        .doctors {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            padding: 0 40px 40px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .avatar {
            width: 90px;
            height: 90px;
            background: #0288d1;
            color: #fff;
            font-size: 36px;
            font-weight: 600;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        .spec {
            color: #0288d1;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .info {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>

<body>

<h2><i class="fa-solid fa-user-doctor"></i> Our Doctors</h2>

<div class="doctors">

<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        /* Assign random specialization */
        $randomSpec = $specializations[array_rand($specializations)];

        /* Avatar letter */
        $letter = strtoupper(substr($row['fname'], 0, 1));
        ?>
        <div class="card">
            <div class="avatar"><?= $letter ?></div>
            <h3><?= htmlspecialchars($row['fname']) ?></h3>
            <div class="spec"><?= $randomSpec ?></div>
            <div class="info">
                <p><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($row['email']) ?></p>
                <p><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($row['phone']) ?></p>
                <p><i class="fa-solid fa-venus-mars"></i> <?= htmlspecialchars($row['gender']) ?></p>
            </div>
        </div>
        <?php
    }
} else {
    echo "<p style='text-align:center;'>No doctors found</p>";
}
?>

</div>

</body>
</html>

<?php $conn->close(); ?>
