(function () {
  function initRatingStars(context) {
    // Ambil semua grup rating pada halaman (bisa ada lebih dari satu form)
    const groups = new Map(); // key by form or nearest container

    const allInputs = context.querySelectorAll('input[type="radio"][name="rating"]');
    if (!allInputs.length) return;

    allInputs.forEach((inp) => {
      const container =
        inp.closest('form') ||
        inp.closest('.card-body') ||
        inp.parentElement ||
        document;

      if (!groups.has(container)) groups.set(container, []);
      groups.get(container).push(inp);
    });

    groups.forEach((ratingInputs, container) => {
      // Ambil label dan ikon <i> di dalamnya sesuai urutan
      const labels = ratingInputs.map((inp) => inp.closest('label'));
      const stars = labels
        .map((lb) => lb && lb.querySelector('i[data-value]'))
        .filter(Boolean);

      if (!stars.length) return;

      // Helper: set tampilan bintang
      function setVisual(rating) {
        stars.forEach((icon, idx) => {
          const val = idx + 1;
          icon.classList.remove('bi-star-fill', 'text-warning', 'bi-star');
          // default kosong
          icon.classList.add('bi-star');
          // isi jika <= rating
          if (rating >= val) {
            icon.classList.remove('bi-star');
            icon.classList.add('bi-star-fill', 'text-warning');
          }
        });
      }

      // Nilai awal dari input yang checked (atau 0)
      let selectedVal = 0;
      const checked = ratingInputs.find((i) => i.checked);
      if (checked) selectedVal = parseInt(checked.value || '0', 10) || 0;

      // Inisialisasi visual
      setVisual(selectedVal);

      // Pasang event handlers
      stars.forEach((icon, idx) => {
        const val = parseInt(icon.getAttribute('data-value') || String(idx + 1), 10) || (idx + 1);
        const input = labels[idx] ? labels[idx].querySelector('input[name="rating"]') : null;

        // UX & a11y
        icon.style.cursor = 'pointer';
        icon.setAttribute('role', 'button');
        icon.setAttribute('tabindex', '0');
        icon.setAttribute('aria-label', `Beri rating ${val} dari 5`);

        icon.addEventListener('mouseenter', () => setVisual(val));
        icon.addEventListener('click', (e) => {
          e.preventDefault();
          if (input) {
            input.checked = true;
            selectedVal = val;
            setVisual(selectedVal);
            // Trigger change event jika diperlukan oleh validasi/form
            input.dispatchEvent(new Event('change', { bubbles: true }));
          }
        });
        icon.addEventListener('keydown', (e) => {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            icon.click();
          }
        });
      });

      // Kembalikan visual ke nilai terpilih saat mouse keluar dari container
      const hoverContainer =
        ratingInputs[0].closest('.d-inline-flex') ||
        ratingInputs[0].closest('.flex') ||
        container;

      hoverContainer.addEventListener('mouseleave', () => setVisual(selectedVal));
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initRatingStars(document);
    });
  } else {
    initRatingStars(document);
  }
})();