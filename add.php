<?php include "database.php"; ?>

<?php
if(isset($_POST['ajouter'])){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("INSERT INTO etudiant(nom, prenom, age) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $prenom, $age]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Étudiant</title>
<link rel="stylesheet" href="style2.css">
</head>
<body>

<div class="form-container">
  <h2>Ajouter un Étudiant</h2>

  <form method="post">
    <label>Nom</label>
    <input type="text" name="nom" required>

    <label>Prénom</label>
    <input type="text" name="prenom" required>

    <label>Âge</label>
    <input type="number" name="age" required>

    <button type="submit" name="ajouter">Ajouter</button>
  </form>
</div>

</body>
</html>
