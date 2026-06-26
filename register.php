<?php
// Active l'affichage des erreurs pour le débogage (utile sur XAMPP)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("config.php");

function renderMessagePage($type, $message, $redirectUrl = 'register.html', $delay = 3) {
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['phone']) && !empty($_POST['password'])) {
        $nom = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Vérifier d'abord si l'email existe déjà
        $checkStmt = $conn->prepare("SELECT ID FROM CLIENT WHERE MAIL = ?");
        if (!$checkStmt) {
            renderMessagePage('error', "Erreur de base de données : " . $conn->error, 'register.html');
        }
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $checkStmt->close();
            renderMessagePage('error', "Vous possédez déjà un compte avec cet email. Veuillez vous connecter.", 'login.html', 4);
        }
        $checkStmt->close();

        // Insérer le nouveau client
        $stmt = $conn->prepare("INSERT INTO CLIENT (NOM, MAIL, TELEPHONE, PASSWORD) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            renderMessagePage('error', "Erreur de base de données : " . $conn->error, 'register.html');
        }
        $stmt->bind_param("ssss", $nom, $email, $phone, $password);

        if ($stmt->execute()) {
            renderMessagePage('success', "Inscription réussie ! Vous allez être redirigé vers la page de connexion.", 'login.html', 3);
        } else {
            renderMessagePage('error', "Une erreur est survenue lors de l'inscription : " . $stmt->error, 'register.html', 4);
        }
        $stmt->close();
    } else {
        renderMessagePage('error', "Veuillez remplir tous les champs.", 'register.html', 3);
    }
} else {
    header("Location: register.html");
    exit();
}
$conn->close();
?>