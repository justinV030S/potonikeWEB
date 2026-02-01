<?php
session_start();
require 'database.php';
if (!isset($_SESSION['user']['id'])) {
  header('Location: login.php');
  exit;
}
$uporabnik_id = $_SESSION['user']['id'];
// Odstrani izdelek iz košarice
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
  $remove_id = (int)$_POST['remove_id'];
  $sql = "DELETE FROM kosarica WHERE uporabnik_id = ? AND potonika_id = ?";
  sqlsrv_query($conn, $sql, [$uporabnik_id, $remove_id]);
  header('Location: košarica.php');
  exit;
}
$sql = "SELECT k.kolicina, p.* FROM kosarica k JOIN potonike p ON p.id = k.potonika_id WHERE k.uporabnik_id = ?";
$params = [$uporabnik_id];
$stmt = sqlsrv_query($conn, $sql, $params);
$cart = [];
$total = 0;
if ($stmt) {
  while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $cart[] = $row;
  }
}
?>
<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Potonike Vöröš - Košarica</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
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
<section class="popular-section"> 
<section class="kosarica-section fade-in">
  <div class="container py-5">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-10 col-xl-8">
        <div class="card kosarica-card shadow rounded-4">
          <div class="card-body p-4">
            <?php
            $step = $_POST['step'] ?? 'cart';
            // Povzetek za prikaz
            function render_cart_table($cart) {
              $total = 0;
              echo '<div class="table-responsive mb-4">';
              echo '<table class="table align-middle table-hover">';
              echo '<thead class="table-light"><tr><th>Izdelek</th><th>Količina</th><th>Cena</th><th>Skupaj</th><th></th></tr></thead><tbody>';
              foreach ($cart as $item) {
                $itemTotal = $item['cena'] * $item['kolicina'];
                $total += $itemTotal;
                echo '<tr>';
                echo '<td class="d-flex align-items-center">';
                if (!empty($item['slika_url'])) {
                  echo '<img src="'.htmlspecialchars($item['slika_url']).'" alt="'.htmlspecialchars($item['ime']).'" style="width:48px; height:48px; object-fit:cover; border-radius:8px; margin-right:12px;">';
                }
                echo '<span>'.htmlspecialchars($item['ime']).'</span></td>';
                echo '<td><span class="badge bg-secondary">'.(int)$item['kolicina'].'</span></td>';
                echo '<td>'.number_format($item['cena'], 2).' €</td>';
                echo '<td><b>'.number_format($itemTotal, 2).' €</b></td>';
                echo '<td>';
                echo '<form method="post" style="display:inline;">';
                echo '<input type="hidden" name="remove_id" value="'.$item['id'].'">';
                echo '<button type="submit" class="btn btn-outline-danger btn-sm" title="Odstrani"><i class="bi bi-trash"></i></button>';
                echo '</form>';
                echo '</td>';
                echo '</tr>';
              }
              echo '</tbody>';
              echo '<tfoot><tr><td colspan="3" class="text-end"><b>Skupaj:</b></td><td colspan="2"><b>'.number_format($total, 2).' €</b></td></tr></tfoot>';
              echo '</table>';
              echo '</div>';
              return $total;
            }
            ?>
            <?php
            // Modern stepper for checkout
            $steps = [
              'cart' => ['icon' => 'bi-cart', 'label' => 'Košarica'],
              'checkout' => ['icon' => 'bi-truck', 'label' => 'Dostava'],
              'summary' => ['icon' => 'bi-receipt', 'label' => 'Povzetek'],
              'confirm' => ['icon' => 'bi-check-circle', 'label' => 'Potrditev']
            ];
            $step_keys = array_keys($steps);
            $current_idx = array_search($step, $step_keys);
            ?>
            <nav aria-label="checkout-steps" class="mb-4">
              <ol class="stepper d-flex justify-content-between list-unstyled">
                <?php foreach ($steps as $key => $info): ?>
                  <li class="text-center flex-fill">
                    <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center "
                         style="width:44px;height:44px;background:<?= $step === $key ? '#0d6efd' : '#e9ecef' ?>;color:<?= $step === $key ? '#fff' : '#6c757d' ?>;font-size:1.5rem;">
                      <i class="bi <?= $info['icon'] ?>"></i>
                    </div>
                    <div style="font-size:0.95rem;<?= $step === $key ? 'font-weight:bold;color:#0d6efd;' : 'color:#6c757d;' ?>">
                      <?= $info['label'] ?>
                    </div>
                  </li>
                <?php endforeach; ?>
              </ol> 
            </nav>
            <?php if ($step === 'cart'): ?>
              <h4 class="mb-3"><i class="bi bi-cart" ></i> Vaša košarica</h4>
              <hr>
              <?php if (empty($cart)): ?>
                <div class="alert alert-info">Košarica je prazna.</div>
              <?php else: ?>
                <?php $total = render_cart_table($cart); ?>
                <form method="post" class="text-end mt-3">
                  <input type="hidden" name="step" value="checkout">
                  <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm ">
                    Nadaljuj na naročilo <i class="bi bi-arrow-right-circle ms-2"></i>
                  </button>
                </form>
              <?php endif; ?>
            <?php elseif ($step === 'checkout'): ?>
              <h4 class="mb-3"><i class="bi bi-truck"></i> Podatki za dostavo in plačilo</h4>
              <hr>
              <form method="post" class="row g-3 mb-4" id="checkoutForm" novalidate autocomplete="on">
                <input type="hidden" name="step" value="summary">
                <div class="col-md-6">
                  <label for="ime" class="form-label">Ime in priimek</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="ime" name="ime" required pattern="^[A-Za-zČčŠšŽžĆćĐđ\s'-]{2,}$" title="Vnesite polno ime in priimek" value="<?= htmlspecialchars($_SESSION['user']['ime'] ?? '') ?>">
                  </div>
                  <div class="invalid-feedback">Vnesite ime in priimek.</div>
                </div>
                <div class="col-md-6">
                  <label for="email" class="form-label">E-pošta</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?>">
                  </div>
                  <div class="invalid-feedback">Vnesite veljaven e-poštni naslov.</div>
                </div>
                <div class="col-md-6">
                  <label for="kraj" class="form-label">Kraj</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <input type="text" class="form-control" id="kraj" name="kraj" required pattern=".{2,}" title="Vnesite kraj">
                  </div>
                  <div class="invalid-feedback">Vnesite kraj.</div>
                </div>
                <div class="col-md-6">
                  <label for="ulica" class="form-label">Ulica in hišna št.</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-signpost"></i></span>
                    <input type="text" class="form-control" id="ulica" name="ulica" required pattern=".{3,}" title="Vnesite ulico in hišno številko">
                  </div>
                  <div class="invalid-feedback">Vnesite ulico in hišno številko.</div>
                </div>
                <div class="col-12">
                  <label for="blok" class="form-label">Stanovanje/blok (neobvezno)</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                    <input type="text" class="form-control" id="blok" name="blok" placeholder="Npr. blok 5, stanovanje 12">
                  </div>
                </div>
                <div class="col-md-6">
                  <label for="posta" class="form-label">Pošta</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-mailbox"></i></span>
                    <input type="text" class="form-control" id="posta" name="posta" required pattern="^[0-9]{4,5}$" title="Vnesite poštno številko (4 ali 5 številk)">
                  </div>
                  <div class="invalid-feedback">Vnesite poštno številko (4 ali 5 številk).</div>
                </div>
                <div class="col-md-6">
                  <label for="drzava" class="form-label">Država</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-globe"></i></span>
                    <select class="form-select" id="drzava" name="drzava" required onchange="updatePhonePrefix()">
                      <option value="SI" data-prefix="+386" selected>Slovenija</option>
                      <option value="AT" data-prefix="+43">Avstrija</option>
                      <option value="HR" data-prefix="+385">Hrvaška</option>
                      <option value="IT" data-prefix="+39">Italija</option>
                      <option value="HU" data-prefix="+36">Madžarska</option>
                      <option value="DE" data-prefix="+49">Nemčija</option>
                      <option value="">Drugo</option>
                    </select>
                  </div>
                  <div class="invalid-feedback">Izberite državo.</div>
                </div>
                <div class="col-md-6">
                  <label for="telefon" class="form-label">Telefon</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <span class="input-group-text" id="phonePrefix">+386</span>
                    <input type="tel" class="form-control" id="telefon" name="telefon" required pattern="\d{7,12}" title="Vnesite telefonsko številko brez predpone">
                  </div>
                  <div class="invalid-feedback">Vnesite telefonsko številko brez predpone (npr. 40123456).</div>
                </div>
                <div class="col-12">
                  <label for="placilo" class="form-label">Način plačila</label>
                  <div class="d-flex gap-3 flex-wrap">
                    <div class="form-check form-check-inline flex-grow-1">
                      <input class="form-check-input" type="radio" name="placilo" id="placilo_paypal" value="paypal" required>
                      <label class="form-check-label" for="placilo_paypal">
                        <i class="bi bi-paypal" style="font-size:1.5rem;color:#003087;"></i> PayPal
                      </label>
                    </div>
                    <div class="form-check form-check-inline flex-grow-1">
                      <input class="form-check-input" type="radio" name="placilo" id="placilo_stripe" value="stripe" required>
                      <label class="form-check-label" for="placilo_stripe">
                        <i class="bi bi-credit-card-2-front" style="font-size:1.5rem;color:#635bff;"></i> Kartica (Stripe)
                      </label>
                    </div>
                    <div class="form-check form-check-inline flex-grow-1">
                      <input class="form-check-input" type="radio" name="placilo" id="placilo_skladisce" value="skladisce" required>
                      <label class="form-check-label" for="placilo_skladisce">
                        <i class="bi bi-shop" style="font-size:1.5rem;color:#0d6efd;"></i> Plačilo na skladišču
                      </label>
                    </div>
                  </div>
                  <div class="invalid-feedback">Izberite način plačila.</div>
                </div>
                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-success btn-lg rounded-pill px-4 shadow-sm">
                    Preglej povzetek <i class="bi bi-arrow-right-circle ms-2"></i>
                  </button>
                </div>
              </form>
              <script>
                (() => {
                  'use strict';
                  const form = document.getElementById('checkoutForm');
                  form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                      event.preventDefault();
                      event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                  }, false);
                })();
                function toggleCardForm() {
                  const placilo = document.querySelector('input[name="placilo"]:checked')?.value;
                  const cardForm = document.getElementById('cardForm');
                  if (placilo === 'mastercard') {
                    cardForm.style.display = '';
                  } else {
                    cardForm.style.display = 'none';
                  }
                }
                // Avtomatsko prikaži card form če je izbran mastercard (ob reloadu)
                document.addEventListener('DOMContentLoaded', () => {
                  toggleCardForm();
                  updatePhonePrefix();
                });
                // Avtomatska predpona za telefon glede na državo
                function updatePhonePrefix() {
                  const drzava = document.getElementById('drzava');
                  const selected = drzava.options[drzava.selectedIndex];
                  const prefix = selected.getAttribute('data-prefix') || '';
                  document.getElementById('phonePrefix').textContent = prefix;
                  // Nastavi placeholder in validacijo
                  const telefon = document.getElementById('telefon');
                  if (prefix === '+386') {
                    telefon.placeholder = '40123456';
                    telefon.pattern = '\\d{7,8}';
                    telefon.title = 'Vnesite slovensko številko brez predpone (npr. 40123456)';
                  } else if (prefix === '+43') {
                    telefon.placeholder = '6601234567';
                    telefon.pattern = '\\d{9,10}';
                    telefon.title = 'Vnesite avstrijsko številko brez predpone (npr. 6601234567)';
                  } else if (prefix === '+385') {
                    telefon.placeholder = '912345678';
                    telefon.pattern = '\\d{8,9}';
                    telefon.title = 'Vnesite hrvaško številko brez predpone (npr. 912345678)';
                  } else if (prefix === '+39') {
                    telefon.placeholder = '3123456789';
                    telefon.pattern = '\\d{9,10}';
                    telefon.title = 'Vnesite italijansko številko brez predpone (npr. 3123456789)';
                  } else if (prefix === '+36') {
                    telefon.placeholder = '201234567';
                    telefon.pattern = '\\d{9}';
                    telefon.title = 'Vnesite madžarsko številko brez predpone (npr. 201234567)';
                  } else if (prefix === '+49') {
                    telefon.placeholder = '15123456789';
                    telefon.pattern = '\\d{10,11}';
                    telefon.title = 'Vnesite nemško številko brez predpone (npr. 15123456789)';
                  } else {
                    telefon.placeholder = '';
                    telefon.pattern = '\\d{7,12}';
                    telefon.title = 'Vnesite telefonsko številko brez predpone';
                  }
                }
              </script>
            <?php elseif ($step === 'summary'): ?>
              <?php
                // Ustvari naročilo, naslov, placilo in postavke že v summary stepu!
                $ime = trim($_POST['ime'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $kraj = trim($_POST['kraj'] ?? '');
                $ulica = trim($_POST['ulica'] ?? '');
                $blok = trim($_POST['blok'] ?? '');
                $posta = trim($_POST['posta'] ?? '');
                $telefon = trim($_POST['telefon'] ?? '');
                $placilo = trim($_POST['placilo'] ?? '');
                $dovoljeni_nacini = ['mastercard', 'paypal', 'skladisce'];
                if (!in_array($placilo, $dovoljeni_nacini)) $placilo = 'skladisce';
                $drzava = 'Slovenija';
                $naslov = $ulica;
                if (!empty($blok)) $naslov .= ', ' . $blok;
                $naslov .= ', ' . $kraj;
                // Vstavi naslov
                $sql_naslov = "INSERT INTO naslovi (uporabnik_id, naziv, ulica, posta, kraj, drzava, telefon) OUTPUT INSERTED.id VALUES (?, ?, ?, ?, ?, ?, ?)";
                $params_naslov = [$uporabnik_id, $ime, $naslov, $posta, $kraj, $drzava, $telefon];
                $stmt_naslov = sqlsrv_query($conn, $sql_naslov, $params_naslov);
                $naslov_id = null;
                if ($stmt_naslov && ($row = sqlsrv_fetch_array($stmt_naslov, SQLSRV_FETCH_ASSOC))) {
                  $naslov_id = $row['id'] ?? null;
                } else {
                  $sql_last = "SELECT TOP 1 id FROM naslovi WHERE uporabnik_id = ? ORDER BY id DESC";
                  $stmt_last = sqlsrv_query($conn, $sql_last, [$uporabnik_id]);
                  if ($stmt_last && ($row = sqlsrv_fetch_array($stmt_last, SQLSRV_FETCH_ASSOC))) {
                    $naslov_id = $row['id'];
                  }
                }
                // Izračunaj skupno ceno
                $delivery_fee = 0;
                if ($placilo === 'mastercard') {
                  $delivery_fee = 5.00;
                }
                $skupna_cena = 0;
                foreach ($cart as $item) {
                  $skupna_cena += $item['cena'] * $item['kolicina'];
                }
                $final_total = $skupna_cena + $delivery_fee;
                // Vstavi narocilo
                $sql_narocilo = "INSERT INTO narocila (uporabnik_id, skupna_cena, status, ustvarjeno, naslov_id) OUTPUT INSERTED.id VALUES (?, ?, ?, GETDATE(), ?)";
                $params_narocilo = [$uporabnik_id, $final_total, 'oddano', $naslov_id];
                $stmt_narocilo = sqlsrv_query($conn, $sql_narocilo, $params_narocilo);
                $narocilo_id = null;
                if ($stmt_narocilo && ($row = sqlsrv_fetch_array($stmt_narocilo, SQLSRV_FETCH_ASSOC))) {
                  $narocilo_id = $row['id'] ?? null;
                } else {
                  $sql_last = "SELECT TOP 1 id FROM narocila WHERE uporabnik_id = ? ORDER BY id DESC";
                  $stmt_last = sqlsrv_query($conn, $sql_last, [$uporabnik_id]);
                  if ($stmt_last && ($row = sqlsrv_fetch_array($stmt_last, SQLSRV_FETCH_ASSOC))) {
                    $narocilo_id = $row['id'];
                  }
                }
                // Vstavi placilo
                $sql_placilo = "INSERT INTO placila (narocilo_id, nacin_placila, stanje, cas_placila) VALUES (?, ?, ?, GETDATE())";
                $params_placilo = [$narocilo_id, $placilo, 'v obdelavi'];
                sqlsrv_query($conn, $sql_placilo, $params_placilo);
                // Shrani postavke v narocila_postavke
                if ($narocilo_id) {
                  foreach ($cart as $item) {
                    $sql_postavka = "INSERT INTO narocila_postavke (narocilo_id, potonika_id, kolicina, cena) VALUES (?, ?, ?, ?)";
                    $params_postavka = [$narocilo_id, $item['id'], $item['kolicina'], $item['cena']];
                    sqlsrv_query($conn, $sql_postavka, $params_postavka);
                  }
                }
                // Po oddaji počisti kosarico
                $sql_del = "DELETE FROM kosarica WHERE uporabnik_id = ?";
                sqlsrv_query($conn, $sql_del, [$uporabnik_id]);
              ?>
              <script>
                sessionStorage.setItem('narocilo_id', '<?= $narocilo_id ?>');
              </script>
              <div class="mb-4">
                <h5 class="mb-2">Izdelki</h5>
                <?php
                  $total = render_cart_table($cart);
                  if ($delivery_fee > 0) {
                    echo '<div class="alert alert-info">Dostava: <b>'.number_format($delivery_fee,2).' €</b></div>';
                  }
                  echo '<div class="alert alert-primary">Skupaj za plačilo: <b>'.number_format($final_total,2).' €</b></div>';
                ?>
              </div>
              <div class="mb-4">
                <h5 class="mb-2">Podatki za dostavo</h5>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item"><b>Ime in priimek:</b> <?= htmlspecialchars($_POST['ime'] ?? '') ?></li>
                  <li class="list-group-item"><b>E-pošta:</b> <?= htmlspecialchars($_POST['email'] ?? '') ?></li>
                  <li class="list-group-item"><b>Kraj:</b> <?= htmlspecialchars($_POST['kraj'] ?? '') ?></li>
                  <li class="list-group-item"><b>Ulica:</b> <?= htmlspecialchars($_POST['ulica'] ?? '') ?></li>
                  <?php if (!empty($_POST['blok'])): ?>
                    <li class="list-group-item"><b>Blok/stanovanje:</b> <?= htmlspecialchars($_POST['blok']) ?></li>
                  <?php endif; ?>
                  <li class="list-group-item"><b>Pošta:</b> <?= htmlspecialchars($_POST['posta'] ?? '') ?></li>
                  <li class="list-group-item"><b>Telefon:</b> <?= htmlspecialchars($_POST['telefon'] ?? '') ?></li>
                  <li class="list-group-item"><b>Način plačila:</b> <?= htmlspecialchars($_POST['placilo'] ?? '') ?></li>
                </ul>
              </div>
              <?php if ($_POST['placilo'] === 'paypal'): ?>
                <div id="paypal-button-container" class="mb-3"></div>
                <form id="paypalConfirmForm" method="post" class="text-end" style="display:none;">
                  <input type="hidden" name="step" value="confirm">
                  <button type="submit" class="btn btn-success btn-lg rounded-pill px-4">Zaključi naročilo <i class="bi bi-check-circle ms-2"></i></button>
                </form>
                <script src="https://www.paypal.com/sdk/js?client-id=AYrzbhsFjTV1AQXpqKpQHk2au1HOTnY-XdRkPIjfPUDeTouLFYYUJ3wgmQm-6fUG-5_5Svl9FWIMdkOf&currency=EUR&locale=sl_SI"></script>
                <script>
                  paypal.Buttons({
                    createOrder: function(data, actions) {
                      return actions.order.create({
                        purchase_units: [{
                          amount: { value: '<?= number_format($final_total,2,'.','') ?>' }
                        }]
                      });
                    },
                    onApprove: function(data, actions) {
                      return actions.order.capture().then(function(details) {
                        fetch('paypal_confirm.php', {
                          method: 'POST',
                          headers: { 'Content-Type': 'application/json' },
                          body: JSON.stringify({
                            narocilo_id: sessionStorage.getItem('narocilo_id'),
                            transakcija_id: details.id
                          })
                        }).then(function(response) {
                          return response.json();
                        }).then(function(data) {
                          if (data.success) {
                            // Avtomatsko preusmeri na potrditveno stran brez dodatnega klika
                            var form = document.createElement('form');
                            form.method = 'post';
                            form.action = '';
                            var stepInput = document.createElement('input');
                            stepInput.type = 'hidden';
                            stepInput.name = 'step';
                            stepInput.value = 'confirm';
                            form.appendChild(stepInput);
                            document.body.appendChild(form);
                            form.submit();
                          } else {
                            alert('Napaka pri potrditvi plačila.');
                          }
                        });
                      });
                    }
                  }).render('#paypal-button-container');
                </script>
              <?php elseif ($_POST['placilo'] === 'stripe'): ?>
                <form id="stripeForm" class="text-end">
                  <button type="button" id="stripeCheckoutBtn" class="btn btn-primary btn-lg rounded-pill px-4">
                    Plačaj s kartico (Stripe) <i class="bi bi-credit-card-2-front ms-2"></i>
                  </button>
                </form>
                <script src="https://js.stripe.com/v3/"></script>
                <script>
                  document.getElementById('stripeCheckoutBtn').addEventListener('click', function(e) {
                    e.preventDefault();
                    const narocilo_id = sessionStorage.getItem('narocilo_id');
                    if (!narocilo_id) {
                      alert('Napaka: naročilo ni bilo ustvarjeno ali je potekla seja. Najprej oddaj podatke za dostavo in ponovno izberi način plačila.');
                      return;
                    }
                    fetch('stripe_checkout.php', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/json' },
                      body: JSON.stringify({
                        narocilo_id: narocilo_id
                      })
                    })
                    .then(res => res.json())
                    .then(data => {
                      if (data.sessionId) {
                        var stripe = Stripe('pk_test_51Ro0NpGdZL9pXlXoHiuHn104dAyGJmWBrxARnyWUrh4dZh7ribAZU2vqBzgu87ooyZWYlL4ewNHgf3QtizrIE8lJ00D5JT1xZI');
                        stripe.redirectToCheckout({ sessionId: data.sessionId });
                      } else {
                        alert('Napaka pri pripravi Stripe Checkout: ' + (data.error || 'neznana napaka.'));
                      }
                    });
                  });
                </script>
              <?php else: ?>
                <form method="post" class="text-end">
                  <input type="hidden" name="step" value="confirm">
                  <button type="submit" class="btn btn-success btn-lg rounded-pill px-4">Zaključi naročilo <i class="bi bi-check-circle ms-2"></i></button>
                </form>
              <?php endif; ?>
            <?php elseif ($step === 'confirm'): ?>
              <div class="alert alert-success text-center p-4 mb-0">
                <i class="bi bi-check-circle-fill" style="font-size:2rem;"></i><br>
                <h4 class="mt-2">Naročilo uspešno oddano!</h4>
                <p>Hvala za vaše naročilo. Prejeli smo vaše podatke in vas bomo kmalu kontaktirali.</p>
                <a href="trgovina.php" class="btn btn-outline-primary mt-3">Nazaj v trgovino</a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</section>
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
