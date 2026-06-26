<?php // Début du bloc de code PHP
$host = "localhost"; // Définit l'adresse de l'hôte de la base de données
$user = "root"; // Définit le nom d'utilisateur pour la connexion à la base de données
$pass = ""; // Définit le mot de passe pour la connexion à la base de données (vide par défaut pour XAMPP)
$db = "wabisabi"; // Définit le nom de la base de données à utiliser

$conn = new mysqli($host, $user, $pass, $db); // Tente d'établir une nouvelle connexion à la base de données MySQL

if ($conn->connect_error){ // Vérifie si la connexion à la base de données a échoué
    die("connexion echouee :" .$conn->connect_error); // Arrête l'exécution du script et affiche un message d'erreur de connexion
} // Fin du bloc if
