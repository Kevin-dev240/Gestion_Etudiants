<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $filiere = $_POST["filiere_id"];

    $sql = "INSERT INTO etudiants (nom, prenom, filiere_id) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $filiere]);

    header("Location: index.php");
}
?>