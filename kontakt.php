<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Potonike Vöröš – Kontakt</title>
  <link rel="stylesheet" href="style.css" />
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

  <section class="kontakt-section fade-in">
  <div class="container">
    <h2 class="kontakt-heading">Kontaktirajte nas</h2>
    <div class="kontakt-divider"></div>
    <p class="kontakt-subtext">
      Z veseljem vam odgovorimo na vsa vprašanja. Izpolnite spodnji obrazec in odgovorimo vam v najkrajšem možnem času.
    </p>
    <form class="kontakt-form" action="#" method="POST">
      <label for="ime">Ime in priimek:</label>
      <input type="text" id="ime" name="ime" required />

      <label for="email">E-pošta:</label>
      <input type="email" id="email" name="email" required />

      <label for="sporocilo">Sporočilo:</label>
      <textarea id="sporocilo" name="sporocilo" rows="5" required></textarea>

      <button type="submit" class="cta-button">Pošlji</button>
    </form>

    <div class="row mt-4">
      <div class="col-md-6 kontakt-info mb-3 mb-md-0">
        <p><strong>📞 Telefon:</strong> +386 40 123 456</p>
        <p><strong>📧 E-pošta:</strong> <a href="mailto:info@potonikevoros.si">info@potonikevoros.si</a></p>
        <p><strong>📍 Naslov:</strong> Filovci 73, 9222 Bogojina, Slovenija</p>
        <p><strong>📘 Facebook:</strong> <a href="https://facebook.com/potonikevoros" target="_blank">facebook.com/potonikevoros</a></p>
      </div>
      <div class="col-md-6 d-flex justify-content-end align-items-end">
        <div class="ms-auto" style="width:100%; max-width:480px; min-width:260px; height:320px; border-radius:18px; overflow:hidden; box-shadow:0 4px 18px #d36c6c33; border:2px solid #f4c2c2;">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2737.525990264024!2d16.273037615967814!3d46.63417717913385!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4768b449e013c7c7%3A0x787a718c3937d5c9!2sFilovci%2073%2C%209222%20Bogojina!5e0!3m2!1sen!2ssi!4v1678901234567!5m2!1sen!2ssi"
            width="100%" height="100%" style="border:0; min-height:320px; border-radius:18px;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Lokacija Filovci 73, Slovenija"
          ></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

 <footer>
    <div class="footer-content">
      <p>&copy; 2025 Potonike Vöröš | Izdelano z ljubeznijo v Sloveniji &nbsp;|&nbsp; <a href="pogoji.php" style="color:#white; text-decoration:none; font-weight:600;">Pogoji poslovanja</a></p>
    </div>
  </footer>
  <script src="script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>