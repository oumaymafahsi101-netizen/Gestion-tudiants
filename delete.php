<?php include "database.php"; ?>
<?php
$id = $_GET['id'];
$conn->query("DELETE FROM etudiant WHERE id=$id");
header("Location: index.php");
?>
