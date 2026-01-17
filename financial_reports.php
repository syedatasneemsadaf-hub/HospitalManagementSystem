<?php
session_start();
if(!isset($_SESSION['usertype']) || $_SESSION['usertype'] != 'admin'){
    header("Location: login.html");
    exit();
}

$con = new mysqli("sql300.infinityfree.com","if0_40768160","Hsptl789","if0_40768160_patient");
if($con->connect_error) die("Connection failed: ".$con->connect_error);

// Fetch total invoices, payments
$billing_res = $con->query("SELECT type, SUM(amount) as total FROM billing GROUP BY type");
$totals = ['Invoice'=>0,'Payment'=>0];
while($row = $billing_res->fetch_assoc()){
    $totals[$row['type']] = $row['total'];
}

// Fetch total approved claims
$claims_res = $con->query("SELECT SUM(amount) as total_claims FROM insurance_claims WHERE status='Approved'");
$total_claims = $claims_res->fetch_assoc()['total_claims'] ?? 0;

// Calculate net profit
$net_profit = ($totals['Invoice'] + $totals['Payment']) - $total_claims;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Financial Reports - MediSys</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

<header class="bg-purple-700 text-white p-4 text-center text-2xl font-bold">
MediSys Admin - Financial Reports
</header>

<div class="max-w-4xl mx-auto p-8">
    <h2 class="text-3xl font-bold text-purple-700 mb-6">Financial Summary</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-semibold text-purple-700 mb-2">Total Invoices</h3>
            <p class="text-gray-700 text-2xl">$<?= number_format($totals['Invoice'],2) ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-semibold text-purple-700 mb-2">Total Payments</h3>
            <p class="text-gray-700 text-2xl">$<?= number_format($totals['Payment'],2) ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-semibold text-purple-700 mb-2">Approved Claims</h3>
            <p class="text-gray-700 text-2xl">$<?= number_format($total_claims,2) ?></p>
        </div>
    </div>

    <div class="mt-8 bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-semibold text-purple-700 mb-2">Net Profit</h3>
        <p class="text-gray-700 text-2xl">$<?= number_format($net_profit,2) ?></p>
    </div>
</div>

</body>
</html>
