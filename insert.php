<?php
$db = mysqli_connect('localhost','root','','crud_operation');
if(!$db){
    echo 'Connecttion failed ';
    
};

if(isset($_POST['insert'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $sql ="INSERT INTO student(name,email,contact,address) VALUES('$name','$email','$contact','$address')";

    if(mysqli_query($db,$sql)){
        echo"data inserted";
        
    }else{
        echo"something wrong";
    }
    
};




?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student Data</title>
</head>
<body>
    
<form action="" method="post">
<label for="name">Name</label><br>
<input type="text" name="name" id="name"><br>
<label for="email">Email</label><br>
<input type="email" name="email" id="email"><br>
<label for="contact">Contact</label><br>
<input type="text" name="contact" id="contact"><br>
<label for="address">Address</label><br>
<input type="text" name="address" id="address"><br>

<input type="submit" value="submit" name="insert">

</form>

</body>
</html>