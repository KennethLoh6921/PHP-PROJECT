<?php

$id = $_GET["id"];

$db = new PDO("mysql:host=localhost;dbname=project", "root");
$delete = "DELETE FROM product WHERE product.id = $id";
$statement = $db->prepare($delete);
$statement->execute();

header("Location: manage-product.php ")

?>