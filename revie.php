<?php
if(isset($_POST['submit'])){
    $name=$_POST['Name'];
    $email=$_POST['Email'];
       if(!filter_var($email, FILTER_VALIDATE_EMAIL))
                 {
                    echo"Email is invalid.";
                    return 0;
                }
        else{
                header("location:reveiew.html");
                }
    $comment=$_POST['Comment'];

    $host='localhost:3307:3307';
    $user='root';
    $pass='';
    $dbname='my_website';
    $conn=mysqli_connect($host,$user,$pass,$dbname);
    $sql="INSERT INTO `review`(`Name`, `Email`, `Comment`) VALUES ('$name','$email','$comment')";
    mysqli_query($conn,$sql);
}