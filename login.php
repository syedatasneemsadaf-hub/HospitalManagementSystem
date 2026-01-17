<?php
session_start(); // Start the session

// Get the form data
$mail = $_POST['mail'] ?? '';
$pwd  = $_POST['password'] ?? '';
$type = $_POST['usertype'] ?? '';

if (empty($mail) || empty($pwd) || empty($type)) {
    die("Please fill in all fields.");
}

// Database connection
$servername = "sql300.infinityfree.com";
$username   = "if0_40768160";
$password   = "Hsptl789";
$database   = "if0_40768160_patient";

$con = new mysqli($servername, $username, $password, $database);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Prepare a query to check credentials
$stmt = $con->prepare("SELECT email, pass FROM patient WHERE email=? AND pass=?");
$stmt->bind_param("ss", $mail, $pwd);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    // Credentials matched
    $_SESSION['email'] = $mail;
    $_SESSION['usertype'] = $type;

    // Redirect based on user type
    if ($type === "patient") {
        header("Location: main.html"); // patient dashboard
        exit();
    } elseif ($type === "doctor" || $type === "admin") {
        header("Location: main1.html"); // doctor/admin dashboard
        exit();
    } else {
        echo "Invalid user type.";
    }
} else {
    // Invalid credentials
    echo "<body bgcolor='blue'>
            <center>
              <h1>Invalid email or password</h1>
              <a href='login.html' style='color:white;'>Go Back</a>
            </center>
          </body>";
}

$stmt->close();
$con->close();
?>
