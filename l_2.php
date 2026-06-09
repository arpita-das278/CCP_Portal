<?php
session_start();
include 'dbb.php';

if(isset($_POST['registration_no'])) {

    $reg = $_POST['registration_no'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE reg='$reg'";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Verify password
        if(password_verify($password, $row['password'])) {

            $_SESSION['reg'] = $row['reg'];
            $_SESSION['username'] = $row['username'];

            echo "<script> window.location='dashboard_2.php';</script>";

        } else {
            echo "<script>alert('Wrong Password'); window.location='login_2.html';</script>";
        }

    } else {
        echo "<script>alert('User Not Found'); window.location='login_2.html';</script>";
    }
}
?>