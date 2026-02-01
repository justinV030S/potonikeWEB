<?php
session_start();
require_once 'database.php';
if (isset($_SESSION['user'])) {
    header('Location: domov.php');
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $geslo = trim($_POST['geslo'] ?? '');

    if ($email && $geslo) {
        $sql = "SELECT id, ime, email, geslo_hash, je_admin FROM uporabniki WHERE email = ?";
        $params = array($email);
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt && ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
            if (password_verify($geslo, $row['geslo_hash'])) {
                $_SESSION['user'] = [
                    'id' => $row['id'],
                    'ime' => $row['ime'],
                    'email' => $row['email'],
                    'je_admin' => $row['je_admin']
                ];
                header('Location: domov.php');
                exit();
            } else {
                $message = 'Napačen email ali geslo!';
            }
        } else {
            $message = 'Napačen email ali geslo!';
        }
    } else {
        $message = 'Vnesite email in geslo!';
    }
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Prijava | Potonike Vöröš</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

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


<!-- PRIJAVA OBRAZEC -->
 <section class="popular-section">
<main class="main-content">
  <div class="container py-5 fade-in">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="registration-card fade-in">
        <h2 class="mb-4">Prijava</h2>
        <?php if ($message): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" id="email" required>
          </div>
          <div class="mb-3">
            <label for="geslo" class="form-label">Geslo</label>
            <input type="password" name="geslo" class="form-control" id="geslo" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Prijava</button>
        </form>
        <div class="mt-3 text-center">
          <a href="register.php">Nimate računa? Registracija</a>
        </div>
        </div>
      </div>
    </div>
  </div>
</main>
</section>
<footer>
    <div class="footer-content">
      <p>&copy; 2025 Potonike Vöröš | Izdelano z ljubeznijo v Sloveniji &nbsp;|&nbsp; <a href="pogoji.php" style="color:#FFFFFF; text-decoration:none; font-weight:600;">Pogoji poslovanja</a></p>
    </div>
  </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>

