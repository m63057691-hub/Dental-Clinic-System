<?php
include "db.php";
include "header.php";


if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM patients WHERE id=$id";
    $conn->query($sql);
}

header("Location: patients.php");
?>