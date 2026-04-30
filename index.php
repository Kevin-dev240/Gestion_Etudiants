<?php include "db.php"; ?>

<?php
$filieres = $pdo->query("SELECT * FROM filieres")->fetchAll();

$etudiants = $pdo->query("
    SELECT e.*, f.nom AS filiere
    FROM etudiants e
    JOIN filieres f ON e.filiere_id = f.id
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestion étudiants</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js"></script>
</head>
<body>

<h2>Ajouter un étudiant</h2>

<form action="traitement.php" method="POST" onsubmit="return validerForm()">
    <input type="text" name="nom" placeholder="Nom">
    <input type="text" name="prenom" placeholder="Prénom">

    <select name="filiere_id">
        <?php foreach ($filieres as $f): ?>
            <option value="<?= $f['id'] ?>"><?= $f['nom'] ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Ajouter</button>
</form>

<h2>Liste des étudiants</h2>

<table>
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Filière</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($etudiants as $e): ?>
    <tr>
        <td><?= $e['nom'] ?></td>
        <td><?= $e['prenom'] ?></td>
        <td><?= $e['filiere'] ?></td>
        <td>
            <a href="update.php?id=<?= $e['id'] ?>">Modifier</a>
            <a href="delete.php?id=<?= $e['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>