<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Trgovina | Potonike Vöröš</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
  <!-- HEADER -->
  <header class="header">
    <div class="container nav">
      <div class="nav-left">
<?php
require_once 'database.php';
$sql = "SELECT id, ime, opis, cena, slika_url, zaloga, cas_cvetenja FROM potonike ORDER BY ustvarjeno DESC";
$stmt = sqlsrv_query($conn, $sql);
$roze = [];
if ($stmt) {
  while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $roze[] = $row;
  }
}
?>
        <h1><a href="domov.php">Potonike Vöröš</a></h1>
      </div>
      <nav class="nav-right">
        <?php include 'nav.php'; ?>
      </nav>
    </div>
  </header>

  <!-- Trgovina s potonikami -->
<section class="shop-section">
  <div class="shop-overlay"></div>
  <div class="container fade-in" id="shop-fadein">
    <h2 class="about-heading">Naša kolekcija potonik</h2>
    <div class="about-divider"></div>

    <!-- MODERNI FILTRI -->
    <form id="filterForm" class="mb-4">
      <div class="input-group input-group-lg flex-nowrap">
        <span class="input-group-text bg-white border-end-0" style="border-radius: 1rem 0 0 1rem; font-weight:500; color:#D36C6C;">🔎</span>
        <input type="text" id="searchInput" class="form-control border-start-0 border-end-0" placeholder="Išči po imenu ali opisu..." style="max-width:320px;">
        <select id="sortSelect" class="form-select border-start-0" style="max-width:200px;">
          <option value="default">Privzeto</option>
          <option value="cena_asc">Cena: najnižja</option>
          <option value="cena_desc">Cena: najvišja</option>
          <option value="priljubljenost">Priljubljenost</option>
          <option value="popularnost">Popularnost</option>
        </select>
        <button type="button" class="btn btn-outline-secondary" id="resetFilter" style="border-radius:0 1rem 1rem 0;"><i class="bi bi-x-circle"></i> Ponastavi</button>
      </div>
    </form>

    <?php
    // Start session for cart
    if (session_status() === PHP_SESSION_NONE) session_start();
    require_once 'database.php';
    $cart_message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart_id'])) {
      $add_id = (int)$_POST['add_to_cart_id'];
      $add_qty = max(1, (int)($_POST['add_to_cart_qty'] ?? 1));
      // Find flower by id
      $flower = null;
      foreach ($roze as $f) {
        if ($f['id'] == $add_id) {
          $flower = $f;
          break;
        }
      }
      if ($flower && isset($_SESSION['user']['id'])) {
        $user_id = $_SESSION['user']['id'];
        // Check if item already in kosarica for this user
        $sql_check = "SELECT id, kolicina FROM kosarica WHERE uporabnik_id = ? AND potonika_id = ?";
        $params_check = [$user_id, $add_id];
        $stmt_check = sqlsrv_query($conn, $sql_check, $params_check);
        if ($stmt_check && ($row = sqlsrv_fetch_array($stmt_check, SQLSRV_FETCH_ASSOC))) {
          // Update quantity
          $new_qty = $row['kolicina'] + $add_qty;
          $sql_update = "UPDATE kosarica SET kolicina = ? WHERE id = ?";
          $params_update = [$new_qty, $row['id']];
          sqlsrv_query($conn, $sql_update, $params_update);
        } else {
          // Insert new row
          $sql_insert = "INSERT INTO kosarica (uporabnik_id, potonika_id, kolicina) VALUES (?, ?, ?)";
          $params_insert = [$user_id, $add_id, $add_qty];
          sqlsrv_query($conn, $sql_insert, $params_insert);
        }
        $cart_message = '<div class="alert alert-success text-center my-2">Izdelek dodan v košarico!</div>';
      } else if (!$flower) {
        $cart_message = '<div class="alert alert-danger text-center my-2">Izdelek ni najden.</div>';
      } else {
        $cart_message = '<div class="alert alert-warning text-center my-2">Za dodajanje v košarico se morate prijaviti.</div>';
      }
    }
    ?>
    <?php if (!empty($cart_message)) echo $cart_message; ?>
    <div id="shopGrid" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
      <?php if (empty($roze)): ?>
        <div class="col-12 text-center text-muted">Trenutno ni izdelkov.</div>
      <?php else: ?>
        <?php foreach ($roze as $r): ?>
        <div class="col shop-item" id="item-<?= $r['id'] ?>"
          data-cena="<?= floatval($r['cena']) ?>"
          data-priljubljenost="<?= isset($r['priljubljenost']) ? $r['priljubljenost'] : rand(1,100) ?>"
          data-popularnost="<?= isset($r['popularnost']) ? $r['popularnost'] : rand(1,100) ?>"
          data-akcija="<?= (isset($r['akcija']) && $r['akcija']) ? '1' : (strpos(strtolower($r['opis']), 'akcija') !== false ? '1' : '0') ?>">
          <div class="shop-card card h-100 shadow-lg border-0 rounded-4 overflow-hidden product-card" style="cursor:pointer;"
            data-id="<?= $r['id'] ?>"
            data-ime="<?= htmlspecialchars($r['ime']) ?>"
            data-opis="<?= htmlspecialchars($r['opis']) ?>"
            data-cena="<?= number_format($r['cena'],2) ?>"
            data-zaloga="<?= (int)$r['zaloga'] ?>"
            data-slika="<?= htmlspecialchars($r['slika_url']) ?>"
            data-cas_cvetenja="<?= htmlspecialchars($r['cas_cvetenja']) ?>">
            <?php if (!empty($r['slika_url'])): ?>
              <img src="<?= htmlspecialchars($r['slika_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($r['ime']) ?>">
            <?php endif; ?>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title mb-2" style="color:#D36C6C; font-weight:600; letter-spacing:0.5px;"> <?= htmlspecialchars($r['ime']) ?> </h5>
              <p class="card-text mb-2" style="min-height:48px; color:#7a5c5c;"> <?= htmlspecialchars($r['opis']) ?> </p>
              <div class="d-flex justify-content-between align-items-center mb-2">
              </div>
              <div class="d-flex justify-content-end mt-auto">
                <span class="text-muted small" style="font-size:0.92rem;">Čas cvetenja: <b><?= htmlspecialchars($r['cas_cvetenja'] ?? '-') ?></b></span>
              </div>
              <div class="mt-auto mb-2">
                <span class="cena" style="font-size:1.2rem; color:#D36C6C; font-weight:700;"> <?= number_format($r['cena'], 2) ?> €</span>
              </div>
              <form method="post" class="d-flex align-items-center">
                <input type="hidden" name="add_to_cart_id" value="<?= $r['id'] ?>">
                <input type="number" name="add_to_cart_qty" value="1" min="1" max="<?= (int)$r['zaloga'] ?>" class="form-control form-control-sm me-2" style="width:60px; border-radius:8px;">
                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3"><i class="bi bi-cart-plus"></i> Dodaj v košarico</button>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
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
  <script src="slideshow.js"></script>
  <script>
    // Modal prikaz podrobnosti izdelka
    document.addEventListener('DOMContentLoaded', function() {
      const productCards = document.querySelectorAll('.product-card');
      const modalEl = document.getElementById('productModal');
      let modal = null;
      if (window.bootstrap && window.bootstrap.Modal) {
        modal = new bootstrap.Modal(modalEl, {backdrop:false, keyboard: true });
      }
      function setModalEvents() {
        // Najprej odstranimo stare event listenerje (če obstajajo)
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
          card.onclick = null;
        });
        // Event delegation: klik na .product-card, ignoriraj če klikneš na formo ali njen input/gumb
        productCards.forEach(card => {
          card.addEventListener('click', function(e) {
            // Če klikneš na formo ali njen input/gumb, ne odpri modala
            if (e.target.closest('form')) return;
            document.getElementById('productModalLabel').textContent = card.getAttribute('data-ime');
            document.getElementById('modalProductImg').src = card.getAttribute('data-slika');
            document.getElementById('modalProductImg').alt = card.getAttribute('data-ime');
            document.getElementById('modalProductOpis').textContent = card.getAttribute('data-opis');
            document.getElementById('modalProductCena').textContent = card.getAttribute('data-cena');
            document.getElementById('modalProductCas').textContent = card.getAttribute('data-cas_cvetenja');
            document.getElementById('modalProductId').value = card.getAttribute('data-id');
            document.getElementById('modalProductQty').value = 1;
            if (modal) modal.show();
          });
        });
      }

      // MODERNI FILTRI
      const shopGrid = document.getElementById('shopGrid');
      const sortSelect = document.getElementById('sortSelect');
      const resetFilter = document.getElementById('resetFilter');
      const searchInput = document.getElementById('searchInput');
      // Shranim originalno zaporedje vseh izdelkov
      const allItems = Array.from(shopGrid.querySelectorAll('.shop-item'));
      function filterAndSort() {
        let items = allItems.slice();
        // Search filter
        const searchVal = searchInput.value.trim().toLowerCase();
        if (searchVal.length > 0) {
          items = items.filter(item => {
            const ime = item.querySelector('.card-title')?.textContent?.toLowerCase() || '';
            const opis = item.querySelector('.card-text')?.textContent?.toLowerCase() || '';
            return ime.includes(searchVal) || opis.includes(searchVal);
          });
        }
        // Sort
        const sortVal = sortSelect.value;
        if (sortVal === 'cena_asc') {
          items.sort((a,b) => parseFloat(a.getAttribute('data-cena')) - parseFloat(b.getAttribute('data-cena')));
        } else if (sortVal === 'cena_desc') {
          items.sort((a,b) => parseFloat(b.getAttribute('data-cena')) - parseFloat(a.getAttribute('data-cena')));
        } else if (sortVal === 'priljubljenost') {
          items.sort((a,b) => parseInt(b.getAttribute('data-priljubljenost')) - parseInt(a.getAttribute('data-priljubljenost')));
        } else if (sortVal === 'popularnost') {
          items.sort((a,b) => parseInt(b.getAttribute('data-popularnost')) - parseInt(a.getAttribute('data-popularnost')));
        }
        // Render
        shopGrid.innerHTML = '';
        if (items.length === 0) {
          shopGrid.innerHTML = '<div class="col-12 text-center text-muted">Ni izdelkov za prikaz.</div>';
        } else {
          items.forEach(item => shopGrid.appendChild(item));
        }
        setModalEvents(); // ponovno nastavi evente za modal po vsakem renderju
      }
      sortSelect.addEventListener('change', filterAndSort);
      searchInput.addEventListener('input', filterAndSort);
      resetFilter.addEventListener('click', function() {
        sortSelect.value = 'default';
        searchInput.value = '';
        filterAndSort();
      });
      // Privzeto filtriranje/sortiranje ob nalaganju strani
      filterAndSort();
    });
  </script>
</body>
</html>
