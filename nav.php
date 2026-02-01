<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user = $_SESSION['user'] ?? null;
$isAdmin = false;
if ($user && isset($user['id'])) {
    require_once 'database.php';
    $sql = "SELECT je_admin FROM uporabniki WHERE id = ?";
    $params = [$user['id']];
    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt && ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
        $isAdmin = $row['je_admin'] ? true : false;
    }
}
?>
<div class="d-flex align-items-center w-100">
  <div class="nav-links d-flex align-items-center flex-grow-1">
    <a href="domov.php"><i class="bi bi-house-heart"></i> Domov</a>
    <a href="trgovina.php"><i class="bi bi-shop"></i> Trgovina</a>
    <a href="about.php"><i class="bi bi-flower1"></i> O nas</a>
    <a href="kontakt.php"><i class="bi bi-chat-square-dots"></i> Kontakt</a>
    <?php if ($isAdmin): ?>
      <a href="admin.php"><i class="bi bi-shield-lock"></i> Admin</a>
      <a href="narocila.php"><i class="bi bi-list-check"></i> Naročila</a>
    <?php endif; ?>
  </div>
  <div class="nav-cart ms-2">
    <a href="košarica.php"><i class="bi bi-cart"></i> Košarica</a>
  </div>
  <div class="ms-auto">
    <?php if ($user): ?>
      <a href="logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i> Odjava</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-primary"><i class="bi bi-person"></i> Prijava</a>
    <?php endif; ?>
  </div>
</div>
