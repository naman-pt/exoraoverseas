<?php
include 'include/connection.php';
$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM invoices WHERE id=$id");
header('Location: invoice-list.php');
?>