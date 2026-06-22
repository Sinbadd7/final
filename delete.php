<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM category WHERE id=$id");

header("Location: index.php?success=deleted");
exit();
?>