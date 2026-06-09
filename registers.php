<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $reg = $_POST["reg"];
    $dept= $_POST["dept"];
    $sem = $_POST["sem"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $Email=$_POST["Email"];
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
                 {
                    echo"Email is invalid.";
                    return 0;
                }
    $sql = "INSERT INTO users (username,reg,dept,sem,password,Email) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $username,$reg ,$dept,$sem,$password,$Email);

    if ($stmt->execute()) {
        header("location:coll.html");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

