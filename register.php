<?php
if(isset($_POST['submit'])){
    $name=$_POST['Name'];
$mobile=$_POST['Mobile'];
    if(preg_match("/^([0-9]{10})$/",$mobile)){
        
    }
    else{
            echo"Invalid Mobile Number.   -----";
            return 0;
    }
$email=$_POST['Email'];
    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
         {
            echo"Email is invalid.";
            return 0;
    
        }
    else{
        header("location:webpage.html");
        }
    $message=$_POST['Messages'];
    $host='localhost:3307:3307';
    $user='root';
    $pass='';
    $dbname='my_website';
    $conn=mysqli_connect($host,$user,$pass,$dbname);
    $sql="INSERT INTO `contactes`(`name`, `email`, `mobile`, `message`) VALUES ('$name','$email','$mobile','$message')";
    mysqli_query($conn,$sql);
}