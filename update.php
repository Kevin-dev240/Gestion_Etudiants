<?php
include "db.php";

$id = $_GET["id"];

// Récupérer étudiant
$etudiant = $pdo->prepare("SELECT * FROM etudiants WHERE id=?");
$etudiant->execute([$id]);
$e = $etudiant->fetch();

// Récupérer filières
$filieres = $pdo->query("SELECT * FROM filieres")->fetchAll();

// Traitement modification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $filiere = $_POST["filiere_id"];

    $stmt = $pdo->prepare("UPDATE etudiants SET nom=?, prenom=?, filiere_id=? WHERE id=?");
    $stmt->execute([$nom, $prenom, $filiere, $id]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier étudiant</title>

    <!-- Lien CSS IMPORTANT -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- JS validation -->
    <script src="assets/js/script.js"></script>
</head>
<body>

<div class="container">

<h2>Modifier un étudiant</h2>

<form method="POST" onsubmit="return validerForm()">

    <input type="text" name="nom" value="<?= $e['nom'] ?>" placeholder="Nom">
    
    <input type="text" name="prenom" value="<?= $e['prenom'] ?>" placeholder="Prénom">

    <select name="filiere_id">
        <?php foreach ($filieres as $f): ?>
            <option value="<?= $f['id'] ?>" 
                <?= $f['id'] == $e['filiere_id'] ? 'selected' : '' ?>>
                <?= $f['nom'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Modifier</button>

</form>

<a href="index.php">⬅ Retour</a>

</div>

</body>
</html>