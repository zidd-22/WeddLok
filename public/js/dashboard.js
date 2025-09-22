(function(){
  // expose helpers globally that templates call inline
  window.showLoginPopup = function() {
    const overlayLogin = document.getElementById('overlayLogin');
    const overlayRegister = document.getElementById('overlayRegister');
    if (overlayLogin) overlayLogin.style.display = 'flex';
    if (overlayRegister) overlayRegister.style.display = 'none';
  }
  window.showRegisterPopup = function() {
    const overlayRegister = document.getElementById('overlayRegister');
    const overlayLogin = document.getElementById('overlayLogin');
    if (overlayRegister) overlayRegister.style.display = 'flex';
    if (overlayLogin) overlayLogin.style.display = 'none';
  }

  document.addEventListener('DOMContentLoaded', function(){
    const isLoggedIn = (document.documentElement.getAttribute('data-auth') === '1');

    // Ganti button login di navbar dengan username jika sudah login
    window.updateNavbarLogin = function() {
      const navbarAccount = document.getElementById('navbar-account');
      if (!navbarAccount) return;
      const template = document.getElementById('navbar-template');
      if (template) {
        navbarAccount.innerHTML = template.innerHTML;
      }
    }

    // Event listener untuk chip filter (hanya visual)
    document.querySelectorAll('.chip').forEach(chip => {
      chip.addEventListener('click', function() {
        document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
      });
    });

    // Realtime filter pencarian venue di dashboard
    const dashVenueSearch = document.getElementById('searchVenueDashboard');
    if (dashVenueSearch) {
      dashVenueSearch.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('#venue-list > .col-md-4').forEach(col => {
          const nameEl = col.querySelector('.venue-card h5');
          const name = nameEl ? nameEl.textContent.toLowerCase() : '';
          col.style.display = name.includes(q) ? '' : 'none';
        });
      });
    }

    // Dropdown kategori Indoor/Outdoor
    const categoryNotice = document.getElementById('categorySelectedText');
    let selectedCategory = null;

    document.querySelectorAll('.dropdown-menu [data-category]').forEach(item => {
      item.addEventListener('click', function(e) {
        e.preventDefault();
        const cat = this.getAttribute('data-category');

        // Toggle category selection
        if (selectedCategory === cat) {
          selectedCategory = null;
          if (categoryNotice) categoryNotice.style.display = 'none';
          document.querySelectorAll('#venue-list > .col-md-4').forEach(col => { col.style.display = ''; });
        } else {
          selectedCategory = cat;
          if (categoryNotice) {
            categoryNotice.textContent = `Kategori dipilih: ${cat}`;
            categoryNotice.style.display = 'block';
          }
          document.querySelectorAll('#venue-list > .col-md-4').forEach(col => {
            const venueCard = col.querySelector('.venue-card');
            const venueCategory = venueCard ? venueCard.getAttribute('data-category') : '';
            col.style.display = venueCategory === cat ? '' : 'none';
          });
        }
      });
    });

    // Wire booking buttons for auth gate
    function wireBookingButtons() {
      document.querySelectorAll('.btn-booking').forEach(btn => {
        btn.addEventListener('click', function(e) {
          if (!isLoggedIn) {
            e.preventDefault();
            const redirectInput = document.getElementById('redirectToInput');
            if (redirectInput) {
              redirectInput.value = this.getAttribute('href');
            }
            window.showLoginPopup();
          }
        });
      });
    }

    // init
    window.updateNavbarLogin();
    wireBookingButtons();

    // Auto-open popup based on session flag (from data attribute)
    (function() {
      const popup = document.documentElement.getAttribute('data-popup');
      if (popup === 'login') {
        window.showLoginPopup();
      } else if (popup === 'register') {
        window.showRegisterPopup();
      }
    })();

    // Booking success popup from pemesanan redirect
    (function(){
      const params = new URLSearchParams(location.search);
      if (params.get('booking_success') === '1') {
        const overlay = document.getElementById('bookingSuccessOverlay');
        const btnClose = document.getElementById('closeBookingSuccessBtn');
        const btnDetail = document.getElementById('lihatDetailBookingBtn');
        const detailUrlMeta = document.querySelector('meta[name="booking-detail-url"]');
        const detailUrl = params.get('detail_url') || (detailUrlMeta ? detailUrlMeta.content : '#');
        if (btnDetail) { btnDetail.href = detailUrl; }
        if (overlay) overlay.style.display = 'flex';
        btnClose && btnClose.addEventListener('click', function(){
          overlay.style.display='none';
          history.replaceState({}, '', location.pathname);
        });
        overlay && overlay.addEventListener('click', function(e){
          if(e.target===overlay){
            overlay.style.display='none';
            history.replaceState({}, '', location.pathname);
          }
        });
      }
    })();
  });
})();