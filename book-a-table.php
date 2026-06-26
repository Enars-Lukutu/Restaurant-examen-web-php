<?php
session_start();
include('../config.php');

// Vérifier si le client est connecté
if (!isset($_SESSION['client_id'])) {
    header('Location: ../login.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['date']) && !empty($_POST['time']) && !empty($_POST['people'])) {
        $date_reservation = $_POST['date'];
        $heure_reservation = $_POST['time'];
        $nombre_personne = trim($_POST['people']);
        $message = isset($_POST['message']) ? trim($_POST['message']) : '';
        $id_client = $_SESSION['client_id'];

        $stmt = $conn->prepare("INSERT INTO RESERVATION (DATE_RESERVATION, HEURE_RESERVATION, NOMBRE_PERSONNE, MESSAGE, ID_CLIENT) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            echo "Erreur de base de données : " . $conn->error;
            exit();
        }

        $stmt->bind_param("ssssi", $date_reservation, $heure_reservation, $nombre_personne, $message, $id_client);

        if ($stmt->execute()) {
            echo "OK";
        } else {
            echo "Erreur lors de la réservation : " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Veuillez remplir tous les champs obligatoires (Date, Heure, Nombre de personnes).";
    }
} else {
    echo "Méthode non autorisée.";
}
$conn->close();
?>
