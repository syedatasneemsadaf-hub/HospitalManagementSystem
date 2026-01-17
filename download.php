<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.html");
    exit();
}

$servername = "sql305.infinityfree.com";
$username   = "if0_39852986";
$password   = "batch3csm";
$database   = "if0_39852986_sadaf";

$con = new mysqli($servername, $username, $password, $database);

$id = intval($_GET['id']);
$patient_email = $_SESSION['email'];

// Fetch the report for the logged-in user
$sql = "SELECT report_file, report_name FROM patient_reports WHERE id='$id' AND patient_email='$patient_email'";
$res = $con->query($sql);

if($res->num_rows == 1){
    $row = $res->fetch_assoc();
    $file = $row['report_file'];
    $filename = basename($file);

    if(file_exists($file)){
        // Force download
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit();
    } else {
        echo "File not found.";
    }
} else {
    echo "Unauthorized access.";
}
?>
