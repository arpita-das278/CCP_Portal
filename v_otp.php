<?php
include "dbb.php";

$otp = $_POST['otp'];

$res = $conn->query("SELECT * FROM students WHERE otp='$otp'");

if ($res->num_rows == 1) {
    $conn->query("UPDATE students SET verified=1, otp=NULL WHERE otp='$otp'");
    echo "OTP Verified. You can login now.";
} else {
    echo "Invalid OTP";
}
?>
