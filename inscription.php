<?php
// Active l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inclut le fichier de configuration de la base de données.
include("config.php");

// Fonction pour afficher une page de message stylisée
function renderMessagePage($type, $message, $redirectUrl = 'form_cons.html', $delay = 3) {
    $title = ($type === 'success') ? 'Succès' : 'Erreur';
    $class = ($type === 'success') ? 'success' : 'error';

    echo "<!DOCTYPE html>
    <html lang='fr'>
    <head>
      <meta charset='utf-8'>
      <meta content='width=device-width, initial-scale=1.0' name='viewport'>
      <title>$title - Wabi Sabi</title>
      <link href='assets/img/favicon.png' rel='icon'>
      <link href='https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Playfair+Display:wght@700&display=swap' rel='stylesheet'>
      <link href='assets/vendor/bootstrap/css/bootstrap.min.css' rel='stylesheet'>
      <link href='assets/vendor/bootstrap-icons/bootstrap-icons.css' rel='stylesheet'>
      <link href='assets/css/main.css' rel='stylesheet'>
      <style>
        .msg-section {
          padding: 120px 0;
          min-height: 100vh;
          display: flex;
          align-items: center;
          justify-content: center;
          position: relative;
        }
        .msg-bg {
          position: absolute;
          inset: 0;
          display: block;
          width: 100%;
          height: 100%;
          object-fit: cover;
          z-index: 1;
        }
        .msg-section::before {
          content: '';
          background: color-mix(in srgb, var(--background-color), transparent 40%);
          position: absolute;
          inset: 0;
          z-index: 2;
        }
        .msg-container {
          position: relative;
          z-index: 3;
          width: 100%;
          max-width: 500px;
          padding: 15px;
        }
        .msg-card {
          background: rgba(12, 11, 9, 0.85);
          border: 1px solid color-mix(in srgb, var(--accent-color), transparent 50%);
          padding: 45px 35px;
          box-shadow: 0px 15px 35px rgba(0, 0, 0, 0.6);
          border-radius: 8px;
          text-align: center;
        }
        .msg-card h2 {
          font-size: 28px;
          font-weight: 700;
          font-family: var(--heading-font);
          margin-bottom: 20px;
        }
        .msg-card h2.success {
          color: #cda45e; /* Gold color matching theme */
        }
        .msg-card h2.error {
          color: #df1529; /* Red */
        }
        .msg-card p {
          font-size: 16px;
          color: var(--default-color);
          margin-bottom: 25px;
          line-height: 1.6;
        }
        .msg-card .btn-redirect {
          color: var(--default-color);
          border: 2px solid var(--accent-color);
          background: transparent;
          padding: 10px 25px;
          transition: 0.4s;
          border-radius: 50px;
          font-weight: 600;
          text-transform: uppercase;
          letter-spacing: 1px;
          text-decoration: none;
          display: inline-block;
        }
        .msg-card .btn-redirect:hover {
          background: var(--accent-color);
          color: var(--contrast-color);
        }
      </style>
      <meta http-equiv='refresh' content='$delay;url=$redirectUrl'>
    </head>
    <body class='index-page'>
      <main class='main'>
        <section class='msg-section'>
          <img src='assets/img/testimonials/Welcome.jpg' alt='' class='msg-bg'>
          <div class='msg-container'>
            <div class='msg-card'>
              <h2 class='$class'>$title</h2>
              <p>$message</p>
              <a href='$redirectUrl' class='btn-redirect'>Continuer</a>
            </div>
          </div>
        </section>
      </main>
    </body>
    </html>";
    exit();
}

// Vérifie si toutes les données nécessaires ont été soumises via la méthode POST.
if (isset(
    $_POST['nom'],
    $_POST['prenom'],
    $_POST['dateNaissance'],
    $_POST['genre'],
    $_POST['email'],
    $_POST['telephone'],
    $_POST['adresse'],
    $_POST['filiere']
)) {
    // Récupère et nettoie les données du formulaire
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $dateNaissance = $_POST['dateNaissance'];
    $genre = $_POST['genre'];
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);
    $filiere = $_POST['filiere'];

    // Validation basique des champs.
    if (empty($nom) || empty($prenom) || empty($dateNaissance) || empty($genre) || empty($email) || empty($telephone) || empty($adresse) || empty($filiere)) {
        renderMessagePage('error', "Erreur : Tous les champs sont obligatoires.", 'form_cons.html', 5);
    }

    // Validation du format de l'adresse e-mail.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        renderMessagePage('error', "Erreur : Format d'adresse e-mail invalide.", 'form_cons.html', 5);
    }

    // Prépare la requête SQL pour insérer dans 'patients'
    $stmt = $conn->prepare("INSERT INTO patients (nom, prenom, `date de naissance`, genre, email, telephone, adresse, `filiere programme`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        renderMessagePage('error', "Erreur de préparation SQL : " . $conn->error, 'form_cons.html', 5);
    }

    $stmt->bind_param("ssssssss", $nom, $prenom, $dateNaissance, $genre, $email, $telephone, $adresse, $filiere);

    if ($stmt->execute()) {
        renderMessagePage('success', "Les données ont été enregistrées avec succès.", 'form_cons.html');
    } else {
        renderMessagePage('error', "Erreur lors de l'enregistrement : " . $stmt->error, 'form_cons.html', 5);
    }

    $stmt->close();
} else {
    renderMessagePage('error', "Veuillez soumettre le formulaire correctement.", 'form_cons.html', 5);
}

$conn->close();
?>