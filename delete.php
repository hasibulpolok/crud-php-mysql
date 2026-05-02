<?php
$db = mysqli_connect("localhost", "root", "", "crud_operation");

$id = $_GET['id'];


$data = mysqli_query($db, "SELECT * FROM student WHERE id = $id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['delete'])) {

    $sql = "DELETE FROM student WHERE id = $id";

    mysqli_query($db, $sql);
    header("location:view.php");
}
?>

<form method="POST">

    <p>Are you sure you want to delete this record?</p>

    Name: <?php echo $row['name']; ?><br>
    Email: <?php echo $row['email']; ?><br>
    Contact: <?php echo $row['contact']; ?><br>
    Address: <?php echo $row['address']; ?><br><br>

    <button type="submit" name="delete">Delete</button>

</form>