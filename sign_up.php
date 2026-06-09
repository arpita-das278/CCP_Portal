<?php
include 'dbb.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $reg = $_POST['reg'];
    $dept = $_POST['dept'];
    $year = $_POST['year'];
    $sem = $_POST['sem'];
    $email = $_POST['email'];
    $guardian_name = $_POST['guardian_name'];
    $guardian_contact = $_POST['guardian_contact'];
    $password = $_POST['password'];

    // Encrypt password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert data
    $sql = "INSERT INTO `students`(`username`, `reg`, `dept`, `year`, `sem`, `email`, `guardian_name`, `guardian_contact`, `password`) VALUES ('$username','$reg','$dept','$year','$sem','$email','$guardian_name','$guardian_contact','$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Account Created Successfully'); window.location='login_1.html';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>