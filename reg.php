<?php
$servername="sql300.infinityfree.com"; // or your server
$username="if0_40768160";
$password="Hsptl789";
$database="if0_40768160_patient";

$con = new mysqli($servername,$username,$password,$database);

if($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if(isset($_POST['register'])) {
    $fname  = $_POST['fname'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $dob    = $_POST['dob'];
    $gender = $_POST['gender'];
    $pass   = $_POST['password']; // or use password_hash() for security

    $sql = "INSERT INTO patient (fname,email,phone,dob,gender,pass)
            VALUES ('$fname','$email','$phone','$dob','$gender','$pass')";

    if($con->query($sql) === TRUE) {
        echo "<h2>Registration Successful</h2>
              <a href='login.html'>Login</a>";
    } else {
        echo "Registration Failed: " . $con->error;
    }
}
?>
