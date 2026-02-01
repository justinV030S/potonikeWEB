<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Potonike Vöröš</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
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

  <!-- HERO SEKCIJA -->
  <?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
  <?php if (!empty($_SESSION['user']['ime'])): ?>
    <div class="container mt-4">
      <div class="alert alert-success text-center" style="font-family: 'Segoe Script', cursive; font-size: 1.6rem; letter-spacing: 1px; background: #fff8f3; color: #D36C6C; border: 2px solid #F4C2C2; border-radius: 1.5rem; box-shadow: 0 2px 12px #f4c2c255;">
        Pozdravljen <span style="font-weight: bold; color: #b94e4e; text-shadow: 0 1px 0 #fff;"><?= htmlspecialchars($_SESSION['user']['ime']) ?></span>!
      </div>
    </div>
  <?php endif; ?>
  <section class="hero">
    <div class="container hero-content fade-in">
      <div class="text">
        <h2>Naravne potonike iz srca</h2>
        <div class="about-divider"></div>
        <p>Unikatne šopke in aranžmaje iz domačega vrta pripravim z ljubeznijo in posluhom za naravo.</p>
        <a href="trgovina.php" class="cta-button">Poglej ponudbo</a>
      </div>
      <div class="image">
        <img src="img/potonika1.jpg" alt="Šopek rož"  />
      </div>
    </div>
  </section>

  <!-- NAJBOLJ PRILJUBLJENE -->
  <section class="popular-section">
    <h2 class="section-header">Najbolj priljubljene</h2>
    <div class="card-wrapper">
      <?php
      require_once 'database.php';
      $sql = "SELECT p.id, p.ime, p.opis, p.cena, p.slika_url, SUM(np.kolicina) AS skupaj_prodano
              FROM potonike p
              JOIN narocila_postavke np ON np.potonika_id = p.id
              GROUP BY p.id, p.ime, p.opis, p.cena, p.slika_url
              ORDER BY skupaj_prodano DESC
              OFFSET 0 ROWS FETCH NEXT 3 ROWS ONLY";
      $stmt = sqlsrv_query($conn, $sql);
      $top = [];
      if ($stmt) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
          $top[] = $row;
        }
      }
      if (empty($top)) {
        // fallback če ni prodaj
        $sql2 = "SELECT TOP 3 id, ime, opis, cena, slika_url FROM potonike ORDER BY ustvarjeno DESC";
        $stmt2 = sqlsrv_query($conn, $sql2);
        while ($row = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)) {
          $top[] = $row;
        }
      }
      foreach ($top as $p): ?>
        <div class="card" style="width: 18rem;">
          <img src="<?= htmlspecialchars($p['slika_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['ime']) ?>">
          <div class="card-body">
            <h5 class="card-title" style="color:#D36C6C; font-weight:600; letter-spacing:0.5px;"> <?= htmlspecialchars($p['ime']) ?> </h5>
            <p class="card-text" style="min-height:48px; color:#7a5c5c;"> <?= htmlspecialchars($p['opis']) ?> </p>
            <span class="cena" style="font-size:1.2rem; color:#D36C6C; font-weight:700;"> <?= number_format($p['cena'], 2) ?> €</span>
            <div class="card-actions mt-2">
              <a href="trgovina.php#item-<?= $p['id'] ?>" class="cta-button">Poglej izdelek</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- FOOTER -->
 <footer>
    <div class="footer-content">
      <p>&copy; 2025 Potonike Vöröš | Izdelano z ljubeznijo v Sloveniji &nbsp;|&nbsp; <a href="pogoji.php" style="color:#FFFFFF; text-decoration:none; font-weight:600;">Pogoji poslovanja</a></p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
  <script src="slideshow.js"></script>
</body>
</html>
