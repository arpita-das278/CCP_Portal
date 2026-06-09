<DOCTYPE html>
    <html>
    <head>
    <tittle>----College Website Template----</tittle>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <body>
        <div class="right">
            <h2>Contact Us</h2>
                 <form action="register.php" method="post">
                    Name:<input type="text" placeholder="Name" name="Name"><br>
                    Email:<input type="email" placeholder="******@gmail.com" name="Email" required><br>
                    Mobile:<input type="phone" placeholder="9867******" name="Mobile" required><br>
                    Messages:<textarea rows="4" placeholder="Messages" name="Messages"required></textarea><br>
                <input type="submit" name="submit" value="send"><br>
            
            </form>
        </div>  
    </body>
</html>






<?php
if(isset($_POST['submit'])){
    //header("location:webpage.html");
    $name=$_POST['Name'];
$mobile=$_POST['Mobile'];
    if(preg_match("/^([0-9]{10})$/",$mobile)){
        
    }
    else{
            echo"Invalid Mobile Number.   -----";
            return 0;
    }
$email=$_POST['Email'];
    if(preg_match("/^[a-zA-Z0-9.-]+@[a-zA-Z0-9-]+\[a-zA-Z0-9.]{2,5}$/",$email))
         {
            echo"<br>Email not invalid.";
            return 0;
    
        }
    else{
        echo "<br>Email is invalid.";
        }
    $message=$_POST['Messages'];

    $host='localhost:3307';
    $user='root';
    $pass='';
    $dbname='register';
    $conn=mysqli_connect($host,$user,$pass,$dbname);
    $sql="INSERT INTO `contacts`(`name`, `email`, `moble`, `message`) VALUES ('$name','$email','$mobile','$message')";
    mysqli_query($conn,$sql);
}




