<?php
include "db.php";

$id = $_GET['id'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    $conn->query("UPDATE registrations SET name='$name', email='$email' WHERE id=$id");
    header("Location: view.php");
}

$result = $conn->query("SELECT * FROM registrations WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

    <button name="update">Update</button>
</form>