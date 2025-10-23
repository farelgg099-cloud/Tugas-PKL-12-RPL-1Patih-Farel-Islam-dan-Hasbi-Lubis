// script.js — sistem antrean online
(function(){
const takeBtn = document.getElementById('takeBtn');
const nameEl = document.getElementById('name');
const ticketResult = document.getElementById('ticketResult');
const ticketNumber = document.getElementById('ticketNumber');
const ticketInfo = document.getElementById('ticketInfo');
const countWaiting = document.getElementById('countWaiting');
const waitingList = document.getElementById('waitingList');
const currentServing = document.getElementById('currentServing');

// --- Fungsi ambil status antrean ---
async function fetchStatus() {
  try {
    const res = await fetch('get_status.php');
    const data = await res.json();
    if (!data.success) return;

    if (countWaiting) countWaiting.textContent = data.waiting_count;
    if (currentServing)
      currentServing.textContent = data.serving
        ? data.serving.ticket_number + (data.serving.name ? ' — ' + data.serving.name : '')
        : '-';
    if (waitingList) {
      waitingList.innerHTML = '';
      data.waiting_list.forEach(w => {
        const li = document.createElement('li');
        li.textContent = w.ticket_number + (w.name ? ' — ' + w.name : '');
        waitingList.appendChild(li);
      });
    }
  } catch (err) {
    console.error('Gagal mengambil status antrean:', err);
  }
}

// --- Fungsi ambil tiket ---
if (takeBtn) {
  takeBtn.addEventListener('click', async () => {
    takeBtn.disabled = true;
    const fd = new FormData();
    fd.append('name', nameEl.value);

    try {
      const res = await fetch('take_ticket.php', { method: 'POST', body: fd });
      const data = await res.json();

      if (data.success) {
        ticketResult.hidden = false;
        ticketNumber.textContent = data.ticket_number;
        ticketInfo.textContent = 'Harap tunggu nomor Anda dipanggil.';
        takeBtn.disabled = true;
        nameEl.disabled = true;
      } else {
        ticketResult.hidden = false;
        ticketNumber.textContent = data.ticket_number || '—';
        ticketInfo.textContent = data.message || 'Kamu sudah mengambil nomor antrean.';
        takeBtn.disabled = true;
        nameEl.disabled = true;
      }
    } catch (err) {
      alert('Terjadi error saat ambil nomor.');
      console.error(err);
      takeBtn.disabled = false;
    }

    fetchStatus();
  });
}

// --- Inisialisasi awal dan refresh otomatis ---
fetchStatus();
setInterval(fetchStatus, 5000);
})();
