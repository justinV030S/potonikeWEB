<?php
// stripe_webhook.php
require 'vendor/autoload.php';
require 'database.php';

// Stripe webhook secret (nastavi v Stripe dashboardu, npr. 'whsec_...')
$webhook_secret = 'whsec_xxx'; // TODO: zamenjaj z dejanskim secretom iz Stripe dashboarda

$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
$event = null;

try {
  $event = \Stripe\Webhook::constructEvent(
    $payload, $sig_header, $webhook_secret
  );
} catch(\UnexpectedValueException $e) {
  http_response_code(400); // Invalid payload
  exit();
} catch(\Stripe\Exception\SignatureVerificationException $e) {
  http_response_code(400); // Invalid signature
  exit();
}

if ($event->type === 'checkout.session.completed') {
  $session = $event->data->object;
  $narocilo_id = $session->metadata->narocilo_id ?? null;
  $transakcija_id = $session->payment_intent ?? null;
  if ($narocilo_id && $transakcija_id && $session->payment_status === 'paid') {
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
  }
}

http_response_code(200); // Always respond 200 to Stripe
