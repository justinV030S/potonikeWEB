<?php
session_start();
require_once 'database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = trim($_POST['ime'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $geslo = trim($_POST['geslo'] ?? '');
    $recaptcha = $_POST['g-recaptcha-response'] ?? '';

    if (!$ime || !$email || !$geslo) {
        $message = 'Prosimo, izpolnite vsa polja.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Vnesite veljaven email naslov.';
    } elseif (empty($recaptcha)) {
        $message = 'Potrdite, da niste robot (captcha).';
    } else {
        // preveri reCAPTCHA
        $secret = '6LcCgosrAAAAAGfpBoERtBsYNIlID-_N2p396h9_'; // <-- sem vnesi svoj reCAPTCHA secret key
        $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $recaptcha);
        $captcha_success = json_decode($verify);
        if (empty($captcha_success) || !$captcha_success->success) {
            $message = 'Captcha preverjanje ni uspelo. Poskusite znova.';
        } else {
            $gesloHash = password_hash($geslo, PASSWORD_DEFAULT);
            $sql = "INSERT INTO uporabniki (ime, email, geslo_hash, je_admin) VALUES (?, ?, ?, 0)";
            $params = array($ime, $email, $gesloHash);
            $stmt = sqlsrv_query($conn, $sql, $params);
            if ($stmt) {
                // Samodejna prijava po registraciji
                $_SESSION['user'] = [
                    'id' => sqlsrv_query($conn, "SELECT SCOPE_IDENTITY() AS id")->fields['id'] ?? null,
                    'ime' => $ime
                ];
                header('Location: domov.php');
                exit();
            } else {
                $message = 'Napaka pri registraciji. Morda email že obstaja.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registracija | Potonike Vöröš</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- HEADER / NAV -->
<header class="header">
  <div class="container nav">
    <div class="nav-left">
      <h1><a href="domov.php">Potonike Vöröš</a></h1>
    </div>
    <nav class="nav-right">
      <?php include 'nav.php'; ?>
    </nav>
  </div>
</header>

<!-- REGISTRACIJA OBRAZEC -->
<div class="container py-5 fade-in">
  <div class="row justify-content-center">
    <div class="registration-card">
  <h2 class="mb-4">Registracija</h2>
  <?php if ($message): ?>
    <div class="alert alert-info"><?= $message ?></div>
  <?php endif; ?>
  <form id="registerForm" method="post" autocomplete="off">
    <div class="mb-3">
      <label for="ime" class="form-label">Ime</label>
      <input type="text" name="ime" id="ime" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" id="email" class="form-control" required>
      <div class="invalid-feedback" id="emailError">Vnesite veljaven email naslov.</div>
    </div>
    <div class="mb-3">
      <label for="geslo" class="form-label">Geslo</label>
      <input type="password" name="geslo" id="geslo" class="form-control" required>
    </div>
    <div class="mb-3">
      <div class="g-recaptcha" data-sitekey="6LcCgosrAAAAAOs-KJOQEwLQ2ByplyQqSg5DZQeC
"></div>
    </div>
    <button type="submit" class="btn btn-primary w-100">Registriraj se</button>
  </form>
  <div class="mt-3 text-center">
    <a href="login.php">Že imate račun? Prijava</a>
  </div>
</div>

  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-content">
    <p>&copy; 2025 Potonike Vöröš | Izdelano z ljubeznijo v Sloveniji &nbsp;|&nbsp; <a href="pogoji.php" style="color:#FFFFFF; text-decoration:none; font-weight:600;">Pogoji poslovanja</a></p>
  </div>
</footer>
<script>
  document.getElementById('registerForm').addEventListener('submit', function (e) {
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('emailError');
    const emailPattern = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;

    if (!emailPattern.test(emailInput.value.trim())) {
      e.preventDefault(); // prepreči pošiljanje obrazca
      emailInput.classList.add('is-invalid');
      emailError.style.display = 'block';
    } else {
      emailInput.classList.remove('is-invalid');
      emailError.style.display = 'none';
    }
  });
</script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
