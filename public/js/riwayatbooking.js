(function(){
  'use strict';

  function initBackButton() {
    var backBtn = document.getElementById('btn-back');
    if (!backBtn) return;
    var dashboardUrl = backBtn.getAttribute('data-dashboard-url');
    backBtn.addEventListener('click', function() {
      if (window.history.length > 1) {
        window.history.back();
      } else if (dashboardUrl) {
        window.location.href = dashboardUrl;
      }
    });
  }

  function initLiveSearch() {
    var riwayatVenueSearch = document.getElementById('searchVenueRiwayat');
    if (!riwayatVenueSearch) return;
    riwayatVenueSearch.addEventListener('input', function() {
      var q = (this.value || '').trim().toLowerCase();
      document.querySelectorAll('section.space-y-4 > article').forEach(function(article){
        var nameEl = article.querySelector('h3');
        var name = nameEl ? (nameEl.textContent || '').toLowerCase() : '';
        var locEl = article.querySelector('p.text-gray-600.text-sm');
        var loc = locEl ? (locEl.textContent || '').toLowerCase() : '';
        article.style.display = (name.includes(q) || loc.includes(q)) ? '' : 'none';
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function(){
    initBackButton();
    initLiveSearch();
  });
})();
