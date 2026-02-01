<?php
session_start();
require_once 'database.php';

// Dostop samo za admina
default_redirect:
if (!isset($_SESSION['user']['id'])) {
    header('Location: login.php');
    exit();
}

// Preveri admin pravico
$userId = $_SESSION['user']['id'];
$sql = "SELECT je_admin, ime FROM uporabniki WHERE id = ?";
$params = [$userId];
$stmt = sqlsrv_query($conn, $sql, $params);
$user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
if (!$user || !$user['je_admin']) {
    header('Location: domov.php');
    exit();
}

// Brisanje rože
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    // Najprej pobriši iz narocila_postavke in kosarica zaradi FK constraint
    sqlsrv_query($conn, "DELETE FROM narocila_postavke WHERE potonika_id = ?", [$deleteId]);
    sqlsrv_query($conn, "DELETE FROM kosarica WHERE potonika_id = ?", [$deleteId]);
    $delSql = "DELETE FROM potonike WHERE id = ?";
    sqlsrv_query($conn, $delSql, [$deleteId]);
    header('Location: admin.php');
    exit();
}

// Urejanje rože (pridobi podatke za modal)
$editData = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $editSql = "SELECT * FROM potonike WHERE id = ?";
    $stmtEdit = sqlsrv_query($conn, $editSql, [$editId]);
    if ($stmtEdit && ($rowEdit = sqlsrv_fetch_array($stmtEdit, SQLSRV_FETCH_ASSOC))) {
        $editData = $rowEdit;
    }
}

// Obdelava posodobitve rože
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $eid = (int)$_POST['edit_id'];
    $ime = trim($_POST['edit_ime'] ?? '');
    $opis = trim($_POST['edit_opis'] ?? '');
    $cena = floatval($_POST['edit_cena'] ?? 0);
    $zaloga = intval($_POST['edit_zaloga'] ?? 0);
    $cas_cvetenja = trim($_POST['edit_cas_cvetenja'] ?? '');
    $slika_url = $_POST['old_slika_url'] ?? '';
    // Če je nova slika
    if (isset($_FILES['edit_slika']) && $_FILES['edit_slika']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['edit_slika']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed)) {
            $newName = 'img/potonika_' . time() . '_' . rand(1000,9999) . '.' . $ext;
            if (move_uploaded_file($_FILES['edit_slika']['tmp_name'], $newName)) {
                $slika_url = $newName;
            }
        }
    }
    if ($ime && $opis && $cena > 0) {
        $updSql = "UPDATE potonike SET ime=?, opis=?, cena=?, zaloga=?, slika_url=?, cas_cvetenja=? WHERE id=?";
        $params = [$ime, $opis, $cena, $zaloga, $slika_url, $cas_cvetenja, $eid];
        if (sqlsrv_query($conn, $updSql, $params)) {
            $message = '<div class="alert alert-success">Roža uspešno posodobljena!</div>';
        } else {
            $message = '<div class="alert alert-danger">Napaka pri posodabljanju.</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Izpolnite vsa obvezna polja!</div>';
    }
    // Po posodobitvi preusmeri, da se izogne ponovnemu pošiljanju obrazca
    header('Location: admin.php');
    exit();
}

// Dodajanje rože
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $ime = trim($_POST['ime'] ?? '');
    $opis = trim($_POST['opis'] ?? '');
    $cena = floatval($_POST['cena'] ?? 0);
    $zaloga = intval($_POST['zaloga'] ?? 0);
    $cas_cvetenja = trim($_POST['cas_cvetenja'] ?? '');
    $slika_url = '';
    // Obdelava slike
    if (isset($_FILES['slika']) && $_FILES['slika']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['slika']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed)) {
            $newName = 'img/potonika_' . time() . '_' . rand(1000,9999) . '.' . $ext;
            if (move_uploaded_file($_FILES['slika']['tmp_name'], $newName)) {
                $slika_url = $newName;
            }
        }
    }
    if ($ime && $opis && $cena > 0) {
        $insSql = "INSERT INTO potonike (ime, opis, cena, zaloga, slika_url, cas_cvetenja, ustvarjeno) VALUES (?, ?, ?, ?, ?, ?, GETDATE())";
        $params = [$ime, $opis, $cena, $zaloga, $slika_url, $cas_cvetenja];
        if (sqlsrv_query($conn, $insSql, $params)) {
            $message = '<div class="alert alert-success">Roža uspešno dodana!</div>';
        } else {
            $message = '<div class="alert alert-danger">Napaka pri dodajanju.</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Izpolnite vsa obvezna polja!</div>';
    }
}

// Pridobi vse rože
$sql = "SELECT id, ime, opis, cena, zaloga, slika_url, cas_cvetenja, ustvarjeno FROM potonike ORDER BY ustvarjeno DESC";
$stmt = sqlsrv_query($conn, $sql);
$roze = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $roze[] = $row;
}
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Potonike Vöröš</title>
    <link rel="stylesheet" href="style.css">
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
<div class="container py-4" id="admin-fadein">
  <h2 class="mb-4">Admin nadzorna plošča</h2>
  <?= $message ?>
  <div class="card mb-4">
    <div class="card-header bg-light">Dodaj novo rožo</div>
    <div class="card-body">
      <form method="post" class="row g-3" enctype="multipart/form-data">
        <div class="col-md-4">
          <label class="form-label">Ime *</label>
          <input type="text" name="ime" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Cena (€) *</label>
          <input type="number" name="cena" class="form-control" step="0.01" min="0" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Zaloga</label>
          <input type="number" name="zaloga" class="form-control" min="0">
        </div>
        <div class="col-md-6">
          <label class="form-label">Opis *</label>
          <textarea name="opis" class="form-control" required></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Slika</label>
          <input type="file" name="slika" class="form-control" accept="image/*">
        </div>
        <!-- Barva removed -->
        <div class="col-md-4">
          <label class="form-label">Čas cvetenja</label>
          <input type="text" name="cas_cvetenja" class="form-control">
        </div>
        <div class="col-12">
          <button type="submit" name="add" class="btn btn-success"><i class="bi bi-plus-circle"></i> Dodaj rožo</button>
        </div>
      </form>
    </div>
  </div>
  <h3>Vse rože</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Ime</th>
          <th>Opis</th>
          <th>Cena</th>
          <th>Zaloga</th>
          <th>Slika</th>
          <!-- Barva removed -->
          <th>Čas cvetenja</th>
          <th>Ustvarjeno</th>
          <th>Akcija</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($roze as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['ime']) ?></td>
          <td><?= htmlspecialchars($r['opis']) ?></td>
          <td><?= number_format($r['cena'], 2) ?> €</td>
          <td><?= $r['zaloga'] ?></td>
          <td><?php if ($r['slika_url']): ?><img src="<?= htmlspecialchars(str_replace('\\', '/', $r['slika_url'])) ?>" alt="slika" style="max-width:60px; max-height:60px; border-radius:8px; border:1px solid #eee;"><?php endif; ?></td>
          <!-- Barva removed -->
          <td><?= htmlspecialchars($r['cas_cvetenja']) ?></td>
          <td><?= $r['ustvarjeno'] ? date_format($r['ustvarjeno'], 'd.m.Y H:i') : '' ?></td>
          <td>
            <a href="admin.php?edit=<?= $r['id'] ?>" class="btn btn-sm btn-warning me-1"><i class="bi bi-pencil"></i></a>
            <a href="admin.php?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Res želite izbrisati?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<!-- Edit modal (Bootstrap modal, shown if ?edit=ID) -->
<?php if ($editData): ?>
<div class="modal show" tabindex="-1" style="display:block; background:rgba(0,0,0,0.4);">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Uredi rožo (ID: <?= $editData['id'] ?>)</h5>
          <a href="admin.php" class="btn-close"></a>
        </div>
        <div class="modal-body">
          <input type="hidden" name="edit_id" value="<?= $editData['id'] ?>">
          <input type="hidden" name="old_slika_url" value="<?= htmlspecialchars($editData['slika_url']) ?>">
          <div class="mb-3">
            <label class="form-label">Ime *</label>
            <input type="text" name="edit_ime" class="form-control" value="<?= htmlspecialchars($editData['ime']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Cena (€) *</label>
            <input type="number" name="edit_cena" class="form-control" step="0.01" min="0" value="<?= htmlspecialchars($editData['cena']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Zaloga</label>
            <input type="number" name="edit_zaloga" class="form-control" min="0" value="<?= htmlspecialchars($editData['zaloga']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Opis *</label>
            <textarea name="edit_opis" class="form-control" required><?= htmlspecialchars($editData['opis']) ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Slika</label><br>
            <?php if ($editData['slika_url']): ?>
              <img src="<?= htmlspecialchars($editData['slika_url']) ?>" alt="slika" style="max-width:80px; max-height:80px; border-radius:8px; border:1px solid #eee; margin-bottom:8px;">
            <?php endif; ?>
            <input type="file" name="edit_slika" class="form-control mt-2" accept="image/*">
            <small class="text-muted">Če želite zamenjati sliko, izberite novo.</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Čas cvetenja</label>
            <input type="text" name="edit_cas_cvetenja" class="form-control" value="<?= htmlspecialchars($editData['cas_cvetenja']) ?>">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Shrani spremembe</button>
          <a href="admin.php" class="btn btn-secondary">Prekliči</a>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  // Prevent background scroll when modal is open
  document.body.style.overflow = 'scroll';
</script>
<?php else: ?>
<script>
  document.body.style.overflow = '';
</script>
<?php endif; ?>
</div>
<footer>
  <div class="footer-content">
    <p>&copy; 2025 Potonike Vöröš | Izdelano z ljubeznijo v Sloveniji &nbsp;|&nbsp; <a href="pogoji.php" style="color:#FFFFFF; text-decoration:none; font-weight:600;">Pogoji poslovanja</a></p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
