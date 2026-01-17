<?php
session_start();
if(!isset($_SESSION['usertype']) || $_SESSION['usertype'] != 'admin'){
    header("Location: login.html");
    exit();
}

$con = new mysqli("sql300.infinityfree.com","if0_40768160","Hsptl789","if0_40768160_patient");
if($con->connect_error) die("Connection failed: ".$con->connect_error);

// Fetch patients
$patients_res = $con->query("SELECT email, fname FROM patient ORDER BY fname ASC");

if(isset($_POST['record_payment'])){
    $patient_email = $_POST['patient_email'];
    $amount = $_POST['amount'];
    $method = $_POST['method'];
    $status = $_POST['status'];

    // Insert into billing table with type 'Payment'
    $stmt = $con->prepare("INSERT INTO billing (patient_email, type, amount, method, status) VALUES (?, 'Payment', ?, ?, ?)");
    $stmt->bind_param("sdss", $patient_email, $amount, $method, $status);
    $stmt->execute();
    $stmt->close();

    $msg = "Payment recorded!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Payments</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

<header class="bg-purple-700 text-white p-4 text-center text-2xl font-bold">
MediSys Admin - Payments
</header>

<div class="max-w-3xl mx-auto p-6">
    <?php if(isset($msg)) echo "<div class='bg-green-200 text-green-800 p-3 rounded mb-4'>$msg</div>"; ?>

    <form method="POST" class="bg-white p-6 rounded-xl shadow-lg space-y-4">
        <h2 class="text-2xl font-bold text-purple-700 mb-4">Record Payment</h2>

        <label class="font-semibold">Select Patient</label>
        <select name="patient_email" required class="w-full border p-2 rounded">
            <option value="">-- Choose Patient --</option>
            <?php while($row = $patients_res->fetch_assoc()){
                echo "<option value='".$row['email']."'>".$row['fname']." (".$row['email'].")</option>";
            } ?>
        </select>

        <input type="number" name="amount" placeholder="Amount" required class="w-full border p-2 rounded"/>
        <input type="text" name="method" placeholder="Payment Method (Cash/Card/etc.)" required class="w-full border p-2 rounded"/>
        <select name="status" required class="w-full border p-2 rounded">
            <option value="">Select Status</option>
            <option value="Pending">Pending</option>
            <option value="Paid">Paid</option>
        </select>

        <button type="submit" name="record_payment" class="w-full bg-purple-700 text-white p-2 rounded hover:bg-purple-800">Record Payment</button>
    </form>
</div>

</body>
</html>
