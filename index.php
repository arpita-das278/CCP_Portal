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
                header("location:about_us_052525.html");
                }
    $city=$_POST['City'];
    $comment=$_POST['Comment'];

    $host='localhost:3307:3307';
    $user='root';
    $pass='';
    $dbname='my_website';
    $conn=mysqli_connect($host,$user,$pass,$dbname);
    $sql="INSERT INTO `privatess`(`name`, `email`, `mobile`, `city`, `comment`) VALUES ('$name','$email','$mobile','$city','$comment')";
    mysqli_query($conn,$sql);
}