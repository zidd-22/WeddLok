// Pemesanan - JS eksternal
// Catatan: Semua nilai dinamis (URL route, venue UUID) dibaca via data-* pada form

(function () {
  'use strict';

  // Global price map for packages
  const priceMap = { Regular: 8000000, Standard: 12000000, Premium: 18000000 };

  function formatRupiah(val) {
    try {
      return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    } catch (_) {
      return 'Rp ' + (val || 0);
    }
  }

  function qs(selector, root) { return (root || document).querySelector(selector); }
  function qsa(selector, root) { return Array.from((root || document).querySelectorAll(selector)); }

  function showStep(form, step) {
    const steps = qsa('.form-step', form);
    const stepIndicators = qsa('.step-indicator .step');
    steps.forEach(s => s.style.display = 'none');
    const activeStep = qs(`.form-step[data-step="${step}"]`, form);
    if (activeStep) activeStep.style.display = 'block';
    stepIndicators.forEach(ind => ind.classList.remove('active'));
    const activeIndicator = qs(`.step-indicator .step[data-step="${step}"]`);
    if (activeIndicator) activeIndicator.classList.add('active');
    form.dataset.currentStep = String(step);
  }

  function getVenuePrice() {
    const venueHargaEl = qs('#venueHarga');
    return venueHargaEl ? (parseInt(venueHargaEl.value, 10) || 0) : 0;
  }

  function getSelectedPackagePrice(form) {
    const paketEl = qs('input[name="paket"]:checked', form);
    return (paketEl && priceMap[paketEl.value]) ? priceMap[paketEl.value] : 0;
  }

  function isDPSelected() {
    const dpRadio = qs('#tipePembayaranDp');
    return !!(dpRadio && dpRadio.checked);
  }

  function getDPPercent() {
    const dpSelect = qs('#dpPercentage');
    const persen = dpSelect ? parseInt(dpSelect.value, 10) : 50;
    return isNaN(persen) ? 50 : persen;
  }

  function computePayable(form) {
    const base = getVenuePrice() + getSelectedPackagePrice(form);
    let factor = 1;
    if (isDPSelected()) factor = getDPPercent() / 100;
    const payable = Math.round(base * factor);
    return { base, payable, factor };
  }

  function updateHiddenPaymentMeta(form) {
    const tipePembayaranInput = qs('#tipePembayaranInput');
    const dpPersenInput = qs('#dpPersenInput');
    if (isDPSelected()) {
      if (tipePembayaranInput) tipePembayaranInput.value = 'dp';
      if (dpPersenInput) dpPersenInput.value = String(getDPPercent());
    } else {
      if (tipePembayaranInput) tipePembayaranInput.value = 'full';
      if (dpPersenInput) dpPersenInput.value = '0';
    }
  }

  function updateAmountsEverywhere(form, overridePayable) {
    const { payable } = overridePayable || computePayable(form);
    const totalEl = qs('#totalHargaInput');
    if (totalEl) totalEl.value = payable;
    const amountText = formatRupiah(payable);
    qsa('.bank-amount').forEach(el => el.textContent = amountText);
    qsa('.ewallet-amount').forEach(el => el.textContent = amountText);
    const qrisAmountEl = qs('#qrisAmount');
    if (qrisAmountEl) qrisAmountEl.textContent = amountText;
    const headerAmountEl = qs('#paymentHeaderAmount');
    if (headerAmountEl) headerAmountEl.textContent = amountText;
    // If payment details header has right price as last child div
    const paymentDetailsRightPrice = qs('.payment-details .payment-details-header > div:last-child');
    if (paymentDetailsRightPrice) paymentDetailsRightPrice.textContent = amountText;
  }

  function venueNameFromDOM() {
    const el = qs('.venue-title');
    return el ? (el.textContent || '-').trim() : '-';
  }
  function venueLocFromDOM() {
    const el = qs('.venue-location');
    if (!el) return '-';
    // remove icon text if exist, take full text
    return (el.textContent || '-').trim();
  }

  document.addEventListener('DOMContentLoaded', function () {
    const form = qs('#multiStepForm');
    if (!form) return;

    const availabilityUrl = form.dataset.availabilityUrl || '';
    const bookingDetailUrl = form.dataset.bookingdetailUrl || '';
    const venueUuid = form.dataset.venueUuid || '';

    let selectedPaymentOption = null; // 'bri'|'bca'|'mandiri'|'bni'|'syariah'|'dana'|'gopay'|'shopeepay'|'qris'

    // Init current step
    showStep(form, 1);

    // Paket selection -> highlight + recalc
    qsa('.paket-radio').forEach(radio => {
      radio.addEventListener('change', function () {
        qsa('.paket-card').forEach(card => card.classList.remove('selected'));
        if (this.checked) {
          if (this.nextElementSibling) this.nextElementSibling.classList.add('selected');
          updateHiddenPaymentMeta(form);
          updateAmountsEverywhere(form);
        }
      });
    });

    // Step buttons
    const btnNextStep1 = qs('#btnNextStep1');
    const btnNextStep2 = qs('#btnNextStep2');
    const btnPrevStep2 = qs('#btnPrevStep2');
    const btnPrevStep3 = qs('#btnPrevStep3');

    btnNextStep1 && btnNextStep1.addEventListener('click', function () {
      const step1 = qs('.form-step[data-step="1"]', form);
      const inputs = qsa('input[required]', step1);
      const valid = inputs.every(input => !!input.value);
      if (!valid) {
        alert('Mohon lengkapi semua data pada langkah 1.');
        return;
      }
      showStep(form, 2);
    });

    btnPrevStep2 && btnPrevStep2.addEventListener('click', () => showStep(form, 1));
    btnPrevStep3 && btnPrevStep3.addEventListener('click', () => showStep(form, 2));

    // Accordion toggle in payment step
    qsa('.accordion-button', form).forEach(button => {
      button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));
        const content = button.nextElementSibling;
        if (content) content.classList.toggle('show', !expanded);
      });
    });

    const paymentDetails = qs('.payment-details', form);
    const qrisScan = qs('.qris-scan', form);
    const selectedBankName = qs('#selectedBankName');

    // Payment option selection
    qsa('.payment-option', form).forEach(option => {
      option.addEventListener('click', () => {
        qsa('.payment-option', form).forEach(opt => opt.classList.remove('selected'));
        option.classList.add('selected');
        selectedPaymentOption = option.getAttribute('data-option');

        updateHiddenPaymentMeta(form);
        updateAmountsEverywhere(form);

        // Toggle details/QRIS
        const isBank = ['bri', 'bca', 'mandiri', 'bni', 'syariah'].includes(selectedPaymentOption);
        const isQris = selectedPaymentOption === 'qris';
        if (paymentDetails) paymentDetails.style.display = isBank ? 'block' : 'none';
        if (qrisScan) qrisScan.style.display = isQris ? 'block' : 'none';

        // Update payment details header
        const smalls = qsa('.payment-details-header div small', form);
        let bankName = '';
        let bankTime = '';
        switch (selectedPaymentOption) {
          case 'bri': bankName = 'Bank BRI'; bankTime = '1-3 jam kerja'; break;
          case 'bca': bankName = 'Bank BCA'; bankTime = '1-3 jam kerja'; break;
          case 'mandiri': bankName = 'Bank Mandiri'; bankTime = '1-3 jam kerja'; break;
          case 'bni': bankName = 'Bank BNI'; bankTime = '1-3 jam kerja'; break;
          case 'syariah': bankName = 'Bank Syariah'; bankTime = '1-3 jam kerja'; break;
          case 'dana': bankName = 'Dana'; bankTime = 'Instant'; break;
          case 'gopay': bankName = 'Gopay'; bankTime = 'Instant'; break;
          case 'shopeepay': bankName = 'Shopee Pay'; bankTime = 'Instant'; break;
          case 'qris': bankName = 'QRIS'; bankTime = 'Instant'; break;
          default: bankName = 'Bank Syariah'; bankTime = '1-3 jam kerja';
        }
        if (selectedBankName) selectedBankName.textContent = bankName;
        if (smalls.length >= 2) {
          // smalls[0] originally shows 'Indonesia' in markup; keep it unchanged if bank
          // smalls[1] is used here to display time info
          smalls[1].textContent = bankTime;
        }
      });
    });

    // Step 2 Next button -> fill confirmation on step 3
    btnNextStep2 && btnNextStep2.addEventListener('click', () => {
      if (!selectedPaymentOption) {
        alert('Mohon pilih metode pembayaran.');
        return;
      }
      const confirmVenue = qs('#confirmVenue');
      const confirmTanggal = qs('#confirmTanggal');
      const confirmWaktu = qs('#confirmWaktu');
      const confirmTamu = qs('#confirmTamu');
      const confirmPaket = qs('#confirmPaket');
      const confirmMetodePembayaran = qs('#confirmMetodePembayaran');
      const confirmTotalBayar = qs('#confirmTotalBayar');

      confirmVenue && (confirmVenue.textContent = venueNameFromDOM());
      const tanggalInput = qs('input[name="tanggal"]', form);
      const waktuInput = qs('input[name="waktu"]', form);
      const tamuInput = qs('input[name="tamu"]', form);
      const paketInput = qs('input[name="paket"]:checked', form);
      const totalHargaInput = qs('#totalHargaInput');

      confirmTanggal && (confirmTanggal.textContent = tanggalInput ? tanggalInput.value : '-');
      confirmWaktu && (confirmWaktu.textContent = waktuInput ? waktuInput.value : '-');
      confirmTamu && (confirmTamu.textContent = tamuInput ? tamuInput.value : '-');
      confirmPaket && (confirmPaket.textContent = paketInput ? paketInput.value : '-');
      confirmMetodePembayaran && (confirmMetodePembayaran.textContent = selectedPaymentOption.toUpperCase());

      updateHiddenPaymentMeta(form);
      const { payable } = computePayable(form);
      if (totalHargaInput) totalHargaInput.value = payable;
      confirmTotalBayar && (confirmTotalBayar.textContent = payable > 0 ? formatRupiah(payable) : '-');

      showStep(form, 3);
    });

    // DP UI handlers + recalc
    const dpRadio = qs('#tipePembayaranDp');
    const fullRadio = qs('#tipePembayaranFull');
    const dpWrapper = qs('#dpSelectWrapper');
    const dpSelect = qs('#dpPercentage');

    function updateDpUI() {
      if (dpWrapper) dpWrapper.style.display = (dpRadio && dpRadio.checked) ? 'block' : 'none';
    }

    function dpRecalc() {
      updateHiddenPaymentMeta(form);
      updateAmountsEverywhere(form);
    }

    ;[dpRadio, fullRadio].forEach(r => { if (r) r.addEventListener('change', () => { updateDpUI(); dpRecalc(); }); });
    if (dpSelect) dpSelect.addEventListener('change', dpRecalc);
    updateDpUI();

    // Sync amounts when clicking payment options
    qsa('.payment-option', form).forEach(opt => {
      opt.addEventListener('click', function () {
        updateAmountsEverywhere(form);
      });
    });

    // Availability: min date + check
    (function setupAvailability() {
      const tanggal = qs('#tanggalAcara');
      const availEl = qs('#tanggalAvailability');
      if (!tanggal) return;

      const today = new Date();
      const yyyy = today.getFullYear();
      const mm = String(today.getMonth() + 1).padStart(2, '0');
      const dd = String(today.getDate()).padStart(2, '0');
      const minDate = `${yyyy}-${mm}-${dd}`;
      tanggal.setAttribute('min', minDate);

      function setAvailability(message, ok) {
        if (!availEl) return;
        availEl.textContent = message;
        availEl.classList.remove('text-danger', 'text-success');
        availEl.classList.add(ok ? 'text-success' : 'text-danger');
      }

      async function checkAvailability() {
        const venueIdInput = qs('input[name="venue_id"]', form);
        if (!availabilityUrl || !venueIdInput || !venueIdInput.value || !tanggal.value) return;
        try {
          const params = new URLSearchParams({ venue_id: venueIdInput.value, tanggal: tanggal.value });
          const res = await fetch(`${availabilityUrl}?${params.toString()}`, { headers: { 'Accept': 'application/json' } });
          if (!res.ok) throw new Error('Network');
          const data = await res.json();
          setAvailability(data.message, !!data.available);
        } catch (e) {
          setAvailability('Tidak dapat memeriksa ketersediaan saat ini', true);
        }
      }

      tanggal.addEventListener('input', function () {
        if (this.value < minDate) this.value = minDate;
        checkAvailability();
      });

      if (tanggal.value) checkAvailability();
    })();

    // Form submission -> Step 4/5/6 flow (AJAX submit, loading, success, redirect)
    form.addEventListener('submit', async function (e) {
      e.preventDefault();

      if (!selectedPaymentOption) {
        alert('Mohon pilih metode pembayaran sebelum konfirmasi.');
        showStep(form, 2);
        return;
      }

      // Append selected payment method if not exists
      if (!qs('input[name="metode_pembayaran"][type="hidden"]', form)) {
        const paymentInput = document.createElement('input');
        paymentInput.type = 'hidden';
        paymentInput.name = 'metode_pembayaran';
        paymentInput.value = selectedPaymentOption;
        form.appendChild(paymentInput);
      }

      const venueId = qs('input[name="venue_id"]', form)?.value;
      if (!venueId) {
        alert('Venue belum dipilih. Silakan pilih venue terlebih dahulu.');
        return;
      }

      const ktpInput = qs('input[name="ktp"]', form);
      if (!ktpInput || !ktpInput.files || ktpInput.files.length === 0) {
        alert('Mohon upload foto KTP.');
        return;
      }
      const ktpFile = ktpInput.files[0];
      if (!ktpFile.type.startsWith('image/')) {
        alert('File KTP harus berupa gambar.');
        return;
      }
      if (ktpFile.size > 2048 * 1024) {
        alert('Ukuran file KTP maksimal 2MB.');
        return;
      }

      const loading = qs('#step4Loading');
      if (loading) loading.classList.remove('hidden');

      try {
        const formData = new FormData(form);
        const response = await fetch(form.action, {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const data = await response.json();

        if (data && data.ok) {
          if (loading) loading.classList.add('hidden');

          // Compose booking detail params
          const paketInput = qs('input[name="paket"]:checked', form);
          const venueHarga = getVenuePrice();
          const paketHarga = paketInput && priceMap[paketInput.value] ? priceMap[paketInput.value] : 0;
          const baseTotal = venueHarga + paketHarga;
          let factor = isDPSelected() ? (getDPPercent() / 100) : 1;
          const total = Math.round(baseTotal * factor);

          const tanggal = qs('input[name="tanggal"]', form)?.value || '-';
          const waktu = qs('input[name="waktu"]', form)?.value || '-';
          const tamu = qs('input[name="tamu"]', form)?.value || '-';
          const nama = qs('input[name="nama"]', form)?.value || '-';
          const email = qs('input[name="email"]', form)?.value || '-';
          const telepon = qs('input[name="telepon"]', form)?.value || '-';
          const metode = selectedPaymentOption.toUpperCase();
          const venueName = venueNameFromDOM();
          const venueLoc = venueLocFromDOM();

          let url;
          try {
            url = new URL(bookingDetailUrl, window.location.origin);
          } catch (_) {
            url = new URL(window.location.origin + '/bookingdetail');
          }
          if (data.booking_id) {
            url.searchParams.set('booking_id', data.booking_id);
            url.searchParams.set('trans_id', 'WV' + data.booking_id);
          }
          url.searchParams.set('venue_uuid', venueUuid || '');
          url.searchParams.set('venue_name', venueName);
          url.searchParams.set('venue_loc', venueLoc);
          url.searchParams.set('tanggal', tanggal);
          url.searchParams.set('waktu', waktu);
          url.searchParams.set('tamu', tamu);
          url.searchParams.set('nama', nama);
          url.searchParams.set('email', email);
          url.searchParams.set('telepon', telepon);
          url.searchParams.set('tanggal_booking', new Date().toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' }));
          url.searchParams.set('harga_paket', String(paketHarga));
          url.searchParams.set('metode', metode);
          url.searchParams.set('total', String(total));

          // Save to localStorage history (pending)
          try {
            const item = {
              booking_id: data.booking_id,
              trans_id: 'WV' + data.booking_id,
              venue_name: venueName,
              venue_loc: venueLoc,
              tanggal, waktu, tamu, nama, email, telepon,
              harga_paket: paketHarga,
              total,
              metode,
              status: 'pending',
              created_at: Date.now()
            };
            const key = 'riwayatBooking';
            const arr = JSON.parse(localStorage.getItem(key) || '[]');
            arr.unshift(item);
            localStorage.setItem(key, JSON.stringify(arr));
          } catch (_) {}

          // Show success popup and bind button
          const successPopup = qs('#step5SuccessPopup');
          if (successPopup) {
            successPopup.classList.remove('hidden');
            const goToDetailsBtn = qs('#goToDetailsBtn', successPopup);
            if (goToDetailsBtn) {
              goToDetailsBtn.addEventListener('click', () => {
                window.location.href = url.toString();
              });
            }
          } else {
            // Fallback: redirect immediately
            window.location.href = url.toString();
          }
        } else {
          if (loading) loading.classList.add('hidden');
          let errorMessage = 'Gagal menyimpan pemesanan. Silakan coba lagi.';
          if (data && data.message) errorMessage = data.message;
          else if (data && data.errors) {
            const firstError = Object.values(data.errors)[0];
            if (Array.isArray(firstError)) errorMessage = firstError[0];
            else errorMessage = firstError;
          }
          alert(errorMessage);
        }
      } catch (error) {
        if (loading) loading.classList.add('hidden');
        alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
      }
    });
  });
})();
