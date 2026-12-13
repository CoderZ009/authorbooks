// ===== SIDEBAR TOGGLE (mobile) =====
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
  document.querySelector('.sidebar')?.classList.toggle('open');
});

// ===== MODAL HELPERS =====
function openModal(id) { document.getElementById(id)?.classList.add('open'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); });
});
document.querySelectorAll('.modal-close, [data-close-modal]').forEach(btn => {
  btn.addEventListener('click', () => btn.closest('.modal-overlay')?.classList.remove('open'));
});

// ===== CONFIRM DELETE =====
let pendingDeleteForm = null;
function confirmDelete(formId, message = 'This action cannot be undone.') {
  pendingDeleteForm = document.getElementById(formId);
  document.getElementById('confirmMessage').textContent = message;
  openModal('confirmModal');
}
document.getElementById('confirmDeleteBtn')?.addEventListener('click', () => {
  pendingDeleteForm?.submit();
  closeModal('confirmModal');
});

// ===== LIVE USER COUNT =====
function refreshLiveUsers() {
  fetch('/api/live_users.php')
    .then(r => r.json())
    .then(d => {
      document.querySelectorAll('.live-count').forEach(el => el.textContent = d.count ?? 0);
    })
    .catch(() => {});
}
if (document.querySelector('.live-count')) {
  refreshLiveUsers();
  setInterval(refreshLiveUsers, 15000);
}

// ===== COVER PREVIEW =====
document.getElementById('coverInput')?.addEventListener('change', function () {
  const file = this.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    let preview = document.getElementById('coverPreview');
    if (!preview) {
      preview = document.createElement('img');
      preview.id = 'coverPreview';
      preview.className = 'cover-preview';
      this.closest('.form-group').appendChild(preview);
    }
    preview.src = e.target.result;
  };
  reader.readAsDataURL(file);
});

// ===== TABLE SEARCH =====
document.getElementById('tableSearch')?.addEventListener('input', function () {
  const q = this.value.toLowerCase();
  document.querySelectorAll('tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});

// ===== CHART: DAILY VISITS =====
function initVisitsChart(labels, data) {
  const ctx = document.getElementById('visitsChart')?.getContext('2d');
  if (!ctx) return;
  new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: 'Page Visits',
        data,
        borderColor: '#c9a84c',
        backgroundColor: 'rgba(201,168,76,.1)',
        tension: .4,
        fill: true,
        pointBackgroundColor: '#c9a84c',
        pointRadius: 4,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { ticks: { color: '#9a9690', font: { size: 11 } }, grid: { color: 'rgba(255,255,255,.04)' } },
        y: { ticks: { color: '#9a9690', font: { size: 11 } }, grid: { color: 'rgba(255,255,255,.04)' }, beginAtZero: true }
      }
    }
  });
}

// ===== CHART: BUY CLICKS PER BOOK =====
function initClicksChart(labels, data) {
  const ctx = document.getElementById('clicksChart')?.getContext('2d');
  if (!ctx) return;
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Buy Clicks',
        data,
        backgroundColor: 'rgba(201,168,76,.6)',
        borderColor: '#c9a84c',
        borderWidth: 1,
        borderRadius: 4,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { ticks: { color: '#9a9690', font: { size: 11 } }, grid: { display: false } },
        y: { ticks: { color: '#9a9690', font: { size: 11 } }, grid: { color: 'rgba(255,255,255,.04)' }, beginAtZero: true }
      }
    }
  });
}

// ===== SORT ORDER DRAG (slideshow / categories) =====
// Simple up/down sort
document.querySelectorAll('.sort-up').forEach(btn => {
  btn.addEventListener('click', function () {
    const row = this.closest('tr');
    const prev = row.previousElementSibling;
    if (prev) row.parentNode.insertBefore(row, prev);
  });
});
document.querySelectorAll('.sort-down').forEach(btn => {
  btn.addEventListener('click', function () {
    const row = this.closest('tr');
    const next = row.nextElementSibling;
    if (next) row.parentNode.insertBefore(next, row);
  });
});

// ===== TOGGLE VISIBILITY (ajax) =====
document.querySelectorAll('.toggle-visible').forEach(btn => {
  btn.addEventListener('click', function () {
    const id = this.dataset.id;
    const table = this.dataset.table;
    fetch('/api/toggle_visible.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, table })
    })
      .then(r => r.json())
      .then(d => {
        if (d.visible !== undefined) {
          const badge = this.previousElementSibling;
          if (badge) {
            badge.textContent = d.visible ? 'Visible' : 'Hidden';
            badge.className = 'badge ' + (d.visible ? 'badge-green' : 'badge-red');
          }
          this.textContent = d.visible ? 'Hide' : 'Show';
        }
      });
  });
});
