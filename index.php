<?php include "database.php"; ?>
<?php

include "database.php";  
$etudiants = $conn->query("SELECT * FROM etudiant")->fetchAll();


$etudiants = $conn->query("SELECT * FROM etudiant")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Gestion Étudiants</title>
  <link rel="stylesheet" href="style.css">
  

</head>

<body>

<h1> Liste des Étudiants</h1><br>
<a href="add.php">Ajouter un étudiant</a>
<table border="1" cellpadding="10">
  <tr>
    <th>ID</th><th>Nom</th><th>Prénom</th><th>Age</th><th>Actions</th>
  </tr>

  <?php foreach($etudiants as $e): ?>
  <tr>
    <td><?= $e["id"] ?></td>
    <td><?= $e["nom"] ?></td>
    <td><?= $e["prenom"] ?></td>
    <td><?= $e["age"] ?></td>
    <td>
      <a href="edit.php?id=<?= $e['id'] ?>">Modifier</a>
      <a href="delete.php?id=<?= $e['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
  </tr>
  <?php endforeach; ?>

</table>

</body>
</html>
