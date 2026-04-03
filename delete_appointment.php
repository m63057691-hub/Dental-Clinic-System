<?php
include "db.php";
include "header.php";


$id = $_GET['id'];

$sql = "DELETE FROM appointments WHERE id=$id";

$conn->query($sql);

header("Location: appointments.php");
?>