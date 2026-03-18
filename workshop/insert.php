<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];
$course = $_POST['course'];
$gender = $_POST['gender'];

$hobbies = "";
if(isset($_POST['hobbies'])){
    $hobbies = implode(",", $_POST['hobbies']);
}

$sql = "INSERT INTO registrations (name, email, age, course, gender, hobbies, status)
        VALUES ('$name', '$email', '$age', '$course', '$gender', '$hobbies', 'active')";

$conn->query($sql);

header("Location: view.php");
?>