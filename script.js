window.addEventListener('load', () => {
  const fadeEls = document.querySelectorAll('.fade-in');
  fadeEls.forEach(el => el.classList.add('visible'));

  const navLinks = document.querySelectorAll('.nav-link');
  navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      fadeEls.forEach(el => el.classList.remove('visible'));
      setTimeout(() => {
        fadeEls.forEach(el => el.classList.add('visible'));
      }, 100);
    });
  });
});

const revealOnScroll = () => {
  const fadeEls = document.querySelectorAll('.fade-in');
  const triggerBottom = window.innerHeight * 0.85;

  fadeEls.forEach(el => {
    const boxTop = el.getBoundingClientRect().top;
    if (!el.classList.contains('visible') && boxTop < triggerBottom) {
      el.classList.add('visible');
    }
  });
};

window.addEventListener('DOMContentLoaded', revealOnScroll);

// Debounce scroll za boljšo zmogljivost
let scrollTimeout;
window.addEventListener('scroll', () => {
  clearTimeout(scrollTimeout);
  scrollTimeout = setTimeout(revealOnScroll, 20);
});

// --- Adjust CSS footer spacer to actual footer height ---
function updateFooterSpace() {
  const footer = document.querySelector('footer');
  if (!footer) return;
  const height = footer.offsetHeight || 0;
  document.documentElement.style.setProperty('--footer-space', height + 'px');
}

window.addEventListener('load', updateFooterSpace);
window.addEventListener('resize', () => {
  // throttle resize updates
  clearTimeout(window._footerSpaceTimeout);
  window._footerSpaceTimeout = setTimeout(updateFooterSpace, 120);
});
// In case content or fonts load later
setTimeout(updateFooterSpace, 500);

// --- Enforce normal document flow if CSS was reverted ---
function enforceDocumentFlow() {
  try {
    document.documentElement.style.setProperty('display', 'block', 'important');
    document.body.style.setProperty('display', 'block', 'important');
    document.documentElement.style.removeProperty('height');
    document.body.style.removeProperty('height');
  } catch (e) {
    // ignore in older browsers
  }
}

window.addEventListener('load', () => {
  enforceDocumentFlow();
  updateFooterSpace();
});
window.addEventListener('resize', () => {
  enforceDocumentFlow();
});

// ====== Product card lightbox (inline expand) ======
// small helper to show transient toasts for AJAX feedback
function showToast(message, type = 'success', duration = 1800) {
  const t = document.createElement('div');
  t.className = 'ajax-toast ' + (type || '');
  t.textContent = message;
  document.body.appendChild(t);
  requestAnimationFrame(() => t.classList.add('show'));
  setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, duration);
}

function openCardLightbox(card) {
  // create lightbox container if missing
  let lb = document.getElementById('cardLightbox');
  if (!lb) {
    lb = document.createElement('div');
    lb.id = 'cardLightbox';
    document.body.appendChild(lb);
  }
  lb.innerHTML = '';
  const content = document.createElement('div');
  content.className = 'lightbox-card position-relative';

  const imgSrc = card.getAttribute('data-slika') || '';
  const ime = card.getAttribute('data-ime') || '';
  const opis = card.getAttribute('data-opis') || '';
  const cena = card.getAttribute('data-cena') || '';
  const cas = card.getAttribute('data-cas_cvetenja') || '';
  const id = card.getAttribute('data-id') || '';

  content.innerHTML = `
    <button class="lightbox-close" aria-label="Zapri">&times;</button>
    <div class="lightbox-body">
      <div class="left"><img src="${imgSrc}" alt="${ime}"></div>
      <div class="right">
        <div class="lightbox-title">${ime}</div>
        <div class="lightbox-price">${cena} €</div>
        <div class="lightbox-desc">${opis}</div>
        <div class="lightbox-meta mt-2">Čas cvetenja: <b>${cas}</b></div>
        <form method="post" class="mt-3">
          <input type="hidden" name="add_to_cart_id" value="${id}">
          <div class="input-group" style="max-width:160px; margin-top:12px;">
            <input type="number" name="add_to_cart_qty" class="form-control" value="1" min="1" required>
          </div>
          <div class="lightbox-actions">
            <button type="submit" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Dodaj v košarico</button>
            <button type="button" class="btn btn-outline-secondary close-lightbox">Zapri</button>
          </div>
        </form>
      </div>
    </div>
  `;

  lb.appendChild(content);
  // show
  requestAnimationFrame(() => lb.classList.add('active'));

  // AJAX submit handler for the form inside the lightbox
  const lbForm = content.querySelector('form');
  if (lbForm) {
    lbForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      const submitBtn = lbForm.querySelector('button[type="submit"]');
      if (submitBtn) { submitBtn.disabled = true; }
      try {
        const resp = await fetch(window.location.href, { method: 'POST', body: new FormData(lbForm), credentials: 'same-origin' });
        const text = await resp.text();
        if (text && text.indexOf('Izdelek dodan v košarico') !== -1) {
          showToast('Dodano v košarico', 'success', 1600);
          // close lightbox shortly after success
          setTimeout(() => {
            lb.classList.remove('active');
            setTimeout(() => { if (lb) lb.remove(); }, 300);
          }, 650);
        } else if (text && text.indexOf('Za dodajanje v košarico se morate prijaviti') !== -1) {
          showToast('Prijavite se, prosim', 'warning', 2000);
        } else if (text && text.indexOf('Izdelek ni najden') !== -1) {
          showToast('Izdelek ni najden', 'danger', 2000);
        } else {
          showToast('Napaka pri dodajanju', 'danger', 2000);
        }
      } catch (err) {
        showToast('Omrežna napaka', 'danger', 2000);
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // close handlers
  lb.addEventListener('click', function onBgClick(e) {
    if (e.target === lb || e.target.classList.contains('close-lightbox') || e.target.closest('.lightbox-close')) {
      lb.classList.remove('active');
      setTimeout(() => { if (lb) lb.remove(); }, 250);
      lb.removeEventListener('click', onBgClick);
    }
  });
}

document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.product-card').forEach(card => {
    // ignore clicks on inline forms
    card.addEventListener('click', function(e) {
      if (e.target.closest('form')) return;
      openCardLightbox(card);
    });
  });
});
