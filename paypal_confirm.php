<?php
require 'database.php';
$data = json_decode(file_get_contents('php://input'), true);
$narocilo_id = $data['narocilo_id'] ?? null;
$transakcija_id = $data['transakcija_id'] ?? null;
if ($narocilo_id && $transakcija_id) {
  // Posodobi status naročila
  $sql1 = "UPDATE narocila SET status = 'plačano' WHERE id = ?";
  sqlsrv_query($conn, $sql1, [$narocilo_id]);
  // Posodobi ali vstavi placilo s transakcija_id
  $sql_check = "SELECT id FROM placila WHERE narocilo_id = ?";
  $stmt_check = sqlsrv_query($conn, $sql_check, [$narocilo_id]);
  if ($stmt_check && ($row = sqlsrv_fetch_array($stmt_check, SQLSRV_FETCH_ASSOC))) {
    // Update
    $sql2 = "UPDATE placila SET stanje = 'plačano', transakcija_id = ? WHERE narocilo_id = ?";
    sqlsrv_query($conn, $sql2, [$transakcija_id, $narocilo_id]);
  } else {
    // Insert če slučajno ne obstaja
    $sql2 = "INSERT INTO placila (narocilo_id, nacin_placila, stanje, transakcija_id, cas_placila) VALUES (?, 'paypal', 'plačano', ?, GETDATE())";
    sqlsrv_query($conn, $sql2, [$narocilo_id, $transakcija_id]);
  }
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'narocilo_id' => $narocilo_id, 'transakcija_id' => $transakcija_id]);
}
