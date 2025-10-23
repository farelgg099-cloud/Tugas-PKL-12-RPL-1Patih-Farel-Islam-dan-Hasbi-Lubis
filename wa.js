document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.chat-wa-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const nama = btn.dataset.nama;
            const nik = btn.dataset.nik;
            const tgl = btn.dataset.tgl;
            const alamat = btn.dataset.alamat;
            const dokumen = btn.dataset.dokumen;
            const status = btn.dataset.status;
            const proses = btn.dataset.proses;
            const wa = btn.dataset.wa;

            const pesan = `Halo ${nama},

Data Anda:
- Tgl Lahir: ${tgl}
- Alamat: ${alamat}
- Dokumen: ${dokumen}
- Status Persyaratan: ${status}
- Status Proses: ${proses}

Terima kasih.`;

            const url = `https://wa.me/${wa}?text=${encodeURIComponent(pesan)}`;
            window.open(url, '_blank');
        });
    });
});
