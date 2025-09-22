// Main behaviors and tab switching
(function(){
  document.addEventListener('DOMContentLoaded', function() {
    // Ensure bootstrap bundle is available globally
    if (typeof bootstrap === 'undefined') {
      console.warn('Bootstrap JS not found. Ensure bootstrap.bundle is loaded before adminpanel.js');
    }

    // Bootstrap modals handler reuse
    const editModalEl = document.getElementById('modalEditVenue');
    const deleteModalEl = document.getElementById('modalDeleteVenue');
    const editModal = editModalEl && typeof bootstrap !== 'undefined' ? new bootstrap.Modal(editModalEl) : null;
    const deleteModal = deleteModalEl && typeof bootstrap !== 'undefined' ? new bootstrap.Modal(deleteModalEl) : null;

    // Edit button handler
    document.querySelectorAll('[data-action="edit"]').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        const loc = this.getAttribute('data-location');
        const desc = this.getAttribute('data-desc');
        const price = this.getAttribute('data-price');
        const features = this.getAttribute('data-features');
        const category = this.getAttribute('data-category') || '';

        const form = document.getElementById('formEditVenue');
        if (!form) return;
        const baseUrlMeta = document.querySelector('meta[name="base-url"]');
        const baseUrl = baseUrlMeta ? baseUrlMeta.content.replace(/\/$/, '') : window.location.origin.replace(/\/$/, '');
        form.action = `${baseUrl}/venue/${id}`;
        const setVal = (sel, val) => { const el = form.querySelector(sel); if (el) el.value = val || ''; };
        setVal('[name="name"]', name);
        setVal('[name="location"]', loc);
        setVal('[name="desc"]', desc);
        setVal('[name="price"]', price);
        setVal('[name="features"]', features);
        setVal('[name="category"]', category);

        if (editModal) editModal.show();
      });
    });

    // Delete button handler
    document.querySelectorAll('[data-action="delete"]').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name') || '';
        const form = document.getElementById('formDeleteVenue');
        if (!form) return;
        const nameEl = document.getElementById('deleteVenueName');
        if (nameEl) nameEl.textContent = name;
        const baseUrlMeta = document.querySelector('meta[name="base-url"]');
        const baseUrl = baseUrlMeta ? baseUrlMeta.content.replace(/\/$/, '') : window.location.origin.replace(/\/$/, '');
        form.action = `${baseUrl}/venue/${id}`;
        if (deleteModal) deleteModal.show();
      });
    });

    // Main tabs switch
    const tabs = document.querySelectorAll('#adminTabs .nav-link');
    function switchMainTab(key) {
      tabs.forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.panel-section').forEach(sec => sec.classList.remove('active'));
      const link = document.querySelector(`#adminTabs .nav-link[data-tab="${key}"]`);
      const sec = document.getElementById(`section-${key}`);
      if (link) link.classList.add('active');
      if (sec) sec.classList.add('active');
    }
    tabs.forEach(t => t.addEventListener('click', () => switchMainTab(t.getAttribute('data-tab'))));

    // CRUD nested tabs
    window.switchCrudTab = function(tabId) {
      const scope = document.getElementById('crudSection');
      if (!scope) return;
      scope.querySelectorAll('.crud-tabs .tab').forEach(tab => tab.classList.remove('active'));
      scope.querySelectorAll('.section').forEach(content => {
        content.classList.remove('active');
        content.style.animation = 'none';
      });
      const activeTab = scope.querySelector(`.crud-tabs .tab[onclick="switchCrudTab('${tabId}')"]`);
      if (activeTab) activeTab.classList.add('active');
      const activeContent = scope.querySelector('#' + tabId);
      if (activeContent) {
        activeContent.classList.add('active');
        setTimeout(() => { activeContent.style.animation = 'fadeInUp 0.4s'; }, 10);
      }
    }

    // Realtime filter untuk Venue di Admin Panel
    const venueSearch = document.getElementById('searchVenueAdmin');
    if (venueSearch) {
      venueSearch.addEventListener('input', function() {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('#section-venue #venue-list > .col-md-4').forEach(col => {
          const nameEl = col.querySelector('.venue-card h5');
          const name = nameEl ? nameEl.textContent.toLowerCase() : '';
          col.style.display = name.includes(q) ? '' : 'none';
        });
      });
    }

    // Realtime filter untuk Users di Admin Panel (nama atau email)
    const userSearch = document.getElementById('searchUserAdmin');
    if (userSearch) {
      userSearch.addEventListener('input', function() {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('#section-crud .user-card').forEach(card => {
          const nameEl = card.querySelector('h5');
          const emailEl = Array.from(card.querySelectorAll('p')).find(p => p.textContent.toLowerCase().includes('email:'));
          const name = nameEl ? nameEl.textContent.toLowerCase() : '';
          const email = emailEl ? emailEl.textContent.toLowerCase() : '';
          card.style.display = (name.includes(q) || email.includes(q)) ? '' : 'none';
        });
      });
    }
  });
})();