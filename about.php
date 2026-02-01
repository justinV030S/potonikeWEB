<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>O nas | Potonike Vöröš</title>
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

  <section class="about-section fade-in">
    <div class="container">
      <h2 class="about-heading">O nas</h2>
      <div class="about-divider"></div>
      <p class="about-text">
        <b>Potonike Vöröš</b> je družinska zgodba, polna ljubezni do narave, zemlje in rož. Z večletnimi izkušnjami in predanostjo ustvarjamo unikatne šopke ter aranžmaje iz domačega vrta, ki izražajo toplino, spoštovanje in lepoto vsakega trenutka.
      </p>
      <p class="about-text">
        Naša vizija je preprosta – ponuditi sveže, ročno pridelane potonike, zavite v naravne materiale in predstavljene z dušo. Vsaka potonika nosi svoj pomen, vsak šopek svojo zgodbo. Veseli bomo, če bo del tudi vaše.
      </p>
      <div class="row mt-5">
        <div class="col-md-4 mb-4">
          <div class="glass-card text-center p-4 h-100" style="border:1.5px solid #d36c6c; border-radius:18px;">
            <i class="bi bi-flower1" style="font-size:2.5rem;color:#D36C6C;"></i>
            <h4 class="mt-3" style="color:#D36C6C;">Naravno & Lokalno</h4>
            <p style="color:#222;">Vse potonike vzgojimo sami na domačem vrtu v Prekmurju. Brez kemije, z veliko ljubezni.</p>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="glass-card text-center p-4 h-100" style="border:1.5px solid #d36c6c; border-radius:18px;">
            <i class="bi bi-heart-fill" style="font-size:2.5rem;color:#D36C6C;"></i>
            <h4 class="mt-3" style="color:#D36C6C;">Družinska tradicija</h4>
            <p style="color:#222;">Znanje in strast do cvetja prenašamo iz roda v rod. Vsak šopek je zgodba naše družine.</p>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="glass-card text-center p-4 h-100" style="border:1.5px solid #d36c6c; border-radius:18px;">
            <i class="bi bi-gift" style="font-size:2.5rem;color:#D36C6C;"></i>
            <h4 class="mt-3" style="color:#D36C6C;">Unikatna darila</h4>
            <p style="color:#222;">Vsak aranžma pripravimo po vaših željah – za posebne priložnosti ali le za lepši dan.</p>
          </div>
        </div>
      </div>
      <div class="about-divider" style="margin-top:40px;margin-bottom:24px;"></div>
      <div class="row">
        <div class="col-md-6">
          <h5 style="color:#3E5641;font-weight:700;">Naša vizija</h5>
          <p style="color:#3E5641;">
            Želimo, da potonike postanejo simbol veselja, nežnosti in pristne lepote v vsakem slovenskem domu. Zavezani smo kakovosti, trajnosti in osebnemu pristopu.
          </p>
        </div>
        <div class="col-md-6">
          <h5 style="color:#3E5641;font-weight:700;">Zakaj izbrati nas?</h5>
          <ul style="color:#3E5641;list-style:square inside;padding-left:0;">
            <li>Ročno nabrane in sveže potonike</li>
            <li>Prijazna, hitra dostava po vsej Sloveniji</li>
            <li>Osebni pristop in svetovanje</li>
            <li>Podpora lokalnemu, družinskemu podjetju</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <footer>
    <section class="gallery-section py-5" style="background: #f8f6f3; border-top: 1px solid #f4c2c2;">
      <div class="container">
        <h3 class="mb-4 text-center" style="color:#D36C6C; font-weight:600; letter-spacing:1px;">Galerija</h3>
        <div class="row g-3 justify-content-center">
          <div class="col-12 d-flex justify-content-center flex-wrap gap-4">
            <div style="width:390px; height:312px; overflow:hidden; border-radius:18px; background:#fff; box-shadow:0 2px 12px #d36c6c22; display:flex; align-items:center; justify-content:center; cursor:pointer;">
              <img src="img/potonika1.jpg" alt="Potonika 1" style="width:100%; height:100%; object-fit:cover; border-radius:18px; cursor:pointer;" class="gallery-img-modal">
            </div>
            <div style="width:390px; height:312px; overflow:hidden; border-radius:18px; background:#fff; box-shadow:0 2px 12px #d36c6c22; display:flex; align-items:center; justify-content:center; cursor:pointer;">
              <img src="img/potonika2d.jpg" alt="Potonika 2" style="width:100%; height:100%; object-fit:cover; border-radius:18px; cursor:pointer;" class="gallery-img-modal">
            </div>
            <div style="width:390px; height:312px; overflow:hidden; border-radius:18px; background:#fff; box-shadow:0 2px 12px #d36c6c22; display:flex; align-items:center; justify-content:center; cursor:pointer;">
              <img src="img/potonika3.jpg" alt="Potonika 3" style="width:100%; height:100%; object-fit:cover; border-radius:18px; cursor:pointer;" class="gallery-img-modal">
            </div>
            <div style="width:390px; height:312px; overflow:hidden; border-radius:18px; background:#fff; box-shadow:0 2px 12px #d36c6c22; display:flex; align-items:center; justify-content:center; cursor:pointer;">
              <img src="img/belapotonika.jpg" alt="Potonika 4" style="width:100%; height:100%; object-fit:cover; border-radius:18px; cursor:pointer;" class="gallery-img-modal">
            </div>
            <div style="width:390px; height:312px; overflow:hidden; border-radius:18px; background:#fff; box-shadow:0 2px 12px #d36c6c22; display:flex; align-items:center; justify-content:center; cursor:pointer;">
              <img src="img\My-Love-062-scaled.jpg" alt="Potonika 5" style="width:100%; height:100%; object-fit:cover; border-radius:18px; cursor:pointer;" class="gallery-img-modal">
            </div>
            <div style="width:390px; height:312px; overflow:hidden; border-radius:18px; background:#fff; box-shadow:0 2px 12px #d36c6c22; display:flex; align-items:center; justify-content:center; cursor:pointer;">
              <img src="img/potonika_1753182054_7638.jpg" alt="Potonika dodatna 1" style="width:100%; height:100%; object-fit:cover; border-radius:18px; cursor:pointer;" class="gallery-img-modal">
            </div>
            <div style="width:390px; height:312px; overflow:hidden; border-radius:18px; background:#fff; box-shadow:0 2px 12px #d36c6c22; display:flex; align-items:center; justify-content:center; cursor:pointer;">
              <img src="img\potonika_1753180773_9786.jpg" alt="Potonika dodatna 2" style="width:100%; height:100%; object-fit:cover; border-radius:18px; cursor:pointer;" class="gallery-img-modal">
            </div>
          </div>
        </div>
      </div>
      <!-- Modal za povečavo slike z navigacijo -->
      <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content bg-transparent border-0 position-relative" style="pointer-events:auto;">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Zapri" style="z-index:20; background:rgba(255,255,255,0.95); border-radius:50%; width:54px; height:54px; box-shadow:0 2px 12px #d36c6c44; display:flex; align-items:center; justify-content:center;">
              <span style="font-size:2.2rem; color:#D36C6C; font-weight:bold; line-height:1;">&times;</span>
            </button>
            <button type="button" id="galleryPrev" class="btn btn-light position-absolute top-50 start-0 translate-middle-y ms-2" style="z-index:11; border-radius:50%; width:44px; height:44px; opacity:0.85;" aria-label="Prejšnja slika"><i class="bi bi-chevron-left fs-3"></i></button>
            <button type="button" id="galleryNext" class="btn btn-light position-absolute top-50 end-0 translate-middle-y me-2" style="z-index:11; border-radius:50%; width:44px; height:44px; opacity:0.85;" aria-label="Naslednja slika"><i class="bi bi-chevron-right fs-3"></i></button>
            <div class="d-flex justify-content-center align-items-center" style="width:750px; height:600px; margin:auto; background:#fff; border-radius:18px; box-shadow:0 2px 12px #d36c6c22;">
              <img id="galleryModalImg" src="" alt="Potonika" style="width:100%; height:100%; object-fit:cover; border-radius:18px;">
            </div>
          </div>
        </div>
      </div>
    </section>
    <div class="footer-content">
      <p>&copy; 2025 Potonike Vöröš | Izdelano z ljubeznijo v Sloveniji &nbsp;|&nbsp; <a href="pogoji.php" style="color:#FFFFFF; text-decoration:none; font-weight:600;">Pogoji poslovanja</a></p>
    </div>
  </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<script src="script.js"></script>
<script src="slideshow.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var galleryImgs = document.querySelectorAll('.gallery-img-modal');
    var modal = document.getElementById('galleryModal');
    var modalImg = document.getElementById('galleryModalImg');
    var btnPrev = document.getElementById('galleryPrev');
    var btnNext = document.getElementById('galleryNext');
    var currentIdx = 0;

    function showImg(idx) {
      if (idx < 0) idx = galleryImgs.length - 1;
      if (idx >= galleryImgs.length) idx = 0;
      currentIdx = idx;
      modalImg.src = galleryImgs[currentIdx].src;
    }

    galleryImgs.forEach(function(img, idx) {
      img.addEventListener('click', function() {
        showImg(idx);
        var bsModal = new bootstrap.Modal(modal);
        bsModal.show();
      });
    });

    btnPrev.addEventListener('click', function(e) {
      e.stopPropagation();
      showImg(currentIdx - 1);
    });
    btnNext.addEventListener('click', function(e) {
      e.stopPropagation();
      showImg(currentIdx + 1);
    });

    // Keyboard navigation
    modal.addEventListener('shown.bs.modal', function() {
      document.addEventListener('keydown', keyHandler);
    });
    modal.addEventListener('hidden.bs.modal', function() {
      modalImg.src = '';
      document.removeEventListener('keydown', keyHandler);
    });
    function keyHandler(e) {
      if (e.key === 'ArrowLeft') {
        showImg(currentIdx - 1);
      } else if (e.key === 'ArrowRight') {
        showImg(currentIdx + 1);
      }
    }
  });
</script>
</body>
</html>
