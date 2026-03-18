<?php
include "db.php";

$id = $_GET['id'];

$conn->query("UPDATE registrations SET status='deleted' WHERE id=$id");

header("Location: view.php");
?>