function switchTab(tabId) {
  document.querySelectorAll(".tab").forEach(tab => tab.classList.remove("active"));
  document.querySelectorAll(".tab-content").forEach(content => {
    content.classList.remove("active");
    content.style.animation = "none";
  });
  document.querySelector(`.tab[onclick="switchTab('${tabId}')"]`).classList.add("active");
  const activeContent = document.getElementById(tabId);
  activeContent.classList.add("active");
  setTimeout(() => {
    activeContent.style.animation = "fadeInUp 0.4s";
  }, 10);
}

// Edit informasi personal
function enableEdit() {
  document.querySelectorAll('#personal input').forEach(inp => {
    inp.removeAttribute('readonly');
    // Jika input type date, aktifkan kalender
    if (inp.type === 'date') {
      inp.style.pointerEvents = 'auto';
    }
  });
  document.getElementById('editActions').style.display = 'block';
  document.getElementById('editBtn').style.display = 'none';
}

function cancelEdit() {
  document.querySelectorAll('#personal input').forEach(inp => {
    inp.setAttribute('readonly', true);
    if (inp.type === 'date') {
      inp.style.pointerEvents = 'none';
    }
  });
  document.getElementById('editActions').style.display = 'none';
  document.getElementById('editBtn').style.display = 'inline-block';
}

function saveEdit() {
  document.querySelectorAll('#personal input').forEach(inp => {
    inp.setAttribute('readonly', true);
    if (inp.type === 'date') {
      inp.style.pointerEvents = 'none';
    }
  });
  document.getElementById('editActions').style.display = 'none';
  document.getElementById('editBtn').style.display = 'inline-block';
  document.getElementById('mainEmail').textContent = document.getElementById('emailInput').value;
  document.getElementById('mainUsername').value = document.getElementById('namaInput').value;
  alert('Informasi pribadi telah diperbarui!');
}

// Edit username di main-container
function enableUsernameEdit() {
  const usernameInput = document.getElementById('mainUsername');
  usernameInput.removeAttribute('readonly');
  usernameInput.style.background = "#f5f5f5";
  document.getElementById('editUsernameBtn').style.display = 'none';
  document.getElementById('saveUsernameBtn').style.display = 'inline-block';
  usernameInput.focus();
}

function saveUsernameEdit() {
  const usernameInput = document.getElementById('mainUsername');
  usernameInput.setAttribute('readonly', true);
  usernameInput.style.background = "transparent";
  document.getElementById('editUsernameBtn').style.display = 'inline-block';
  document.getElementById('saveUsernameBtn').style.display = 'none';
  // Sinkronisasi ke informasi personal
  document.getElementById('namaInput').value = usernameInput.value;
}

// Edit foto profil

// Preview image for avatar input
function previewImage(event) {
  const file = event.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('profilePicImg').src = e.target.result;
    };
    reader.readAsDataURL(file);
  }
}

// Sinkronisasi email saat edit di personal-info
document.getElementById('emailInput').addEventListener('input', function() {
  document.getElementById('mainEmail').textContent = this.value;
});
