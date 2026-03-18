<?php
include "db.php";

$id = $_GET['id'];

$conn->query("UPDATE registrations SET status='active' WHERE id=$id");

header("Location: recyclebin.php");
?>