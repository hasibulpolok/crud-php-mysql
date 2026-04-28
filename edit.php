<?php
$db = mysqli_connect("localhost", "root", "", "crud_operation");
$id = $_GET['id'];

$data = mysqli_query($db, "SELECT * FROM student where id = $id");

$row = mysqli_fetch_assoc($data);


if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $sql = "UPDATE student 
            SET name='$name', email='$email', contact='$contact', address='$address' 
            WHERE id=$id";

    mysqli_query($db, $sql);
    header("location:view.php");
}
?>

<form method="POST">

    Name:<br>
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

    Email:<br>
    <input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>

    Contact:<br>
    <input type="text" name="contact" value="<?php echo $row['contact']; ?>"><br><br>

    Address:<br>
    <input type="text" name="address" value="<?php echo $row['address']; ?>"><br><br>

    <button type="submit" name="update">Update</button>

</form>