<?php
// stripe_checkout.php
header('Content-Type: application/json');
try {
  // Preveri autoload
  if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    throw new Exception('vendor/autoload.php manjka. Zaženi composer require stripe/stripe-php v mapi webb.');
  }
  require_once __DIR__ . '/vendor/autoload.php';
  // Preveri povezavo z bazo
  require_once __DIR__ . '/database.php';
  if (!isset($conn) || !$conn) {
    throw new Exception('Povezava z bazo ni uspela.');
  }
  \Stripe\Stripe::setApiKey('sk_test_51Ro0NpGdZL9pXlXoG18E9p9nd3ncdUbSm2AsRsU6ujcPJzimdBWX8eu9PNAGnF3LYsdLK2Qv3VEnWnqq6LzRQyj500KCyDwxk8');
  $data = json_decode(file_get_contents('php://input'), true);
  $narocilo_id = $data['narocilo_id'] ?? null;
  if (!$narocilo_id) throw new Exception('Manjka narocilo_id');
  $sql = "SELECT skupna_cena FROM narocila WHERE id = ?";
  $stmt = sqlsrv_query($conn, $sql, [$narocilo_id]);
  if ($stmt === false) {
    $errors = sqlsrv_errors();
    $msg = 'Napaka pri poizvedbi: ' . print_r($errors, true);
    throw new Exception($msg);
  }
  $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
  if (!$row) throw new Exception('Naročilo ne obstaja');
  $amount = $row['skupna_cena'];
  if (!is_numeric($amount) || $amount <= 0) {
    throw new Exception('Neveljavna skupna cena naročila.');
  }
  $success_url = 'http://' . $_SERVER['HTTP_HOST'] . '/webb/stripe_success.php?session_id={CHECKOUT_SESSION_ID}&narocilo_id=' . rawurlencode($narocilo_id);
  $cancel_url = 'http://' . $_SERVER['HTTP_HOST'] . '/webb/kosarica.php'; // brez š
  $session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
      'price_data' => [
        'currency' => 'eur',
        'product_data' => [
          'name' => 'Naročilo št. ' . $narocilo_id,
        ],
        'unit_amount' => intval($amount * 100),
      ],
      'quantity' => 1,
    ]],
    'mode' => 'payment',
    'success_url' => $success_url,
    'cancel_url' => $cancel_url,
    'metadata' => [
      'narocilo_id' => $narocilo_id
    ]
  ]);
  echo json_encode(['sessionId' => $session->id]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode(['error' => $e->getMessage()]);
  exit;
}
