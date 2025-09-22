(function(){
  'use strict';

  function openKtpModal() {
    var el = document.getElementById('ktpModal');
    if (el) el.classList.remove('hidden');
  }
  function closeKtpModal() {
    var el = document.getElementById('ktpModal');
    if (el) el.classList.add('hidden');
  }

  // expose to global for onclick in HTML
  window.openKtpModal = openKtpModal;
  window.closeKtpModal = closeKtpModal;
})();
