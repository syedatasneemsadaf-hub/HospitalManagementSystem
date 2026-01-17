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

if(isset($_POST['create_claim'])){
    $patient_email = $_POST['patient_email'];
    $claim_number = $_POST['claim_number'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];

    $stmt = $con->prepare("INSERT INTO insurance_claims (patient_email, claim_number, amount, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $patient_email, $claim_number, $amount, $status);
    $stmt->execute();
    $stmt->close();

    $msg = "Claim created successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Insurance Claim</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

<header class="bg-purple-700 text-white p-4 text-center text-2xl font-bold">
MediSys Admin - Insurance Claims
</header>

<div class="max-w-3xl mx-auto p-6">
    <?php if(isset($msg)) echo "<div class='bg-green-200 text-green-800 p-3 rounded mb-4'>$msg</div>"; ?>

    <form method="POST" class="bg-white p-6 rounded-xl shadow-lg space-y-4">
        <h2 class="text-2xl font-bold text-purple-700 mb-4">Create Insurance Claim</h2>

        <label class="font-semibold">Select Patient</label>
        <select name="patient_email" required class="w-full border p-2 rounded">
            <option value="">-- Choose Patient --</option>
            <?php while($row = $patients_res->fetch_assoc()){
                echo "<option value='".$row['email']."'>".$row['fname']." (".$row['email'].")</option>";
            } ?>
        </select>

        <input type="text" name="claim_number" placeholder="Claim Number" required class="w-full border p-2 rounded"/>
        <input type="number" name="amount" placeholder="Amount" required class="w-full border p-2 rounded"/>
        <select name="status" required class="w-full border p-2 rounded">
            <option value="">Select Status</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
        </select>

        <button type="submit" name="create_claim" class="w-full bg-purple-700 text-white p-2 rounded hover:bg-purple-800">Create Claim</button>
    </form>
</div>

</body>
</html>
