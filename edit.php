<?php include "database.php"; ?>

<?php
$id = $_GET['id'];
$et = $conn->query("SELECT * FROM etudiant WHERE id=$id")->fetch();

if(isset($_POST['modifier'])){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("UPDATE etudiant SET nom=?, prenom=?, age=? WHERE id=?");
    $stmt->execute([$nom, $prenom, $age, $id]);
    header("Location: index.php");
}
?>

<link rel="stylesheet" href="style2.css">

<form method="post">
  <b>Nom:</b> <input type="text" name="nom" value="<?= $et['nom'] ?>" required><br>
  <b>Prénom:</b> <input type="text" name="prenom" value="<?= $et['prenom'] ?>" required><br>
  <b>Age: </b><input type="number" name="age" value="<?= $et['age'] ?>" required><br>
  <button type="submit" name="modifier">Modifier</button>
</form>
