<?php
include "dbb.php";

$roll = $_POST['roll'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$otp = rand(100000, 999999);

$conn->query("INSERT INTO students (roll_no,email,password,otp)
VALUES ('$roll','$email','$password','$otp')");

if (mail($email, "OTP", "Your OTP is $otp")) {
    echo "OTP SENT";
} else {
    echo "MAIL FAILED";
}


header("Location: v_otp.html");
?>
