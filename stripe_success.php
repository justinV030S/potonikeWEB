<?php
require 'vendor/autoload.php';
require 'database.php';
\Stripe\Stripe::setApiKey('sk_test_51Ro0NpGdZL9pXlXoG18E9p9nd3ncdUbSm2AsRsU6ujcPJzimdBWX8eu9PNAGnF3LYsdLK2Qv3VEnWnqq6LzRQyj500KCyDwxk8');
$session_id = $_GET['session_id'] ?? null;
$narocilo_id = $_GET['narocilo_id'] ?? null;
$status = '';
$error = '';
if (!$session_id || !$narocilo_id) {
  $error = 'Napaka: Manjka session_id ali narocilo_id.';
} else {
  try {
    $session = \Stripe\Checkout\Session::retrieve($session_id);
    if ($session && $session->payment_status === 'paid') {
      $transakcija_id = $session->payment_intent;
      // Posodobi status v bazi
      $sql1 = "UPDATE narocila SET status = 'plačano' WHERE id = ?";
      sqlsrv_query($conn, $sql1, [$narocilo_id]);
      // Posodobi ali vstavi placilo
      $sql_check = "SELECT id FROM placila WHERE narocilo_id = ?";
      $stmt_check = sqlsrv_query($conn, $sql_check, [$narocilo_id]);
      if ($stmt_check && ($row = sqlsrv_fetch_array($stmt_check, SQLSRV_FETCH_ASSOC))) {
        $sql2 = "UPDATE placila SET stanje = 'plačano', transakcija_id = ?, nacin_placila = 'stripe', cas_placila = GETDATE() WHERE narocilo_id = ?";
        sqlsrv_query($conn, $sql2, [$transakcija_id, $narocilo_id]);
      } else {
        $sql2 = "INSERT INTO placila (narocilo_id, nacin_placila, stanje, transakcija_id, cas_placila) VALUES (?, 'stripe', 'plačano', ?, GETDATE())";
        sqlsrv_query($conn, $sql2, [$narocilo_id, $transakcija_id]);
      }
      $status = 'success';
    } else {
      $error = 'Plačilo ni bilo uspešno ali ni najdeno.';
    }
  } catch (Exception $e) {
    $error = 'Napaka pri preverjanju plačila: ' . htmlspecialchars($e->getMessage());
  }
}
?>
<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Plačilo uspešno | Potonike Vöröš</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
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

  <section class="fade-in">
    <div class="container py-5">
      <div class="row justify-content-center align-items-center">
        <div class="col-lg-8 col-xl-7">
          <div class="card shadow rounded-4 border-success" style="background:#f8fff8;">
            <div class="card-body p-5 text-center">
              <?php if ($status === 'success'): ?>
                <h2 class="mb-3" style="color:#2e7d32;"><i class="bi bi-check-circle-fill"></i> Plačilo uspešno!</h2>
                <p class="lead mb-4">Vaše naročilo je bilo uspešno plačano s kartico (Stripe).<br>Hvala za nakup!</p>
                <a href="trgovina.php" class="btn btn-success px-4">Nazaj v trgovino</a>
              <?php else: ?>
                <div class="alert alert-danger" role="alert">
                  <?= $error ?>
                </div>
                <a href="trgovina.php" class="btn btn-outline-danger mt-3">Nazaj v trgovino</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="footer-content">
      <p>&copy; 2025 Potonike Vöröš | Izdelano z ljubeznijo v Sloveniji &nbsp;|&nbsp; <a href="pogoji.php" style="color:#FFFFFF; text-decoration:none; font-weight:600;">Pogoji poslovanja</a></p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
