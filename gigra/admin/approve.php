<?php
include("../config/db.php");

$id = $_GET['id'];

$conn->query("UPDATE loan_applications SET status='approved' WHERE id=$id");

header("Location: loans.php");
?>