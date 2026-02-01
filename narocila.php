<?php
session_start();
require_once 'database.php';

// --- LOGIKA ZA ADMINA ---
if (!isset($_SESSION['user']['id'])) { 
    header('Location: login.php'); 
    exit(); 
}

$userId = $_SESSION['user']['id'];
$stmt = sqlsrv_query($conn, "SELECT je_admin FROM uporabniki WHERE id = ?", array($userId));
$isAdmin = false;
if ($stmt && ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
    $isAdmin = $row['je_admin'];
}
if (!$isAdmin) { 
    header('Location: domov.php'); 
    exit(); 
}

// Soft-delete an order by setting its status to 'izbrisano'
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $sql_soft = "UPDATE narocila SET status = 'izbrisano' WHERE id = ?";
    sqlsrv_query($conn, $sql_soft, array($delete_id));
    header('Location: narocila.php');
    exit();
}

// Restore a soft-deleted order back to 'neobdelano'
if (isset($_GET['restore']) && is_numeric($_GET['restore'])) {
    $restore_id = (int)$_GET['restore'];
    $sql_restore = "UPDATE narocila SET status = 'neobdelano' WHERE id = ?";
    sqlsrv_query($conn, $sql_restore, array($restore_id));
    header('Location: narocila.php');
    exit();
}

// --- FILTRIRANJE IN ISKANJE (Popravljeno) ---
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Osnovni SQL
$sql = "SELECT n.id AS narocilo_id, n.skupna_cena, n.status, n.ustvarjeno, u.ime, u.email, 
         ns.id AS naslov_id, ns.naziv, ns.ulica, ns.posta, ns.kraj, ns.drzava, ns.telefon, 
         p.id AS placilo_id, p.nacin_placila, p.stanje AS placilo_stanje, p.transakcija_id, p.cas_placila 
     FROM narocila n 
     JOIN uporabniki u ON n.uporabnik_id = u.id 
     LEFT JOIN naslovi ns ON n.naslov_id = ns.id 
     LEFT JOIN placila p ON p.narocilo_id = n.id 
     WHERE 1=1";

$params = array();

// Dodajanje filtra za status v SQL
if ($filter_status !== '') {
    $sql .= " AND n.status = ?";
    $params[] = $filter_status;
}

// Dodajanje iskanja v SQL (bolj učinkovito kot array_filter)
if ($q !== '') {
    $sql .= " AND (u.ime LIKE ? OR u.email LIKE ? OR ns.naziv LIKE ?)";
    $search_param = "%$q%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$sql .= " ORDER BY n.ustvarjeno DESC";
$stmt_orders = sqlsrv_query($conn, $sql, $params);

$narocila = [];
if ($stmt_orders) {
    while ($row = sqlsrv_fetch_array($stmt_orders, SQLSRV_FETCH_ASSOC)) {
        $narocila[] = $row;
    }
}
// Handle POST from modal to mark order as completed (safer than GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_done_id']) && is_numeric($_POST['mark_done_id'])) {
    $mark_id = (int)$_POST['mark_done_id'];
    $sql_mark = "UPDATE narocila SET status = 'koncano' WHERE id = ?";
    sqlsrv_query($conn, $sql_mark, array($mark_id));
    header('Location: narocila.php');
    exit();
}
// Handle POST to revert a completed order back to 'neobdelano'
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_undone_id']) && is_numeric($_POST['mark_undone_id'])) {
    $undone_id = (int)$_POST['mark_undone_id'];
    $sql_undone = "UPDATE narocila SET status = 'neobdelano' WHERE id = ?";
    sqlsrv_query($conn, $sql_undone, array($undone_id));
    header('Location: narocila.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Naročila | Potonike Vöröš</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary-color: #D36C6C; 
            --navbar-bg: #e55e5e; /* Barva iz 2. slike */
            --bg-light: #fff5f5; 
        }
        
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); display: flex; flex-direction: column; min-height: 100vh; margin: 0; }
        
        /* NAVBAR PO SLIKI 2 */
        .header-nav {
            background-color: var(--navbar-bg);
            padding: 10px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .nav-link-custom {
            color: white !important;
            font-size: 0.9rem;
            padding: 8px 15px !important;
            border-radius: 20px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .btn-odjava {
            background-color: #1a5d43 !important; /* Temno zelena iz slike */
            color: white !important;
            border-radius: 8px;
            padding: 5px 15px !important;
        }

        /* HERO SEKCIJA */
        .hero-section { 
            background: linear-gradient(135deg, #D36C6C 0%, #E89090 100%); 
            color: white; 
            padding: 50px 0; 
            text-align: center;
            border-radius: 0 0 40px 40px;
            margin-bottom: 40px;
        }
        .hero-title { font-family: 'Dancing Script', cursive; font-size: 3.5rem; margin-bottom: 10px; }

        /* FILTRIRANJE */
        .filter-container {
            max-width: 800px;
            margin: -70px auto 40px;
            background: white;
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        /* KARTICE NAROČIL */
        .order-card { 
            background: white; 
            border: none; 
            border-radius: 15px; 
            margin-bottom: 15px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 6px solid var(--primary-color);
            transition: transform 0.2s;
        }
        .order-card:hover { transform: translateY(-3px); }

        /* MODAL POPRAVKI */
        .modal { background: rgba(0, 0, 0, 0.5); }
        .modal-backdrop { display: none !important; }
        .modal-content { border-radius: 20px; border: none; }
        .modal-header { background: var(--primary-color); color: white; border-radius: 20px 20px 0 0; }

        footer { background: var(--primary-color); color: white; padding: 25px 0; margin-top: auto; }
    </style>
</head>
<body>

<div class="header-nav">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="brand text-white fw-bold" style="font-family: 'Dancing Script'; font-size: 1.5rem;">Potonike Vöröš</div>
        <div class="d-flex gap-2">
            <a href="domov.php" class="nav-link-custom"><i class="bi bi-house-door"></i> Domov</a>
            <a href="trgovina.php" class="nav-link-custom"><i class="bi bi-shop"></i> Trgovina</a>
            <a href="about.php" class="nav-link-custom"><i class="bi bi-info-circle"></i> O nas</a>
            <a href="kontakt.php" class="nav-link-custom"><i class="bi bi-envelope"></i> Kontakt</a>
            <a href="admin.php" class="nav-link-custom"><i class="bi bi-shield-lock"></i> Admin</a>
            <a href="narocila.php" class="nav-link-custom active"><i class="bi bi-list-ul"></i> Naročila</a>
            <a href="košarica.php" class="nav-link-custom"><i class="bi bi-cart"></i> Košarica</a>
            <a href="logout.php" class="nav-link-custom btn-odjava"><i class="bi bi-box-arrow-right"></i> Odjava</a>
        </div>
    </div>
</div>

<section class="hero-section">
    <div class="container">
        <h2 class="hero-title">Pregled naročil</h2>
        <p class="opacity-75">Upravljanje in obdelava vaših naročil na enem mestu.</p>
    </div>
</section>

<div class="container">
    <div class="filter-container">
        <form method="GET" action="narocila.php" class="row g-2 align-items-center">
                    <div class="col-md-4">
                <select name="status" class="form-select border-0" onchange="this.form.submit()">
                    <option value="" <?= $filter_status === '' ? 'selected' : '' ?>>Vsi statusi</option>
                    <option value="oddano" <?= $filter_status === 'oddano' ? 'selected' : '' ?>>Oddano</option>
                    <option value="neobdelano" <?= $filter_status === 'neobdelano' ? 'selected' : '' ?>>Neobdelano</option>
                    <option value="koncano" <?= $filter_status === 'koncano' ? 'selected' : '' ?>>Končano</option>
                    <option value="izbrisano" <?= $filter_status === 'izbrisano' ? 'selected' : '' ?>>Izbrisano</option>
                </select>
            </div>
            <div class="col-md-6">
                <input type="text" name="q" class="form-control border-0" placeholder="Išči po stranki ali emailu..." value="<?= htmlspecialchars($q) ?>">
            </div>
            <div class="col-md-2 text-end">
                <button type="submit" class="btn btn-primary rounded-circle shadow-sm" style="background: var(--primary-color); border: none; width: 45px; height: 45px;">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="row pb-5">
        <?php if (empty($narocila)): ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-info rounded-4">Ni naročil, ki bi ustrezala vašim kriterijem.</div>
            </div>
        <?php else: ?>
            <?php foreach ($narocila as $n): ?>
            <div class="col-12">
                <div class="order-card p-3 d-flex flex-wrap align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-4">
                        <div class="p-2 rounded bg-light text-center" style="min-width: 60px;">
                            <span class="small text-muted d-block">ID</span>
                            <strong class="text-danger">#<?= $n['narocilo_id'] ?></strong>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold"><?= htmlspecialchars($n['naziv'] ?: $n['ime']) ?></h5>
                            <span class="small text-muted"><?= htmlspecialchars($n['email']) ?></span>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-4 mt-2 mt-md-0">
                        <div class="text-end">
                            <span class="small text-muted d-block">Znesek</span>
                            <span class="fw-bold text-success fs-5"><?= number_format($n['skupna_cena'], 2) ?> €</span>
                        </div>
                        <span class="badge rounded-pill px-3 py-2 <?= $n['status']==='koncano'?'bg-success':'bg-warning text-dark' ?>">
                            <?= strtoupper($n['status']) ?>
                        </span>
                        <div class="btn-group">
                            <button class="btn btn-outline-primary btn-sm rounded-circle me-2" data-bs-toggle="modal" data-bs-target="#modal<?= $n['narocilo_id'] ?>"><i class="bi bi-eye"></i></button>
                            <?php if ($n['status'] === 'izbrisano'): ?>
                                <a href="narocila.php?restore=<?= $n['narocilo_id'] ?>" class="btn btn-outline-success btn-sm rounded-circle" onclick="return confirm('Obnovi to naročilo?')" title="Obnovi"><i class="bi bi-arrow-counterclockwise"></i></a>
                            <?php else: ?>
                                <a href="narocila.php?delete=<?= $n['narocilo_id'] ?>" class="btn btn-outline-danger btn-sm rounded-circle" onclick="return confirm('Ste prepričani?')" title="Izbriši"><i class="bi bi-trash"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal<?= $n['narocilo_id'] ?>" tabindex="-1" data-bs-backdrop="false">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content shadow-lg">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Podrobnosti naročila #<?= $n['narocilo_id'] ?> <span class="badge ms-2 <?= $n['status']==='koncano'?'bg-success':'bg-warning text-dark' ?>"><?= strtoupper($n['status']) ?></span></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4 bg-white">
                            <div class="row mb-4">
                                <div class="col-md-6 border-end">
                                    <h6 class="text-muted small text-uppercase fw-bold mb-2">Prejemnik</h6>
                                    <p class="mb-1 fw-bold"><?= htmlspecialchars($n['naziv'] ?: $n['ime']) ?></p>
                                    <p class="mb-1"><?= htmlspecialchars($n['ulica']) ?>, <?= htmlspecialchars($n['posta']) ?> <?= htmlspecialchars($n['kraj']) ?></p>
                                    <p class="mb-0 small"><i class="bi bi-telephone"></i> <?= htmlspecialchars($n['telefon']) ?></p>
                                </div>
                                                                <div class="col-md-6 ps-md-4">
                                                                        <h6 class="text-muted small text-uppercase fw-bold mb-2">Status & Plačilo</h6>
                                                                        <p class="mb-1">Metoda: <strong><?= htmlspecialchars($n['nacin_placila'] ?: 'V obdelavi') ?></strong></p>
                                                                        <p class="mb-1">Stanje plačila: <strong><?= htmlspecialchars($n['placilo_stanje'] ?: 'ni podatka') ?></strong></p>
                                                                        <?php if (!empty($n['transakcija_id'])): ?>
                                                                            <p class="mb-1">Transakcija: <code><?= htmlspecialchars($n['transakcija_id']) ?></code></p>
                                                                        <?php endif; ?>
                                                                        <p class="mb-0">Datum naročila: <?= $n['ustvarjeno'] instanceof DateTime ? $n['ustvarjeno']->format('d.m.Y H:i') : $n['ustvarjeno'] ?></p>
                                                                        <?php if (!empty($n['cas_placila'])): ?>
                                                                            <p class="mb-0 small text-muted">Cas plačila: <?= $n['cas_placila'] instanceof DateTime ? $n['cas_placila']->format('d.m.Y H:i') : $n['cas_placila'] ?></p>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($n['naslov_id'])): ?>
                                                                            <p class="mt-2 mb-0 small text-muted">Naslov ID: <?= htmlspecialchars($n['naslov_id']) ?></p>
                                                                        <?php endif; ?>
                                                                </div>
                            </div>
                            <h6 class="fw-bold mb-3">Izdelki v naročilu</h6>
                            <div class="list-group list-group-flush mb-3">
                                <?php
                                $sql_items = "SELECT np.kolicina, p.ime, np.cena FROM narocila_postavke np 
                                              JOIN potonike p ON np.potonika_id = p.id 
                                              WHERE np.narocilo_id = ?";
                                $stmt_items = sqlsrv_query($conn, $sql_items, array($n['narocilo_id']));
                                while ($item = sqlsrv_fetch_array($stmt_items, SQLSRV_FETCH_ASSOC)): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center bg-light rounded-3 mb-2 border-0">
                                        <span><?= htmlspecialchars($item['ime']) ?></span>
                                        <span class="fw-bold"><?= $item['kolicina'] ?>x <?= number_format($item['cena'], 2) ?> €</span>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                                                        <div class="text-end pt-3 border-top">
                                                                <h3 class="text-success fw-bold">Skupaj: <?= number_format($n['skupna_cena'], 2) ?> €</h3>
                                                        </div>
                                                </div>
                                                <div class="modal-footer">
                                                        <?php if ($n['status'] !== 'koncano'): ?>
                                                            <form method="post" onsubmit="return confirm('Označi to naročilo kot opravljeno?');" class="me-auto">
                                                                <input type="hidden" name="mark_done_id" value="<?= $n['narocilo_id'] ?>">
                                                                <button type="submit" class="btn btn-success"><i class="bi bi-check2-circle"></i> Označi kot opravljeno</button>
                                                            </form>
                                                        <?php else: ?>
                                                            <form method="post" onsubmit="return confirm('Označi to naročilo kot NEOBDELANO?');" class="me-auto">
                                                                <input type="hidden" name="mark_undone_id" value="<?= $n['narocilo_id'] ?>">
                                                                <button type="submit" class="btn btn-warning"><i class="bi bi-arrow-counterclockwise"></i> Označi kot neobdelano</button>
                                                            </form>
                                                        <?php endif; ?>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Zapri</button>
                                                </div>
                                        </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<footer>
    <div class="container text-center">
        <p class="mb-0">© 2025 Potonike Vöröš | Izdelano z ljubeznijo v Sloveniji | <a href="pogoji.php" class="text-white fw-bold">Pogoji poslovanja</a></p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>